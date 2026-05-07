const fs = require('fs');
const os = require('os');
const path = require('path');
const sharp = require('sharp');
const skia = require('skia-canvas');

class MockDocument {}

const SUPPORTED_EXPORT_FORMATS = new Set([
  'png',
  'jpg',
  'jpeg',
  'webp',
  'pdf',
  'svg',
  'tif',
  'tiff'
]);
const SHARP_RASTER_FORMATS = new Set(['png', 'jpg', 'jpeg', 'webp', 'tif', 'tiff']);
const CMYK_CAPABLE_RASTER_FORMATS = new Set(['jpg', 'jpeg', 'tif', 'tiff']);
const DEFAULT_FABRIC_CANVAS_WIDTH = 1080;
const DEFAULT_FABRIC_CANVAS_HEIGHT = 1080;

function createCanvasElement(width = 800, height = 600) {
  const canvas = new skia.Canvas(width, height);
  const originalGetContext = canvas.getContext.bind(canvas);

  canvas.getContext = function getContext(type, options) {
    const ctx = originalGetContext(type, options);
    if (ctx && !ctx.canvas) {
      Object.defineProperty(ctx, 'canvas', {
        value: canvas,
        writable: true,
        configurable: true
      });
    }
    return ctx;
  };

  canvas.style = {};
  canvas.classList = { add() {}, remove() {} };
  canvas.setAttribute = () => {};
  canvas.removeAttribute = () => {};
  canvas.getAttribute = () => null;

  return canvas;
}

function createImageElement() {
  const image = new skia.Image();

  image.style = {};
  image.classList = { add() {}, remove() {} };
  image.setAttribute = (name, value) => {
    if (name === 'src') {
      image.src = value;
    } else {
      image[name] = value;
    }
  };
  image.removeAttribute = (name) => {
    if (name in image) {
      image[name] = undefined;
    }
  };
  image.getAttribute = (name) => image[name] ?? null;

  return image;
}

function ensureFabricNodeEnvironment() {
  if (global.__FABRIC_NODE_READY__) {
    return;
  }

  global.Document = MockDocument;
  global.HTMLDocument = MockDocument;

  global.document = {
    documentElement: { style: {} },
    createElement(tag) {
      const normalizedTag = String(tag || '').toLowerCase();
      if (normalizedTag === 'canvas') {
        return createCanvasElement();
      }

      if (normalizedTag === 'img' || normalizedTag === 'image') {
        return createImageElement();
      }

      return {
        style: {},
        classList: { add() {}, remove() {} },
        setAttribute() {},
        removeAttribute() {},
        getAttribute() {
          return null;
        }
      };
    },
    getElementById() {
      return null;
    }
  };

  Object.setPrototypeOf(global.document, MockDocument.prototype);

  global.window = {
    document: global.document,
    devicePixelRatio: 1,
    setTimeout,
    clearTimeout,
    Image: skia.Image,
    location: { href: 'http://localhost' }
  };

  global.__FABRIC_NODE_READY__ = true;
}

ensureFabricNodeEnvironment();

const { fabric } = require('fabric');
fabric.document = global.document;
fabric.window = global.window;
fabric.isLikelyNode = true;
fabric.nodeCanvas = createCanvasElement;

const { loadAssets } = require('./assetLoader');
const { hydrateLayers } = require('./hydration');

function validateTemplate(template) {
  if (!template || typeof template !== 'object') {
    throw new Error('INVALID_JSON: Template must be an object');
  }

  const hasSinglePage = template.canvas && Array.isArray(template.layers);
  const hasMultiPage = Array.isArray(template.pages) && template.pages.length > 0;

  if (!hasSinglePage && !hasMultiPage) {
    throw new Error('INVALID_JSON: Template must provide canvas/layers or pages');
  }

  if (hasSinglePage && (!template.canvas.width || !template.canvas.height)) {
    throw new Error('INVALID_JSON: canvas.width and canvas.height are required');
  }
}

