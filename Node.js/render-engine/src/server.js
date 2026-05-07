const fs = require('fs');
const path = require('path');
const express = require('express');
const multer = require('multer');
const archiver = require('archiver');
const {
  exportTemplate,
  renderTemplate,
  exportFabricDocument,
  renderFabricDocument,
  SUPPORTED_EXPORT_FORMATS
} = require('./index');
const { RenderJobQueue } = require('./jobQueue');
const {
  ensureStore,
  seedTemplatesIfNeeded,
  listTemplates,
  getTemplate,
  createAdminTemplate,
  listPresetSummaries,
  summarizeTemplate
} = require('./templateStore');

const uploadRoot = path.join(process.cwd(), 'tmp', 'uploads');
const outputRoot = path.join(process.cwd(), 'output', 'api');
const publicRoot = path.join(process.cwd(), 'public');
const previewRoot = path.join(process.cwd(), 'output', 'previews');

fs.mkdirSync(uploadRoot, { recursive: true });
fs.mkdirSync(outputRoot, { recursive: true });
fs.mkdirSync(previewRoot, { recursive: true });
ensureStore();
seedTemplatesIfNeeded();

const storage = multer.diskStorage({
  destination: (_req, _file, cb) => cb(null, uploadRoot),
  filename: (_req, file, cb) => {
    const uniquePrefix = `${Date.now()}-${Math.round(Math.random() * 1e9)}`;
    cb(null, `${uniquePrefix}-${file.originalname}`);
  }
});

const upload = multer({
  storage,
  limits: {
    fileSize: 50 * 1024 * 1024,
    files: 30
  }
});

function parsePossiblyJson(value, fallback = {}) {
  if (!value) {
    return fallback;
  }

  if (typeof value === 'object') {
    return value;
  }

  try {
    return JSON.parse(value);
  } catch (error) {
    return fallback;
  }
}

function looksLikeTemplatePayload(value) {
  if (!value || typeof value !== 'object') {
    return false;
  }

  const hasSinglePageTemplate = value.canvas && Array.isArray(value.layers);
  const hasMultiPageTemplate =
    Array.isArray(value.pages) &&
    value.pages.some((page) => page && (Array.isArray(page.layers) || page.canvas));

  return Boolean(hasSinglePageTemplate || hasMultiPageTemplate);
}

function looksLikeFabricDocumentPayload(value) {
  if (!value || typeof value !== 'object') {
    return false;
  }

  const hasFabricPage =
    Array.isArray(value.pages) &&
    value.pages.some((page) => page && (page.json || Array.isArray(page.objects)));
  const hasFabricCanvas = Number.isFinite(Number(value.width)) && Number.isFinite(Number(value.height));

  return Boolean(hasFabricPage || hasFabricCanvas || Array.isArray(value.objects));
}

function parseBoolean(value, fallback) {
  if (value == null || value === '') {
    return fallback;
  }

  if (typeof value === 'boolean') {
    return value;
  }

  return String(value).toLowerCase() === 'true';
}

function parseNumber(value, fallback) {
  if (value == null || value === '') {
    return fallback;
  }

  const parsed = Number(value);
  return Number.isFinite(parsed) ? parsed : fallback;
}

function patchTemplateAssets(template, files = []) {
  if (!template.assets) {
    template.assets = {};
  }

  if (!Array.isArray(template.assets.images)) {
    template.assets.images = [];
  }

  if (!Array.isArray(template.assets.fonts)) {
    template.assets.fonts = [];
  }

  for (const file of files) {
    if (file.fieldname === 'templateFile') {
      continue;
    }

    if (file.fieldname.startsWith('asset:')) {
      const assetId = file.fieldname.slice('asset:'.length);
      const existing = template.assets.images.find((img) => img.id === assetId);
      if (existing) {
        existing.path = file.path;
        delete existing.url;
        delete existing.dataUrl;
      } else {
        template.assets.images.push({
          id: assetId,
          path: file.path
        });
      }
    }

    if (file.fieldname.startsWith('font:')) {
      const family = file.fieldname.slice('font:'.length);
      template.assets.fonts.push({
        family,
        path: file.path
      });
    }
  }

  return template;
}

