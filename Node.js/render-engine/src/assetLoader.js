const fs = require('fs');
const axios = require('axios');
const path = require('path');
const { FontLibrary } = require('skia-canvas');

const registeredFonts = new Set();
const DEFAULT_TIMEOUT_MS = 10000;

function detectMimeType(sourcePath, fallback = 'image/png') {
  const ext = path.extname(sourcePath || '').toLowerCase();

  switch (ext) {
    case '.jpg':
    case '.jpeg':
      return 'image/jpeg';
    case '.webp':
      return 'image/webp';
    case '.svg':
      return 'image/svg+xml';
    case '.gif':
      return 'image/gif';
    case '.png':
    default:
      return fallback;
  }
}

function bufferFromDataUrl(dataUrl) {
  const [, mimeType = 'image/png', data = ''] =
    dataUrl.match(/^data:(.*?);base64,(.*)$/) || [];

  if (!data) {
    throw new Error('Invalid data URL supplied for image asset');
  }

  return {
    buffer: Buffer.from(data, 'base64'),
    mimeType
  };
}

function registerFonts(fonts = [], baseDir = process.cwd()) {
  for (const font of fonts) {
    if (!font || !font.family || !font.path) {
      continue;
    }

    const fontPath = path.resolve(baseDir, font.path);
    const cacheKey = `${font.family}:${fontPath}`;
    if (registeredFonts.has(cacheKey)) {
      continue;
    }

    if (!fs.existsSync(fontPath)) {
      console.warn(`[WARN] Font file not found at path: ${fontPath}`);
      continue;
    }

    FontLibrary.use(font.family, [fontPath]);
    registeredFonts.add(cacheKey);
  }
}

async function loadImageAsset(asset, baseDir, requestTimeoutMs) {
  if (!asset || !asset.id) {
    throw new Error('Image asset is missing a stable id');
  }

  if (asset.dataUrl) {
    return bufferFromDataUrl(asset.dataUrl);
  }

  if (asset.url) {
    const response = await axios.get(asset.url, {
      responseType: 'arraybuffer',
      timeout: requestTimeoutMs,
      maxContentLength: 50 * 1024 * 1024
    });

    return {
      buffer: Buffer.from(response.data),
      mimeType: response.headers['content-type'] || detectMimeType(asset.url)
    };
  }

  if (asset.path) {
    const resolvedPath = path.resolve(baseDir, asset.path);
    return {
      buffer: fs.readFileSync(resolvedPath),
      mimeType: detectMimeType(resolvedPath)
    };
  }

  throw new Error(`Image asset "${asset.id}" must provide one of path, url, or dataUrl`);
}

async function loadAssets(template, options = {}) {
  const assetMap = {};
  const baseDir = options.baseDir || process.cwd();
  const requestTimeoutMs = options.requestTimeoutMs || DEFAULT_TIMEOUT_MS;

  registerFonts(template.assets && template.assets.fonts, baseDir);

  const images = (template.assets && template.assets.images) || [];
  await Promise.all(
    images.map(async (imageAsset) => {
      try {
        assetMap[imageAsset.id] = await loadImageAsset(imageAsset, baseDir, requestTimeoutMs);
      } catch (err) {
        const message = err && err.message ? err.message : String(err);
        throw new Error(`Failed to load image asset "${imageAsset.id}": ${message}`);
      }
    })
  );

  return assetMap;
}

module.exports = { loadAssets };