function parseMeasurement(value, dpi) {
  if (value == null) {
    return 0;
  }

  if (typeof value === 'number') {
    return Math.round(value);
  }

  if (typeof value === 'object' && typeof value.value === 'number') {
    switch ((value.unit || 'px').toLowerCase()) {
      case 'mm':
        return Math.round((value.value / 25.4) * dpi);
      case 'cm':
        return Math.round((value.value / 2.54) * dpi);
      case 'in':
        return Math.round(value.value * dpi);
      case 'px':
      default:
        return Math.round(value.value);
    }
  }

  return 0;
}

function normalizeFormat(format) {
  let normalized = String(format || 'png').toLowerCase();
  if (normalized === 'tif') {
    normalized = 'tiff';
  }

  if (!SUPPORTED_EXPORT_FORMATS.has(normalized)) {
    throw new Error(`EXPORT_FORMAT_ERROR: Unsupported format "${format}"`);
  }

  return normalized;
}

function normalizeFormats(options = {}) {
  const formats = options.formats || [options.format || 'png'];
  return [...new Set(formats.map(normalizeFormat))];
}

function normalizePrintOptions(template, options = {}) {
  const templatePrint = (template.canvas && template.canvas.print) || template.print || {};
  const dpi = options.dpi || (template.canvas && template.canvas.dpi) || templatePrint.dpi || 300;
  const bleed = parseMeasurement(
    options.bleed != null ? options.bleed : templatePrint.bleed,
    dpi
  );
  const safeMargin = parseMeasurement(
    options.safeMargin != null ? options.safeMargin : templatePrint.safeMargin,
    dpi
  );
  const showCropMarks =
    options.showCropMarks != null ? options.showCropMarks : templatePrint.showCropMarks || false;
  const showSafetyGuides =
    options.showSafetyGuides != null
      ? options.showSafetyGuides
      : templatePrint.showSafetyGuides || false;
  const colorProfile =
    String(options.colorProfile || templatePrint.colorProfile || 'srgb').toLowerCase() === 'cmyk'
      ? 'cmyk'
      : 'srgb';

  return {
    dpi,
    bleed,
    safeMargin,
    showCropMarks,
    showSafetyGuides,
    colorProfile
  };
}

function normalizeTemplatePages(template) {
  if (Array.isArray(template.pages) && template.pages.length > 0) {
    return template.pages.map((page, index) => ({
      version: template.version,
      name: page.name || page.title || `page-${index + 1}`,
      assets: template.assets,
      canvas: {
        ...(template.canvas || {}),
        ...(page.canvas || {})
      },
      layers: page.layers || [],
      metadata: page.metadata || {}
    }));
  }

  return [template];
}

function resolveOutputPath(templatePath, outputPath, format) {
  if (outputPath) {
    return path.resolve(outputPath);
  }

  const parsed = path.parse(templatePath);
  return path.join(parsed.dir, '..', 'output', `${parsed.name}.${format}`);
}