function buildOptions(req) {
  const body = req.body || {};
  const options = parsePossiblyJson(body.options, {});
  const formats = body.formats
    ? String(body.formats)
        .split(',')
        .map((item) => item.trim())
        .filter(Boolean)
    : options.formats;

  return {
    ...options,
    formats: formats && formats.length ? formats : ['png', 'jpg', 'webp', 'pdf', 'svg', 'tiff'],
    dpi: parseNumber(body.dpi, options.dpi || 300),
    bleed:
      body.bleedMm != null
        ? { value: parseNumber(body.bleedMm, 3), unit: 'mm' }
        : options.bleed,
    safeMargin:
      body.safeMarginMm != null
        ? { value: parseNumber(body.safeMarginMm, 3), unit: 'mm' }
        : options.safeMargin,
    showCropMarks: parseBoolean(body.showCropMarks, options.showCropMarks ?? true),
    showSafetyGuides: parseBoolean(body.showSafetyGuides, options.showSafetyGuides ?? false),
    colorProfile: body.colorProfile || options.colorProfile || 'cmyk'
  };
}

async function loadTemplateFromRequest(req) {
  if (req.body && req.body.template) {
    return parsePossiblyJson(req.body.template, null);
  }

  if (looksLikeTemplatePayload(req.body)) {
    return req.body;
  }

  const templateFile = (req.files || []).find((file) => file.fieldname === 'templateFile');
  if (!templateFile) {
    return null;
  }

  return JSON.parse(fs.readFileSync(templateFile.path, 'utf-8'));
}

function loadFabricDocumentFromRequest(req) {
  const body = req.body || {};
  if (!body.fabricDocument) {
    return looksLikeFabricDocumentPayload(body) ? body : null;
  }

  return parsePossiblyJson(body.fabricDocument, null);
}

function toPublicUrl(outputPath) {
  return outputPath.startsWith(path.join(process.cwd(), 'output'))
    ? `/output/${path.relative(path.join(process.cwd(), 'output'), outputPath).replace(/\\/g, '/')}`
    : null;
}

function formatResults(results = []) {
  return results.map((result) => ({
    ...result,
    url: result.outputPath ? toPublicUrl(result.outputPath) : null
  }));
}

function getMimeTypeForFormat(format) {
  switch (String(format || 'png').toLowerCase()) {
    case 'jpg':
    case 'jpeg':
      return 'image/jpeg';
    case 'webp':
      return 'image/webp';
    case 'tif':
    case 'tiff':
      return 'image/tiff';
    case 'svg':
      return 'image/svg+xml';
    case 'pdf':
      return 'application/pdf';
    case 'png':
    default:
      return 'image/png';
  }
}

function serializeJob(job) {
  return {
    id: job.id,
    status: job.status,
    progress: job.progress,
    error: job.error,
    createdAt: job.createdAt,
    startedAt: job.startedAt,
    completedAt: job.completedAt,
    outputDir: job.outputDir,
    fileName: job.fileName,
    files: formatResults(job.result || [])
  };
}

function createZipArchive(job) {
  return new Promise((resolve, reject) => {
    const zipPath = path.join(job.outputDir, `${job.fileName}.zip`);
    const output = fs.createWriteStream(zipPath);
    const archive = archiver('zip', { zlib: { level: 9 } });

    output.on('close', () => resolve(zipPath));
    archive.on('error', reject);
    archive.pipe(output);

    for (const file of job.result || []) {
      if (!file.outputPath || !fs.existsSync(file.outputPath)) {
        continue;
      }

      archive.file(file.outputPath, { name: path.basename(file.outputPath) });
    }

    archive.finalize();
  });
}

function buildJobPayload(req, template) {
  const fileName = req.body.fileName || template.name || template.title || 'render-job';

  return {
    fileName,
    template,
    options: {
      ...buildOptions(req),
      baseDir: process.cwd()
    }
  };
}

function normalizePageName(template, pageName) {
  const pages = template.pages || [];
  if (!pages.length) {
    return null;
  }

  if (!pageName) {
    return pages[0].name;
  }

  const match = pages.find((page) => page.name === pageName);
  return match ? match.name : pages[0].name;
}

async function renderTemplatePreview(template, options = {}) {
  const pageName = normalizePageName(template, options.page);
  const previewTemplate = pageName
    ? {
        ...template,
        pages: (template.pages || []).filter((page) => page.name === pageName)
      }
    : template;

  return renderTemplate(previewTemplate, {
    format: 'png',
    dpi: 150,
    bleed: 0,
    safeMargin: 0,
    showCropMarks: false,
    showSafetyGuides: false,
    colorProfile: 'srgb'
  });
}

