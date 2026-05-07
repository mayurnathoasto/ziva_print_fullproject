const { fabric } = require('fabric');

function toDataUrl(asset) {
  return `data:${asset.mimeType || 'image/png'};base64,${asset.buffer.toString('base64')}`;
}

function cloneProps(properties = {}) {
  const props = { ...properties };
  delete props.objects;
  delete props.text;
  delete props.points;
  delete props.srcId;
  return props;
}

function createImage(asset, props) {
  return new Promise((resolve, reject) => {
    fabric.Image.fromURL(
      toDataUrl(asset),
      (img) => {
        if (!img) {
          reject(new Error('Fabric could not create image from provided asset'));
          return;
        }

        img.set(props);
        resolve(img);
      },
      { crossOrigin: 'anonymous' }
    );
  });
}

async function createLayerObject(layer, assetMap) {
  const properties = layer.properties || {};
  const props = cloneProps(properties);

  switch (layer.type) {
    case 'rect':
      return new fabric.Rect(props);
    case 'circle':
      return new fabric.Circle(props);
    case 'ellipse':
      return new fabric.Ellipse(props);
    case 'triangle':
      return new fabric.Triangle(props);
    case 'line':
      return new fabric.Line(properties.points || [0, 0, 0, 0], props);
    case 'text':
      return new fabric.Text(properties.text || '', props);
    case 'textbox':
      return new fabric.Textbox(properties.text || '', props);
    case 'itext':
      return new fabric.IText(properties.text || '', props);
    case 'path':
      return new fabric.Path(properties.path || '', props);
    case 'polygon':
      return new fabric.Polygon(properties.points || [], props);
    case 'polyline':
      return new fabric.Polyline(properties.points || [], props);
    case 'group': {
      const children = await createLayerObjects(properties.objects || [], assetMap, false);
      return new fabric.Group(children, props);
    }
    case 'image': {
      if (!properties.srcId) {
        throw new Error(`Image layer "${layer.id || 'unknown'}" is missing properties.srcId`);
      }

      const asset = assetMap[properties.srcId];
      if (!asset) {
        throw new Error(`Image asset "${properties.srcId}" was not loaded`);
      }

      return createImage(asset, props);
    }
    default:
      console.warn(`[WARN] Unsupported layer type: ${layer.type}`);
      return null;
  }
}

async function createLayerObjects(layers, assetMap, assignZIndex = true) {
  const objects = [];

  for (const layer of layers || []) {
    if (!layer || layer.visible === false) {
      continue;
    }

    const obj = await createLayerObject(layer, assetMap);
    if (!obj) {
      continue;
    }

    if (assignZIndex) {
      obj.customZIndex = layer.zIndex || 0;
    }

    objects.push(obj);
  }

  return objects;
}

async function hydrateLayers(canvas, layers, assetMap) {
  const objects = await createLayerObjects(layers, assetMap, true);
  objects.sort((a, b) => (a.customZIndex || 0) - (b.customZIndex || 0));

  for (const obj of objects) {
    canvas.add(obj);
  }

  canvas.renderAll();
}

module.exports = { hydrateLayers };