function buildExportCanvas(sourceCanvas, baseWidth, baseHeight, options = {}) {
  const bleed = options.bleed || 0;
  const cropArea = options.showCropMarks ? Math.max(24, Math.round(options.dpi * 0.125)) : 0;
  const exportWidth = baseWidth + bleed * 2 + cropArea * 2;
  const exportHeight = baseHeight + bleed * 2 + cropArea * 2;
  const drawX = cropArea + bleed;
  const drawY = cropArea + bleed;
  const trimLeft = cropArea + bleed;
  const trimTop = cropArea + bleed;
  const trimRight = trimLeft + baseWidth;
  const trimBottom = trimTop + baseHeight;

  const exportCanvas = createCanvasElement(exportWidth, exportHeight);
  const ctx = exportCanvas.getContext('2d');

  ctx.clearRect(0, 0, exportWidth, exportHeight);
  ctx.drawImage(sourceCanvas, drawX, drawY);

  if (options.showSafetyGuides && options.safeMargin > 0) {
    ctx.save();
    ctx.strokeStyle = 'rgba(0, 180, 255, 0.85)';
    ctx.lineWidth = 1;
    ctx.setLineDash([8, 8]);
    ctx.strokeRect(
      trimLeft + options.safeMargin,
      trimTop + options.safeMargin,
      Math.max(0, baseWidth - options.safeMargin * 2),
      Math.max(0, baseHeight - options.safeMargin * 2)
    );
    ctx.restore();
  }

  if (options.showCropMarks) {
    const markOffset = Math.max(8, Math.round(options.dpi * 0.05));
    const markLength = Math.max(18, Math.round(options.dpi * 0.15));

    ctx.save();
    ctx.strokeStyle = '#000000';
    ctx.lineWidth = 1;

    const segments = [
      [trimLeft, trimTop - markOffset, trimLeft, trimTop - markOffset - markLength],
      [trimLeft - markOffset, trimTop, trimLeft - markOffset - markLength, trimTop],
      [trimRight, trimTop - markOffset, trimRight, trimTop - markOffset - markLength],
      [trimRight + markOffset, trimTop, trimRight + markOffset + markLength, trimTop],
      [trimLeft, trimBottom + markOffset, trimLeft, trimBottom + markOffset + markLength],
      [trimLeft - markOffset, trimBottom, trimLeft - markOffset - markLength, trimBottom],
      [trimRight, trimBottom + markOffset, trimRight, trimBottom + markOffset + markLength],
      [trimRight + markOffset, trimBottom, trimRight + markOffset + markLength, trimBottom]
    ];

    for (const [x1, y1, x2, y2] of segments) {
      ctx.beginPath();
      ctx.moveTo(x1, y1);
      ctx.lineTo(x2, y2);
      ctx.stroke();
    }

    ctx.restore();
  }

  return exportCanvas;
}

function createFabricCanvas(width, height, backgroundColor) {
  const canvas = new fabric.StaticCanvas(null, {
    width,
    height,
    backgroundColor,
    renderOnAddRemove: false,
    enableRetinaScaling: false
  });

  canvas.lowerCanvasEl = createCanvasElement(width, height);
  canvas.contextContainer = canvas.lowerCanvasEl.getContext('2d');

  return canvas;
}

function normalizeFabricDocumentPages(document) {
  if (!document || typeof document !== 'object') {
    throw new Error('FABRIC_DOCUMENT_ERROR: Fabric document must be an object');
  }

  const pages =
    Array.isArray(document.pages) && document.pages.length
      ? document.pages
      : [document];

  return pages.map((page, index) => {
    const json = typeof page.json === 'string' ? JSON.parse(page.json) : page.json || page;
    const width = Number(
      page.width ||
        json.width ||
        document.width ||
        (document.canvas && document.canvas.width) ||
        DEFAULT_FABRIC_CANVAS_WIDTH
    );
    const height = Number(
      page.height ||
        json.height ||
        document.height ||
        (document.canvas && document.canvas.height) ||
        DEFAULT_FABRIC_CANVAS_HEIGHT
    );

    if (!Number.isFinite(width) || !Number.isFinite(height)) {
      throw new Error(`FABRIC_DOCUMENT_ERROR: Page ${index + 1} is missing width/height`);
    }

    return {
      name: page.name || `page-${index + 1}`,
      width,
      height,
      backgroundColor:
        page.backgroundColor ||
        json.background ||
        json.backgroundColor ||
        document.backgroundColor ||
        '#FFFFFF',
      json
    };
  });
}

function loadFabricCanvasFromJson(canvas, json) {
  return new Promise((resolve, reject) => {
    try {
      const maybePromise = canvas.loadFromJSON(json, () => {
        canvas.renderAll();
        resolve(canvas);
      });

      if (maybePromise && typeof maybePromise.then === 'function') {
        maybePromise
          .then(() => {
            canvas.renderAll();
            resolve(canvas);
          })
          .catch(reject);
      }
    } catch (error) {
      reject(error);
    }
  });
}