// Sanitize Fabric.js canvas objects to fix skia-canvas incompatibilities
function sanitizeFabricDocument(doc) {
  if (!doc || typeof doc !== 'object') return doc;
  const sanitizeObjects = (objects) => {
    if (!Array.isArray(objects)) return objects;
    return objects.map((obj) => {
      if (!obj) return obj;
      const sanitized = { ...obj };
      // skia-canvas does not support 'alphabetical' textBaseline — replace with 'alphabetic'
      if (sanitized.textBaseline === 'alphabetical') {
        sanitized.textBaseline = 'alphabetic';
      }
      if (sanitized.objects) sanitized.objects = sanitizeObjects(sanitized.objects);
      return sanitized;
    });
  };
  if (doc.objects) doc.objects = sanitizeObjects(doc.objects);
  if (Array.isArray(doc.pages)) {
    doc.pages = doc.pages.map((p) => {
      if (p && p.objects) p.objects = sanitizeObjects(p.objects);
      return p;
    });
  }
  return doc;
}

function createServer() {
  const app = express();
  const queue = new RenderJobQueue({ outputRoot });

  app.use(express.json({ limit: '100mb' }));
  app.use(express.urlencoded({ extended: true, limit: '100mb' }));
  app.use('/vendor/fabric', express.static(path.join(process.cwd(), 'node_modules', 'fabric', 'dist')));
  app.use('/public', express.static(publicRoot));
  app.use('/output', express.static(path.join(process.cwd(), 'output')));

  app.get('/health', (_req, res) => {
    res.json({
      ok: true,
      formats: SUPPORTED_EXPORT_FORMATS,
      fabricApi: {
        preview: '/api/fabric/preview',
        render: '/api/fabric/render',
        sharedRender: '/render'
      },
      queue: {
        concurrency: queue.concurrency,
        queued: queue.pending.length,
        active: queue.activeCount
      }
    });
  });

  app.get('/api/presets', (_req, res) => {
    res.json({
      ok: true,
      presets: listPresetSummaries()
    });
  });

  app.get('/api/templates', (_req, res) => {
    res.json({
      ok: true,
      templates: listTemplates()
    });
  });

  app.get('/api/templates/:templateId', (req, res) => {
    const template = getTemplate(req.params.templateId, { themeId: req.query.themeId });
    if (!template) {
      res.status(404).json({ ok: false, error: 'Template not found' });
      return;
    }

    res.json({
      ok: true,
      template
    });
  });

  app.get('/api/templates/:templateId/preview', async (req, res) => {
    try {
      const template = getTemplate(req.params.templateId, { themeId: req.query.themeId });
      if (!template) {
        res.status(404).json({ ok: false, error: 'Template not found' });
        return;
      }

      const buffer = await renderTemplatePreview(template, { page: req.query.page });
      res.type('png').send(buffer);
    } catch (error) {
      res.status(500).json({ ok: false, error: error.message });
    }
  });

  app.post('/api/admin/templates', (req, res) => {
    try {
      const template = createAdminTemplate(req.body || {});
      res.status(201).json({
        ok: true,
        template: summarizeTemplate(template)
      });
    } catch (error) {
      res.status(400).json({
        ok: false,
        error: error.message
      });
    }
  });

  app.post('/api/fabric/preview', async (req, res) => {
    try {
      const fabricDocument = loadFabricDocumentFromRequest(req) || req.body || null;
      if (!fabricDocument) {
        res.status(400).json({
          ok: false,
          error: 'Missing fabricDocument. Provide JSON body.fabricDocument or send the Fabric document as the request body.'
        });
        return;
      }

      const buffer = await renderFabricDocument(fabricDocument, {
        format: req.body.format || 'png',
        ...buildOptions(req)
      });
      res.type(getMimeTypeForFormat(req.body.format || 'png')).send(buffer);
    } catch (error) {
      res.status(500).json({ ok: false, error: error.message });
    }
  });

  app.post('/api/fabric/render', async (req, res) => {
    try {
      const fabricDocument = loadFabricDocumentFromRequest(req) || req.body || null;
      if (!fabricDocument) {
        res.status(400).json({
          ok: false,
          error: 'Missing fabricDocument. Provide JSON body.fabricDocument or send the Fabric document as the request body.'
        });
        return;
      }

      const fileName = req.body.fileName || fabricDocument.name || fabricDocument.title || 'fabric-render';
      const outputDir = path.join(outputRoot, `${Date.now()}-fabric`);
      const results = await exportFabricDocument(fabricDocument, {
        ...buildOptions(req),
        outputDir,
        fileName,
        baseDir: process.cwd()
      });

      res.json({
        ok: true,
        mode: 'fabric-sync',
        outputDir,
        files: formatResults(results)
      });
    } catch (error) {
      res.status(500).json({
        ok: false,
        error: error.message
      });
    }
  });

  // /render accepts BOTH application/json AND multipart/form-data
  const renderHandler = async (req, res) => {
    try {
      let fabricDocument = loadFabricDocumentFromRequest(req);
      if (fabricDocument) {
        fabricDocument = sanitizeFabricDocument(fabricDocument);
        const fileName = req.body.fileName || fabricDocument.name || fabricDocument.title || 'fabric-render';
        const outputDir = path.join(outputRoot, `${Date.now()}-fabric-sync`);
        const results = await exportFabricDocument(fabricDocument, {
          ...buildOptions(req),
          outputDir,
          fileName,
          baseDir: process.cwd()
        });

        res.json({
          ok: true,
          mode: 'fabric-sync',
          outputDir,
          files: formatResults(results)
        });
        return;
      }

      const template = await loadTemplateFromRequest(req);
      if (!template) {
        res.status(400).json({
          error: 'Missing template or fabricDocument. Provide JSON body.template, JSON body.fabricDocument, or multipart field templateFile.'
        });
        return;
      }

      patchTemplateAssets(template, req.files || []);

      const fileName = req.body.fileName || template.name || template.title || 'render';
      const outputDir = path.join(outputRoot, `${Date.now()}-sync`);
      const results = await exportTemplate(template, {
        ...buildOptions(req),
        outputDir,
        fileName,
        baseDir: process.cwd()
      });

      res.json({
        ok: true,
        mode: 'sync',
        outputDir,
        files: formatResults(results)
      });
    } catch (error) {
      res.status(500).json({
        ok: false,
        error: error.message
      });
    }
  };

  // JSON requests go directly; multipart requests go through multer first
  app.post('/render', (req, res, next) => {
    const ct = req.headers['content-type'] || '';
    if (ct.includes('multipart/form-data')) {
      upload.any()(req, res, (err) => {
        if (err) return res.status(400).json({ ok: false, error: err.message });
        renderHandler(req, res);
      });
    } else {
      renderHandler(req, res);
    }
  });

  app.post('/jobs', upload.any(), async (req, res) => {
    try {
      const template = await loadTemplateFromRequest(req);
      if (!template) {
        res.status(400).json({
          error: 'Missing template. Provide JSON body.template or multipart field templateFile.'
        });
        return;
      }

      patchTemplateAssets(template, req.files || []);
      const job = queue.createJob(buildJobPayload(req, template));

      res.status(202).json({
        ok: true,
        job: serializeJob(job),
        statusUrl: `/jobs/${job.id}`,
        waitUrl: `/jobs/${job.id}/wait`,
        downloadUrl: `/jobs/${job.id}/download`
      });
    } catch (error) {
      res.status(500).json({
        ok: false,
        error: error.message
      });
    }
  });

  app.get('/jobs/:jobId', (req, res) => {
    const job = queue.getJob(req.params.jobId);
    if (!job) {
      res.status(404).json({ ok: false, error: 'Job not found' });
      return;
    }

    res.json({
      ok: true,
      job: serializeJob(job)
    });
  });

  app.post('/jobs/:jobId/wait', async (req, res) => {
    try {
      const job = await queue.waitForJob(req.params.jobId);
      res.json({
        ok: true,
        job: serializeJob(job)
      });
    } catch (error) {
      res.status(404).json({ ok: false, error: error.message });
    }
  });

  app.get('/jobs/:jobId/download', async (req, res) => {
    const job = queue.getJob(req.params.jobId);
    if (!job) {
      res.status(404).json({ ok: false, error: 'Job not found' });
      return;
    }

    if (job.status !== 'completed') {
      res.status(409).json({ ok: false, error: 'Job is not ready for download yet' });
      return;
    }

    try {
      const zipPath = path.join(job.outputDir, `${job.fileName}.zip`);
      const finalZipPath = fs.existsSync(zipPath) ? zipPath : await createZipArchive(job);
      res.download(finalZipPath);
    } catch (error) {
      res.status(500).json({ ok: false, error: error.message });
    }
  });

  app.get(['/', '/admin'], (_req, res) => {
    res.sendFile(path.join(publicRoot, 'index.html'));
  });

  return app;
}

if (require.main === module) {
  const port = Number(process.env.PORT || 3000);
  const app = createServer();
  app.listen(port, () => {
    console.log(`Render API listening on http://localhost:${port}`);
    console.log(`Uploads: ${uploadRoot}`);
    console.log(`Outputs: ${outputRoot}`);
  });
}

module.exports = { createServer };