async function prepareFabricDocument(document, options = {}) {
  const pages = normalizeFabricDocumentPages(document);
  const preparedPages = [];

  for (let index = 0; index < pages.length; index += 1) {
    const page = pages[index];
    const printOptions = normalizePrintOptions(
      {
        canvas: {
          width: page.width,
          height: page.height,
          backgroundColor: page.backgroundColor,
          print: document.print || {}
        }
      },
      options
    );

    const canvas = createFabricCanvas(page.width, page.height, page.backgroundColor);
    await loadFabricCanvasFromJson(canvas, page.json);

    preparedPages.push({
      index,
      name: page.name,
      width: page.width,
      height: page.height,
      backgroundColor: page.backgroundColor,
      printOptions,
      exportCanvas: buildExportCanvas(canvas.lowerCanvasEl, page.width, page.height, printOptions)
    });
  }

  return {
    pageCount: preparedPages.length,
    preparedPages
  };
}

async function buildRasterPipeline(buffer, format, options = {}) {
  let pipeline = sharp(buffer);

  if (options.colorProfile === 'cmyk' && CMYK_CAPABLE_RASTER_FORMATS.has(format)) {
    pipeline = pipeline.flatten({ background: options.matte || '#FFFFFF' });
    pipeline = pipeline.toColourspace('cmyk').withMetadata({ density: options.dpi });
    pipeline = pipeline.withIccProfile('cmyk');
  } else if (SHARP_RASTER_FORMATS.has(format)) {
    pipeline = pipeline.withMetadata({ density: options.dpi }).withIccProfile('srgb');
  }

  switch (format) {
    case 'png':
      return pipeline.png().toBuffer();
    case 'jpg':
    case 'jpeg':
      return pipeline.jpeg({ quality: options.quality || 92, chromaSubsampling: '4:4:4' }).toBuffer();
    case 'webp':
      return pipeline.webp({ quality: options.quality || 92 }).toBuffer();
    case 'tiff':
      return pipeline.tiff({
        quality: options.quality || 92,
        compression: 'lzw',
        predictor: 'horizontal'
      }).toBuffer();
    default:
      throw new Error(`Raster format "${format}" is not supported by Sharp pipeline`);
  }
}

async function exportCanvasBuffer(canvas, format, options = {}) {
  if (format === 'pdf' || format === 'svg') {
    return canvas.toBuffer(format, {
      quality: options.quality ? options.quality / 100 : 0.92,
      matte: options.matte
    });
  }

  const rasterSeed = await canvas.toBuffer('png', {
    quality: options.quality ? options.quality / 100 : 0.92,
    matte: options.matte
  });

  return buildRasterPipeline(rasterSeed, format, options);
}

async function buildMultiPagePdfBuffer(preparedPages, options = {}) {
  if (preparedPages.length === 0) {
    throw new Error('PDF_EXPORT_ERROR: No pages available for PDF export');
  }

  const firstPage = preparedPages[0];
  const pdfCanvas = createCanvasElement(firstPage.exportCanvas.width, firstPage.exportCanvas.height);
  let ctx = pdfCanvas.getContext('2d');
  ctx.drawImage(firstPage.exportCanvas, 0, 0);

  for (let index = 1; index < preparedPages.length; index += 1) {
    const page = preparedPages[index];
    ctx = pdfCanvas.newPage(page.exportCanvas.width, page.exportCanvas.height);
    ctx.drawImage(page.exportCanvas, 0, 0);
  }

  return pdfCanvas.toBuffer('pdf', {
    quality: options.quality ? options.quality / 100 : 0.92,
    matte: options.matte
  });
}

function buildExportNotes(formats, options, pageCount = 1) {
  const notes = [];

  if (pageCount > 1 && formats.includes('pdf')) {
    notes.push('Multi-page PDF export is enabled for front/back or other multi-page templates.');
  }

  if (options.colorProfile === 'cmyk') {
    notes.push('CMYK color conversion is applied to TIFF and JPEG outputs.');
    if (formats.includes('pdf')) {
      notes.push(
        'PDF is generated through Skia/Fabric and remains RGB/vector-friendly in this stack; use the TIFF or JPEG companion for strict CMYK print workflows.'
      );
    }
  }

  return notes;
}

async function prepareRender(template, options = {}) {
  validateTemplate(template);
  const pages = normalizeTemplatePages(template);
  const assetMap = await loadAssets(template, {
    baseDir: options.baseDir,
    requestTimeoutMs: options.requestTimeoutMs
  });
  const preparedPages = [];

  for (let index = 0; index < pages.length; index += 1) {
    const pageTemplate = pages[index];
    const width = options.width || pageTemplate.canvas.width;
    const height = options.height || pageTemplate.canvas.height;
    const backgroundColor = pageTemplate.canvas.backgroundColor || '#FFFFFF';
    const printOptions = normalizePrintOptions(pageTemplate, options);
    const canvas = createFabricCanvas(width, height, backgroundColor);

    await hydrateLayers(canvas, pageTemplate.layers, assetMap);

    preparedPages.push({
      index,
      name: pageTemplate.name || `page-${index + 1}`,
      width,
      height,
      backgroundColor,
      printOptions,
      exportCanvas: buildExportCanvas(canvas.lowerCanvasEl, width, height, printOptions)
    });
  }

  return {
    pageCount: preparedPages.length,
    preparedPages
  };
}

async function renderTemplate(template, options = {}) {
  const prepared = await prepareRender(template, options);
  const page = prepared.preparedPages[0];
  const outputFormat = normalizeFormat(options.format || 'png');
  const buffer =
    outputFormat === 'pdf' && prepared.pageCount > 1
      ? await buildMultiPagePdfBuffer(prepared.preparedPages, {
          quality: options.quality,
          matte: page.backgroundColor
        })
      : await exportCanvasBuffer(page.exportCanvas, outputFormat, {
          ...page.printOptions,
          quality: options.quality,
          matte: page.backgroundColor
        });

  if (options.outputPath) {
    fs.mkdirSync(path.dirname(options.outputPath), { recursive: true });
    fs.writeFileSync(options.outputPath, buffer);
  }

  return options.returnBuffer === false ? options.outputPath : buffer;
}

async function renderFabricDocument(document, options = {}) {
  const prepared = await prepareFabricDocument(document, options);
  const page = prepared.preparedPages[0];
  const outputFormat = normalizeFormat(options.format || 'png');
  const buffer =
    outputFormat === 'pdf' && prepared.pageCount > 1
      ? await buildMultiPagePdfBuffer(prepared.preparedPages, {
          quality: options.quality,
          matte: page.backgroundColor
        })
      : await exportCanvasBuffer(page.exportCanvas, outputFormat, {
          ...page.printOptions,
          quality: options.quality,
          matte: page.backgroundColor
        });

  if (options.outputPath) {
    fs.mkdirSync(path.dirname(options.outputPath), { recursive: true });
    fs.writeFileSync(options.outputPath, buffer);
  }

  return options.returnBuffer === false ? options.outputPath : buffer;
}

async function exportTemplate(template, options = {}) {
  const prepared = await prepareRender(template, options);
  const formats = normalizeFormats(options);
  const baseOutputPath = options.outputPath ? path.resolve(options.outputPath) : null;
  const outputDir = options.outputDir
    ? path.resolve(options.outputDir)
    : baseOutputPath
      ? path.dirname(baseOutputPath)
      : path.resolve(options.baseDir || process.cwd(), '../output');
  const baseName = options.fileName
    ? path.parse(options.fileName).name
    : baseOutputPath
      ? path.parse(baseOutputPath).name
      : 'render';
  const firstPage = prepared.preparedPages[0];
  const notes = buildExportNotes(formats, firstPage.printOptions, prepared.pageCount);
  const results = [];

  for (const format of formats) {
    if (format === 'pdf' && prepared.pageCount > 1) {
      const outputPath = path.join(outputDir, `${baseName}.pdf`);
      const buffer = await buildMultiPagePdfBuffer(prepared.preparedPages, {
        quality: options.quality,
        matte: firstPage.backgroundColor
      });

      fs.mkdirSync(path.dirname(outputPath), { recursive: true });
      fs.writeFileSync(outputPath, buffer);

      results.push({
        format,
        outputPath,
        bytes: buffer.length,
        dpi: firstPage.printOptions.dpi,
        bleed: firstPage.printOptions.bleed,
        safeMargin: firstPage.printOptions.safeMargin,
        colorProfile: 'srgb',
        pageCount: prepared.pageCount,
        note:
          firstPage.printOptions.colorProfile === 'cmyk' && notes.length > 0
            ? notes[notes.length - 1]
            : undefined
      });
      continue;
    }

    for (const page of prepared.preparedPages) {
      const suffix = prepared.pageCount > 1 ? `-page-${String(page.index + 1).padStart(2, '0')}` : '';
      const outputPath = path.join(outputDir, `${baseName}${suffix}.${format}`);
      const buffer = await exportCanvasBuffer(page.exportCanvas, format, {
        ...page.printOptions,
        quality: options.quality,
        matte: page.backgroundColor
      });

      fs.mkdirSync(path.dirname(outputPath), { recursive: true });
      fs.writeFileSync(outputPath, buffer);

      results.push({
        format,
        outputPath,
        bytes: buffer.length,
        dpi: page.printOptions.dpi,
        bleed: page.printOptions.bleed,
        safeMargin: page.printOptions.safeMargin,
        colorProfile:
          page.printOptions.colorProfile === 'cmyk' && CMYK_CAPABLE_RASTER_FORMATS.has(format)
            ? 'cmyk'
            : 'srgb',
        pageIndex: page.index + 1,
        pageName: page.name
      });
    }
  }

  if (options.writeManifest !== false) {
    const manifestPath = path.join(outputDir, `${baseName}.manifest.json`);
    const manifest = {
      fileName: baseName,
      generatedAt: new Date().toISOString(),
      pageCount: prepared.pageCount,
      print: firstPage.printOptions,
      outputs: results,
      notes
    };
    fs.writeFileSync(manifestPath, JSON.stringify(manifest, null, 2));
    results.push({
      format: 'manifest',
      outputPath: manifestPath,
      bytes: fs.statSync(manifestPath).size
    });
  }

  return results;
}

async function exportFabricDocument(document, options = {}) {
  const prepared = await prepareFabricDocument(document, options);
  const formats = normalizeFormats(options);
  const baseOutputPath = options.outputPath ? path.resolve(options.outputPath) : null;
  const outputDir = options.outputDir
    ? path.resolve(options.outputDir)
    : baseOutputPath
      ? path.dirname(baseOutputPath)
      : path.resolve(options.baseDir || process.cwd(), '../output');
  const baseName = options.fileName
    ? path.parse(options.fileName).name
    : baseOutputPath
      ? path.parse(baseOutputPath).name
      : 'fabric-render';
  const firstPage = prepared.preparedPages[0];
  const notes = buildExportNotes(formats, firstPage.printOptions, prepared.pageCount);
  const results = [];

  for (const format of formats) {
    if (format === 'pdf' && prepared.pageCount > 1) {
      const outputPath = path.join(outputDir, `${baseName}.pdf`);
      const buffer = await buildMultiPagePdfBuffer(prepared.preparedPages, {
        quality: options.quality,
        matte: firstPage.backgroundColor
      });

      fs.mkdirSync(path.dirname(outputPath), { recursive: true });
      fs.writeFileSync(outputPath, buffer);

      results.push({
        format,
        outputPath,
        bytes: buffer.length,
        dpi: firstPage.printOptions.dpi,
        bleed: firstPage.printOptions.bleed,
        safeMargin: firstPage.printOptions.safeMargin,
        colorProfile: 'srgb',
        pageCount: prepared.pageCount,
        note:
          firstPage.printOptions.colorProfile === 'cmyk' && notes.length > 0
            ? notes[notes.length - 1]
            : undefined
      });
      continue;
    }

    for (const page of prepared.preparedPages) {
      const suffix = prepared.pageCount > 1 ? `-page-${String(page.index + 1).padStart(2, '0')}` : '';
      const outputPath = path.join(outputDir, `${baseName}${suffix}.${format}`);
      const buffer = await exportCanvasBuffer(page.exportCanvas, format, {
        ...page.printOptions,
        quality: options.quality,
        matte: page.backgroundColor
      });

      fs.mkdirSync(path.dirname(outputPath), { recursive: true });
      fs.writeFileSync(outputPath, buffer);

      results.push({
        format,
        outputPath,
        bytes: buffer.length,
        dpi: page.printOptions.dpi,
        bleed: page.printOptions.bleed,
        safeMargin: page.printOptions.safeMargin,
        colorProfile:
          page.printOptions.colorProfile === 'cmyk' && CMYK_CAPABLE_RASTER_FORMATS.has(format)
            ? 'cmyk'
            : 'srgb',
        pageCount: prepared.pageCount,
        pageIndex: page.index + 1,
        pageName: page.name,
        note: notes[0]
      });
    }
  }

  if (options.writeManifest !== false) {
    const manifestPath = path.join(outputDir, `${baseName}.manifest.json`);
    const manifest = {
      fileName: baseName,
      generatedAt: new Date().toISOString(),
      pageCount: prepared.pageCount,
      print: firstPage.printOptions,
      outputs: results,
      notes
    };
    fs.writeFileSync(manifestPath, JSON.stringify(manifest, null, 2));
    results.push({
      format: 'manifest',
      outputPath: manifestPath,
      bytes: fs.statSync(manifestPath).size
    });
  }

  return results;
}

async function readTemplateFromFile(templatePath) {
  const absolutePath = path.resolve(templatePath);
  if (!fs.existsSync(absolutePath)) {
    throw new Error(`FILE_NOT_FOUND: Cannot find template at ${absolutePath}`);
  }

  try {
    return JSON.parse(fs.readFileSync(absolutePath, 'utf-8'));
  } catch (e) {
    throw new Error(`JSON_PARSE_ERROR: Invalid JSON structure in template ${absolutePath}`);
  }
}

async function renderFromFile(templatePath, options = {}) {
  const absolutePath = path.resolve(templatePath);
  const template = await readTemplateFromFile(absolutePath);

  return renderTemplate(template, {
    ...options,
    baseDir: options.baseDir || path.dirname(absolutePath)
  });
}

async function exportFromFile(templatePath, options = {}) {
  const absolutePath = path.resolve(templatePath);
  const template = await readTemplateFromFile(absolutePath);

  return exportTemplate(template, {
    ...options,
    fileName: options.fileName || path.parse(absolutePath).name,
    baseDir: options.baseDir || path.dirname(absolutePath)
  });
}

async function renderJob(job, sharedOptions) {
  const templatePath = typeof job === 'string' ? job : job.templatePath;
  const jobOptions = typeof job === 'string' ? {} : { ...job };
  delete jobOptions.templatePath;

  const format = normalizeFormat(jobOptions.format || sharedOptions.format || 'png');
  const resolvedOutputPath = resolveOutputPath(
    templatePath,
    jobOptions.outputPath || sharedOptions.outputPath,
    format
  );

  const startedAt = Date.now();
  await renderFromFile(templatePath, {
    ...sharedOptions,
    ...jobOptions,
    format,
    outputPath: resolvedOutputPath,
    returnBuffer: false
  });

  return {
    templatePath: path.resolve(templatePath),
    outputPath: resolvedOutputPath,
    format,
    durationMs: Date.now() - startedAt
  };
}

async function renderBatch(jobs, options = {}) {
  if (!Array.isArray(jobs) || jobs.length === 0) {
    throw new Error('BATCH_RENDER_ERROR: At least one render job is required');
  }

  const concurrency = Math.max(
    1,
    Math.min(options.concurrency || Math.max(2, os.cpus().length - 1), jobs.length)
  );
  const results = new Array(jobs.length);
  let cursor = 0;

  async function worker() {
    while (true) {
      const currentIndex = cursor;
      cursor += 1;

      if (currentIndex >= jobs.length) {
        return;
      }

      results[currentIndex] = await renderJob(jobs[currentIndex], options);
    }
  }

  await Promise.all(Array.from({ length: concurrency }, worker));
  return results;
}

module.exports = {
  SUPPORTED_EXPORT_FORMATS: [...SUPPORTED_EXPORT_FORMATS],
  renderTemplate,
  renderFabricDocument,
  exportTemplate,
  exportFabricDocument,
  renderFromFile,
  exportFromFile,
  renderBatch,
  readTemplateFromFile
};
