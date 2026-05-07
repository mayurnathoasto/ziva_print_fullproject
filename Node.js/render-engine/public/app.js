(function () {
  const state = {
    templates: [],
    presets: [],
    template: null,
    themeId: null,
    side: 'front',
    panel: 'product',
    search: '',
    fields: {},
    imagesBySlot: {},
    extraObjectsBySide: {},
    previews: {},
    recentUploads: [],
    textStyles: {},
    lastRender: null,
    notice: '',
    zoom: 1,
    canvas: null,
    activeObject: null,
    selectedSlotId: null,
    history: [],
    historyIndex: -1,
    isRestoringHistory: false,
    isDrawing: false,
    inlineEditor: null
  };

  const graphicsLibrary = [
    createGraphicSvg('#f5ead7', '#b77434', '#593116'),
    createGraphicSvg('#ddeef7', '#56a4cf', '#2b5b7d'),
    createGraphicSvg('#e3f0e4', '#5eac73', '#285836'),
    createGraphicSvg('#f8dfe4', '#cf5870', '#712538'),
    createGraphicSvg('#ece4f8', '#8e6bd3', '#44306b'),
    createGraphicSvg('#fff0d7', '#e09b1f', '#855909')
  ];

  const symbolLibrary = [
    createSymbolSvg('M190 70c0 52-70 130-70 130S50 122 50 70c0-39 31-70 70-70s70 31 70 70zm-70 26c14 0 26-12 26-26s-12-26-26-26-26 12-26 26 12 26 26 26z'),
    createSymbolSvg('M45 40h150c16 0 30 14 30 30v140c0 16-14 30-30 30H45c-16 0-30-14-30-30V70c0-16 14-30 30-30zm0 25v8l75 55 75-55v-8zm150 150V103l-75 54-75-54v112z'),
    createSymbolSvg('M77 18h86c16 0 29 13 29 29v146c0 16-13 29-29 29H77c-16 0-29-13-29-29V47c0-16 13-29 29-29zm24 30c-19 0-34 15-34 34 0 59 55 117 56 119 2 2 5 3 8 3s6-1 8-3c1-2 56-60 56-119 0-19-15-34-34-34h-60z'),
    createSymbolSvg('M120 15c58 0 105 47 105 105s-47 105-105 105S15 178 15 120 62 15 120 15zm0 18c-48 0-87 39-87 87s39 87 87 87 87-39 87-87-39-87-87-87zm-58 93h116v18H62zm49-58h18v116h-18z'),
    createSymbolSvg('M120 16c57 0 104 47 104 104s-47 104-104 104S16 177 16 120 63 16 120 16zm0 21c-17 0-33 27-39 67h78c-6-40-22-67-39-67zm-60 84c3 17 10 32 21 44 5-14 8-29 10-44zm60 82c17 0 33-27 39-67h-78c6 40 22 67 39 67zm29-15c11-12 18-27 21-44h-31c-2 15-5 30-10 44zm0-112h31c-3-17-10-32-21-44 5 14 8 29 10 44zm-58 0h58c-5-31-16-55-29-63-13 8-24 32-29 63zm-11 0c2-15 5-30 10-44-11 12-18 27-21 44zm-10 68H39c3 17 10 32 21 44-5-14-8-29-10-44z')
  ];

  const el = {
    catalogScreen: document.getElementById('catalog-screen'),
    editorScreen: document.getElementById('editor-screen'),
    templateGrid: document.getElementById('template-grid'),
    resultsCount: document.getElementById('template-results-count'),
    rating: document.getElementById('catalog-rating'),
    search: document.getElementById('template-search'),
    jumpToEditor: document.getElementById('jump-to-editor'),
    leftPanel: document.getElementById('left-panel'),
    pageSwitcher: document.getElementById('page-switcher'),
    productName: document.getElementById('editor-product-name'),
    previewBtn: document.getElementById('preview-design-btn'),
    exportBtn: document.getElementById('export-design-btn'),
    backBtn: document.getElementById('go-back-to-catalog'),
    resetBtn: document.getElementById('reload-template'),
    undoBtn: document.getElementById('undo-action'),
    redoBtn: document.getElementById('redo-action'),
    zoomOut: document.getElementById('zoom-out'),
    zoomIn: document.getElementById('zoom-in'),
    zoomValue: document.getElementById('zoom-value'),
    selectedToolbar: document.getElementById('selected-toolbar'),
    previewModal: document.getElementById('preview-modal'),
    closePreviewModal: document.getElementById('close-preview-modal'),
    previewFrontImage: document.getElementById('preview-front-image'),
    previewBackImage: document.getElementById('preview-back-image'),
    previewDownloads: document.getElementById('preview-downloads'),
    previewNote: document.getElementById('preview-note'),
    canvasBoard: document.getElementById('canvas-board'),
    textHotspots: null
  };

  function createGraphicSvg(bg, accent, detail) {
    const svg = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 280 280">
        <rect width="280" height="280" rx="30" fill="${bg}"/>
        <circle cx="82" cy="86" r="40" fill="${accent}" opacity="0.9"/>
        <path d="M34 206 C100 120 164 220 244 82" fill="none" stroke="${detail}" stroke-width="14" stroke-linecap="round"/>
        <rect x="142" y="152" width="78" height="52" rx="12" fill="${accent}" opacity="0.68"/>
      </svg>`;
    return `data:image/svg+xml;base64,${btoa(svg)}`;
  }

  function createSymbolSvg(path) {
    const svg = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240">
        <rect width="240" height="240" rx="40" fill="white"/>
        <path d="${path}" fill="#28a8e0"/>
      </svg>`;
    return `data:image/svg+xml;base64,${btoa(svg)}`;
  }

  function applyShapeClip(object, shape, slot) {
    object.clipPath = null;
    if (shape === 'circle') {
      object.clipPath = new fabric.Circle({
        radius: Math.min(slot.width, slot.height) / 2,
        originX: 'center',
        originY: 'center'
      });
      return;
    }
    if (shape === 'rounded') {
      object.clipPath = new fabric.Rect({
        width: slot.width,
        height: slot.height,
        rx: 26,
        ry: 26,
        originX: 'center',
        originY: 'center'
      });
      return;
    }
    if (shape === 'hexagon') {
      object.clipPath = new fabric.Polygon(
        [
          { x: -slot.width / 2, y: 0 },
          { x: -slot.width * 0.28, y: -slot.height / 2 },
          { x: slot.width * 0.28, y: -slot.height / 2 },
          { x: slot.width / 2, y: 0 },
          { x: slot.width * 0.28, y: slot.height / 2 },
          { x: -slot.width * 0.28, y: slot.height / 2 }
        ],
        {
          originX: 'center',
          originY: 'center'
        }
      );
    }
  }

  function escapeHtml(value) {
    return String(value)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;');
  }

  function clone(value) {
    return JSON.parse(JSON.stringify(value));
  }

  function api(path, options) {
    return fetch(path, options).then(async (response) => {
      const data = await response.json();
      if (!response.ok || data.ok === false) {
        throw new Error(data.error || 'Request failed');
      }
      return data;
    });
  }

  function sideTemplate() {
    return (state.template.pages || []).find((page) => page.name === state.side);
  }

  function slotKey(slotId, sideName) {
    return `${sideName || state.side}:${slotId}`;
  }

  function getAssignedSlotImage(slotId, sideName) {
    return state.imagesBySlot[slotKey(slotId, sideName)];
  }

  function setAssignedSlotImage(slotId, value, sideName) {
    state.imagesBySlot[slotKey(slotId, sideName)] = value;
  }

  function removeAssignedSlotImage(slotId, sideName) {
    delete state.imagesBySlot[slotKey(slotId, sideName)];
  }

  function templateSummary() {
    return state.templates.find((template) => template.id === state.template.id);
  }

  function currentTheme() {
    return (state.template.themeOptions || []).find((theme) => theme.id === state.themeId) || null;
  }

  function ensureInlineEditor() {
    if (state.inlineEditor) {
      return state.inlineEditor;
    }

    const textarea = document.createElement('textarea');
    textarea.className = 'canvas-inline-editor hidden';
    textarea.setAttribute('spellcheck', 'false');
    el.canvasBoard.appendChild(textarea);
    state.inlineEditor = textarea;

    textarea.addEventListener('input', () => {
      const object = state.activeObject;
      if (!(object && object.data && object.data.editor && object.data.editor.fieldId)) {
        return;
      }
      object.set('text', textarea.value);
      state.fields[object.data.editor.fieldId] = textarea.value;
      state.canvas.requestRenderAll();
      updateSidePreview();
    });

    textarea.addEventListener('blur', () => {
      closeInlineEditor(true);
    });

    textarea.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        event.preventDefault();
        closeInlineEditor(false);
      }
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        closeInlineEditor(true);
      }
    });

    return textarea;
  }

  function ensureTextHotspotLayer() {
    if (el.textHotspots) {
      return el.textHotspots;
    }

    const layer = document.createElement('div');
    layer.className = 'canvas-text-hotspots';
    el.canvasBoard.appendChild(layer);
    el.textHotspots = layer;
    return layer;
  }

  function closeInlineEditor(commitChanges) {
    const textarea = ensureInlineEditor();
    if (!textarea || textarea.classList.contains('hidden')) {
      return;
    }

    const object = state.activeObject;
    if (commitChanges && object && object.data && object.data.editor && object.data.editor.fieldId) {
      object.set('text', textarea.value);
      state.fields[object.data.editor.fieldId] = textarea.value;
      state.canvas.requestRenderAll();
      updateSidePreview();
      renderLeftPanel();
      pushHistory();
    }

    textarea.classList.add('hidden');
  }

  function openInlineEditor(object) {
    const textarea = ensureInlineEditor();
    const zoom = state.zoom || 1;
    const width = Math.max(140, (object.width || 120) * (object.scaleX || 1) * zoom);
    const height = Math.max(42, (object.height || 28) * (object.scaleY || 1) * zoom + 14);

    textarea.value = object.text || '';
    textarea.style.left = `${(object.left || 0) * zoom}px`;
    textarea.style.top = `${(object.top || 0) * zoom}px`;
    textarea.style.width = `${width}px`;
    textarea.style.height = `${height}px`;
    textarea.style.fontSize = `${Math.max(14, Number(object.fontSize || 24) * zoom)}px`;
    textarea.style.fontFamily = object.fontFamily || 'Arial';
    textarea.style.fontWeight = object.fontWeight || 'normal';
    textarea.style.color = object.fill || '#111111';
    textarea.style.textAlign = object.textAlign || 'left';
    textarea.classList.remove('hidden');
    textarea.focus();
    textarea.select();
  }

  function renderCanvasTextHotspots() {
    const layer = ensureTextHotspotLayer();
    const zoom = state.zoom || 1;
    layer.innerHTML = '';

    state.canvas
      .getObjects()
      .filter((object) => object && object.data && object.data.editor && object.data.editor.fieldId)
      .forEach((object) => {
        const bounds = object.getBoundingRect(true, true);
        const hotspot = document.createElement('button');
        hotspot.type = 'button';
        hotspot.className = 'canvas-text-hotspot';
        hotspot.style.left = `${bounds.left * zoom}px`;
        hotspot.style.top = `${bounds.top * zoom}px`;
        hotspot.style.width = `${Math.max(36, bounds.width * zoom)}px`;
        hotspot.style.height = `${Math.max(24, bounds.height * zoom)}px`;
        hotspot.title = object.data.editor.label || 'Edit text';
        hotspot.addEventListener('click', (event) => {
          event.preventDefault();
          event.stopPropagation();
          focusTextObjectForCanvasEditing(object);
        });
        layer.appendChild(hotspot);
      });
  }

  function focusTextObjectForCanvasEditing(object, options = {}) {
    if (!(object && object.data && object.data.editor && object.data.editor.fieldId)) {
      return;
    }

    const shouldRefreshPanel = options.refreshPanel !== false;
    state.activeObject = object;
    state.canvas.setActiveObject(object);
    state.panel = 'text';
    renderToolRail();
    openInlineEditor(object);
    state.canvas.requestRenderAll();

    if (shouldRefreshPanel) {
      setTimeout(() => {
        renderLeftPanel();
      }, 40);
    }
  }

  function findTopTextObjectAtPoint(clientX, clientY) {
    if (!state.canvas) {
      return null;
    }

    const boardRect = el.canvasBoard.getBoundingClientRect();
    const zoom = state.zoom || 1;
    const point = {
      x: (clientX - boardRect.left) / zoom,
      y: (clientY - boardRect.top) / zoom
    };

    const objects = state.canvas.getObjects().slice().reverse();
    return (
      objects.find((object) => {
        if (!(object && object.data && object.data.editor && object.data.editor.fieldId)) {
          return false;
        }
        const bounds = object.getBoundingRect(true, true);
        return (
          point.x >= bounds.left &&
          point.x <= bounds.left + bounds.width &&
          point.y >= bounds.top &&
          point.y <= bounds.top + bounds.height
        );
      }) || null
    );
  }

  function currentSlots(sideName) {
    const page =
      (state.template && (state.template.pages || []).find((entry) => entry.name === (sideName || state.side))) || null;
    return ((page && page.metadata && page.metadata.imageSlots) || []).slice();
  }

  function activeSlot(sideName) {
    const slots = currentSlots(sideName);
    if (!slots.length) {
      return null;
    }
    return slots.find((slot) => slot.id === state.selectedSlotId) || slots[0];
  }

  function setSelectedSlot(slotId) {
    state.selectedSlotId = slotId || null;
  }

  function cloneHistoryState() {
    return {
      templateId: state.template ? state.template.id : null,
      themeId: state.themeId,
      side: state.side,
      panel: state.panel,
      selectedSlotId: state.selectedSlotId,
      fields: clone(state.fields),
      imagesBySlot: clone(state.imagesBySlot),
      extraObjectsBySide: clone(state.extraObjectsBySide),
      recentUploads: clone(state.recentUploads),
      textStyles: clone(state.textStyles),
      zoom: state.zoom
    };
  }

  async function restoreHistoryState(snapshot) {
    if (!snapshot || !snapshot.templateId) {
      return;
    }

    state.isRestoringHistory = true;
    try {
      const url = snapshot.themeId
        ? `/api/templates/${snapshot.templateId}?themeId=${encodeURIComponent(snapshot.themeId)}`
        : `/api/templates/${snapshot.templateId}`;
      const data = await api(url);
      state.template = data.template;
      state.themeId = snapshot.themeId;
      hydrateFieldState(state.template);
      state.fields = clone(snapshot.fields);
      state.imagesBySlot = clone(snapshot.imagesBySlot);
      state.extraObjectsBySide = clone(snapshot.extraObjectsBySide);
      state.recentUploads = clone(snapshot.recentUploads);
      state.textStyles = clone(snapshot.textStyles);
      state.zoom = snapshot.zoom;
      state.side = snapshot.side;
      state.panel = snapshot.panel;
      state.selectedSlotId = snapshot.selectedSlotId;
      state.previews = {};
      await drawSide();
      renderToolRail();
      renderLeftPanel();
      renderPageSwitcher();
      updateHistoryButtons();
    } finally {
      state.isRestoringHistory = false;
    }
  }

  function pushHistory() {
    if (!state.template || state.isRestoringHistory) {
      return;
    }
    const snapshot = cloneHistoryState();
    const current = state.history[state.historyIndex];
    if (current && JSON.stringify(current) === JSON.stringify(snapshot)) {
      updateHistoryButtons();
      return;
    }
    state.history = state.history.slice(0, state.historyIndex + 1);
    state.history.push(snapshot);
    if (state.history.length > 60) {
      state.history.shift();
    }
    state.historyIndex = state.history.length - 1;
    updateHistoryButtons();
  }

  async function undoHistory() {
    if (state.historyIndex <= 0) {
      return;
    }
    state.historyIndex -= 1;
    await restoreHistoryState(state.history[state.historyIndex]);
  }

  async function redoHistory() {
    if (state.historyIndex >= state.history.length - 1) {
      return;
    }
    state.historyIndex += 1;
    await restoreHistoryState(state.history[state.historyIndex]);
  }

  function updateHistoryButtons() {
    if (el.undoBtn) {
      el.undoBtn.disabled = state.historyIndex <= 0;
    }
    if (el.redoBtn) {
      el.redoBtn.disabled = state.historyIndex >= state.history.length - 1 || state.historyIndex === -1;
    }
  }

  function rememberRecentUpload(src) {
    state.recentUploads = [src, ...state.recentUploads.filter((item) => item !== src)].slice(0, 12);
  }

  function initCanvas() {
    state.canvas = new fabric.Canvas('design-canvas', {
      preserveObjectStacking: true,
      selection: true
    });
    state.canvas.hoverCursor = 'move';
    state.canvas.defaultCursor = 'default';

    state.canvas.on('selection:created', handleSelection);
    state.canvas.on('selection:updated', handleSelection);
    state.canvas.on('selection:cleared', () => {
      state.activeObject = null;
      closeInlineEditor(true);
      renderSelectionToolbar();
      if (state.panel === 'arrange') {
        renderLeftPanel();
      }
    });
    state.canvas.on('object:modified', async (event) => {
      closeInlineEditor(true);
      await syncObjectChange(event.target, true);
    });
    state.canvas.on('object:added', () => {
      if (!state.isDrawing) {
        updateSidePreview();
      }
    });
    state.canvas.on('mouse:down', (event) => {
      if (!(event.target && event.target.data)) {
        return;
      }
      state.activeObject = event.target;
      if (event.target.data.slotId) {
        state.selectedSlotId = event.target.data.slotId;
      }
      if (event.target.data.editor && event.target.data.editor.fieldId) {
        focusTextObjectForCanvasEditing(event.target);
      }
    });
    state.canvas.on('mouse:dblclick', (event) => {
      if (!(event.target && event.target.data)) {
        return;
      }
      state.activeObject = event.target;
      if (event.target.data.slotId) {
        state.selectedSlotId = event.target.data.slotId;
      }
      if (event.target.data.kind === 'image') {
        state.panel = 'uploads';
        renderToolRail();
        renderSelectionToolbar();
        renderLeftPanel();
        return;
      }
      if (event.target.data.editor && event.target.data.editor.fieldId) {
        focusTextObjectForCanvasEditing(event.target);
      }
    });
  }

  function handleSelection(event) {
    state.activeObject = event.selected && event.selected[0];
    if (state.activeObject && state.activeObject.data && state.activeObject.data.slotId) {
      state.selectedSlotId = state.activeObject.data.slotId;
    }
    renderSelectionToolbar();
    if (state.panel === 'arrange') {
      renderLeftPanel();
      return;
    }
    if (
      state.activeObject &&
      state.activeObject.data &&
      state.activeObject.data.editor &&
      state.activeObject.data.editor.fieldId
    ) {
      return;
    }
  }

  async function syncObjectChange(object, shouldSnapshot) {
    if (!object || !object.data) {
      return;
    }
    if (object.data.slotId) {
      const slot = object.data.slot || activeSlot();
      setAssignedSlotImage(
        object.data.slotId,
        {
          src: object.data.source,
          shape: object.data.shape || 'rect',
          left: object.left,
          top: object.top,
          scaleX: object.scaleX,
          scaleY: object.scaleY,
          angle: object.angle || 0,
          opacity: object.opacity == null ? 1 : object.opacity,
          slotWidth: slot ? slot.width : null,
          slotHeight: slot ? slot.height : null
        },
        state.side
      );
    } else if (object.data.kind === 'graphic' || object.data.kind === 'image') {
      persistExtraObjects();
    }
    state.canvas.renderAll();
    updateSidePreview();
    renderPageSwitcher();
    renderSelectionToolbar();
    if (state.panel === 'arrange' || state.panel === 'uploads') {
      renderLeftPanel();
    }
    if (shouldSnapshot) {
      pushHistory();
    }
  }

  function createFabricObject(layer) {
    const props = { ...(layer.properties || {}) };
    let object;

    if (layer.type === 'rect') {
      object = new fabric.Rect(props);
    } else if (layer.type === 'line') {
      object = new fabric.Line(props.points || [0, 0, 0, 0], props);
    } else if (layer.type === 'polygon') {
      object = new fabric.Polygon(props.points || [], props);
    } else if (layer.type === 'image') {
      return null;
    } else {
      object = new fabric.Textbox(props.text || '', props);
      object.set({
        selectable: true,
        evented: true,
        editable: true,
        lockScalingFlip: true,
        hoverCursor: 'text'
      });
      if (layer.editor && layer.editor.kind === 'text') {
        object.on('changed', () => {
          state.fields[layer.editor.fieldId] = object.text;
          renderLeftPanel();
          updateSidePreview();
          pushHistory();
        });
      }
    }

    object.data = {
      id: layer.id,
      editor: layer.editor || {}
    };

    return object;
  }

  async function drawSide() {
    const page = sideTemplate();
    if (!page) {
      return;
    }

    state.isDrawing = true;
    persistExtraObjects();

    state.canvas.clear();
    state.canvas.setDimensions({
      width: state.template.canvas.width,
      height: state.template.canvas.height
    });
    state.canvas.backgroundColor = 'transparent';

    const layers = [...(page.layers || [])]
      .filter((layer) => {
        if (!(layer.editor && layer.editor.kind === 'image-placeholder')) {
          return true;
        }
        return !getAssignedSlotImage(layer.editor.slotId, page.name);
      })
      .sort((a, b) => (a.zIndex || 0) - (b.zIndex || 0));
    for (const layer of layers) {
      if (layer.type === 'image') {
        continue;
      }

      const object = createFabricObject(layer);
      if (!object) {
        continue;
      }
      state.canvas.add(object);
    }

    const slots = ((page.metadata && page.metadata.imageSlots) || []).slice();
    if (slots.length && !slots.find((slot) => slot.id === state.selectedSlotId)) {
      state.selectedSlotId = slots[0].id;
    }
    for (const slot of slots) {
      const assigned = getAssignedSlotImage(slot.id, page.name);
      if (assigned) {
        await addImageToCanvas(assigned, slot, true, assigned.shape || 'rect');
      }
    }

    const extra = state.extraObjectsBySide[state.side] || [];
    for (const item of extra) {
      if (item.kind === 'image') {
        await addImageToCanvas(item, { id: item.id || `free-${Date.now()}`, left: item.left, top: item.top, width: item.width || 240, height: item.height || 240 }, false, item.shape || 'rect');
      } else {
        await addGraphicToCanvas(item.src, item.left, item.top, item.scaleX, item.scaleY, false, item);
      }
    }

    applyFieldValuesToCanvas();
    applyZoom();
    state.canvas.renderAll();
    renderCanvasTextHotspots();
    updateSidePreview();
    renderSelectionToolbar();
    state.isDrawing = false;
  }

  function applyFieldValuesToCanvas() {
    state.canvas.getObjects().forEach((object) => {
      const fieldId = object.data && object.data.editor && object.data.editor.fieldId;
      if (!fieldId) {
        return;
      }
      object.set('text', state.fields[fieldId] || '');
      const style = state.textStyles[fieldId];
      if (style) {
        object.set({
          fontFamily: style.fontFamily,
          fontSize: Number(style.fontSize),
          fill: style.fill,
          fontWeight: style.fontWeight
        });
      }
    });
  }

  function applyZoom() {
    const zoom = Math.max(0.7, Math.min(1.8, state.zoom));
    state.canvas.setZoom(zoom);
    state.canvas.setDimensions({
      width: state.template.canvas.width * zoom,
      height: state.template.canvas.height * zoom
    });
    el.zoomValue.textContent = `${Math.round(zoom * 100)}%`;
    if (state.canvas) {
      setTimeout(() => {
        renderCanvasTextHotspots();
      }, 0);
    }
  }

  function hydrateFieldState(template) {
    const next = {};
    const styles = {};
    (template.pages || []).forEach((page) => {
      (page.layers || []).forEach((layer) => {
        if (layer.editor && layer.editor.kind === 'text' && next[layer.editor.fieldId] == null) {
          next[layer.editor.fieldId] = layer.properties.text || '';
          styles[layer.editor.fieldId] = {
            fontFamily: layer.properties.fontFamily || 'Arial',
            fontSize: layer.properties.fontSize || 28,
            fill: layer.properties.fill || '#111111',
            fontWeight: layer.properties.fontWeight || 'normal'
          };
        }
      });
    });
    state.fields = next;
    state.textStyles = styles;
  }

  function templateCardHtml(template) {
    const colors = ((template.themeOptions || [])[0] || {}).colors || [];
    return `
      <article class="template-card" data-template-id="${template.id}">
        <div class="template-favourite">♡</div>
        <div class="template-preview">
          <img src="${template.previewUrl}" alt="${escapeHtml(template.title)}" />
        </div>
        <div class="template-swatches">
          ${colors.map((color) => `<span class="swatch-dot" style="background:${color}"></span>`).join('')}
        </div>
        <strong>${escapeHtml(template.title)}</strong>
        <p>${escapeHtml(template.subtitle)}</p>
        <div class="template-price">${escapeHtml(template.priceLabel)}</div>
      </article>
    `;
  }

  function renderCatalog() {
    const filtered = state.templates.filter((template) => {
      const haystack = `${template.title} ${template.subtitle}`.toLowerCase();
      return haystack.includes(state.search.toLowerCase());
    });

    el.resultsCount.textContent = `${filtered.length} results`;
    el.templateGrid.innerHTML = filtered.map(templateCardHtml).join('');

    el.templateGrid.querySelectorAll('[data-template-id]').forEach((card) => {
      card.addEventListener('click', () => openTemplate(card.dataset.templateId));
    });
  }

  function renderLeftPanel() {
    if (!state.template) {
      return;
    }

    const page = sideTemplate();
    const pageFields = (page.layers || []).filter((layer) => layer.editor && layer.editor.kind === 'text');
    const theme = currentTheme();
    const slots = ((page.metadata && page.metadata.imageSlots) || []).slice();
    const slot = activeSlot(page.name);
    const templatesList = state.templates
      .map(
        (template) => `
          <button class="template-list-item" data-switch-template="${template.id}">
            <img src="${template.previewUrl}" alt="${escapeHtml(template.title)}" />
            <div>
              <strong>${escapeHtml(template.title)}</strong>
              <div class="field-note">${escapeHtml(template.subtitle)}</div>
            </div>
          </button>
        `
      )
      .join('');

    const themeSwatches = (state.template.themeOptions || [])
      .map(
        (item) => `
          <button class="swatch-option ${item.id === state.themeId ? 'active' : ''}" data-theme-id="${item.id}">
            ${item.colors.map((color) => `<span class="swatch-dot" style="background:${color}"></span>`).join('')}
          </button>
        `
      )
      .join('');

    const fontOptions = ['Arial', 'Georgia', 'Times New Roman', 'Trebuchet MS', 'Verdana', 'Courier New']
      .map((font) => `<option value="${font}">${font}</option>`)
      .join('');

    const recentUploads = state.recentUploads.length
      ? state.recentUploads
          .map(
            (src, index) => `
              <button class="graphic-card recent-upload-card" data-recent-upload="${index}">
                <img src="${src}" alt="Recent upload ${index + 1}" />
              </button>
            `
          )
          .join('')
      : '<div class="field-note">No recent uploads yet.</div>';

    const slotList = slots.length
      ? slots
          .map((item) => {
            const assigned = getAssignedSlotImage(item.id, page.name);
            return `
              <button class="slot-target-card ${item.id === state.selectedSlotId ? 'active' : ''}" data-slot-id="${item.id}">
                <strong>${escapeHtml(item.label)}</strong>
                <div class="field-note">Position: ${item.left}, ${item.top} | Shape: ${escapeHtml(item.frame || 'rect')}</div>
                <div class="field-note">${assigned ? 'Image assigned to this side.' : 'Drop or upload to fill this area.'}</div>
              </button>
            `;
          })
          .join('')
      : '<div class="notice-box">This page has no fixed image target. Uploads will land as free movable layers on this side.</div>';

    const symbolGrid = symbolLibrary
      .map((src, index) => `<button class="graphic-card" data-symbol-index="${index}"><img src="${src}" alt="symbol ${index + 1}" /></button>`)
      .join('');

    const panelById = {
      product: `
        <div class="panel-header">
          <h2>Product options</h2>
          <button class="panel-outline-btn" id="return-to-catalog">Back</button>
        </div>
        <p class="panel-subtext">${escapeHtml(state.template.shortDescription)}</p>
        <div class="success-box">${escapeHtml(state.notice || 'Use the left tools and the right front/back thumbnails to customize each side.')}</div>
        <div class="notice-box">
          <strong>Template color</strong>
          <div class="swatch-options">${themeSwatches}</div>
        </div>
        <div class="notice-box">
          <strong>Current theme</strong>
          <div class="field-note">${theme ? escapeHtml(theme.label) : 'Default'}</div>
        </div>
      `,
      text: `
        <div class="panel-header">
          <h2>Text</h2>
          <span>${escapeHtml(capitalize(state.side))}</span>
        </div>
        <p class="panel-subtext">Edit your text below, or click directly on the text on your design.</p>
        <div class="field-list">
          ${pageFields
            .map(
              (layer) => `
                <div class="text-field-row">
                  <label for="field-${layer.editor.fieldId}">${escapeHtml(layer.editor.label)}</label>
                  <input class="field-input panel-text-input" id="field-${layer.editor.fieldId}" data-field-id="${layer.editor.fieldId}" value="${escapeHtml(state.fields[layer.editor.fieldId] || '')}" />
                  <div class="field-list">
                    <select class="field-select panel-font-family" data-field-id="${layer.editor.fieldId}">
                      ${fontOptions}
                    </select>
                    <input class="field-input panel-font-size" type="number" min="10" max="120" data-field-id="${layer.editor.fieldId}" value="${escapeHtml(state.textStyles[layer.editor.fieldId].fontSize)}" />
                    <input class="color-input panel-font-color" type="color" data-field-id="${layer.editor.fieldId}" value="${escapeHtml(normalizeHex(state.textStyles[layer.editor.fieldId].fill))}" />
                    <select class="field-select panel-font-weight" data-field-id="${layer.editor.fieldId}">
                      <option value="normal">Regular</option>
                      <option value="bold">Bold</option>
                    </select>
                  </div>
                </div>
              `
            )
            .join('')}
        </div>
      `,
      uploads: `
        <div class="panel-header">
          <h2>Add Images</h2>
          <span>${slot ? escapeHtml(slot.label) : 'Free placement'}</span>
        </div>
        <p class="panel-subtext">Upload from your device or drag and drop directly on the stage. Double-click an image to adjust fit, opacity, and shape. Drag into the highlighted card area to place it faster.</p>
        <input class="field-input" id="upload-input" type="file" accept="image/*" />
        <div class="notice-box">Drop image over a target area to fill that slot. If no slot exists, the image becomes a free movable layer.</div>
        <div class="slot-target-list">${slotList}</div>
        <div class="notice-box">${slot ? `Selected target: ${escapeHtml(slot.label)}` : 'No fixed slot is selected on this page.'}</div>
        <h3>Recently uploaded</h3>
        <div class="graphics-grid">${recentUploads}</div>
      `,
      graphics: `
        <div class="panel-header">
          <h2>Graphics</h2>
          <span>Symbols and shapes</span>
        </div>
        <h3>Symbols</h3>
        <div class="graphics-grid">${symbolGrid}</div>
        <h3>Decorative graphics</h3>
        <div class="graphics-grid">
          ${graphicsLibrary
            .map((src, index) => `<button class="graphic-card" data-graphic-index="${index}"><img src="${src}" alt="graphic ${index + 1}" /></button>`)
            .join('')}
        </div>
      `,
      background: `
        <div class="panel-header">
          <h2>Background</h2>
          <span>Page colors</span>
        </div>
        <div class="color-picker-row">
          <input class="field-input" id="bg-color-value" value="${findBackgroundColor()}" />
          <input class="color-input" id="bg-color-picker" type="color" value="${findBackgroundColor()}" />
        </div>
        <div class="swatch-options">
          <button class="swatch-option background-swatch" data-bg="#ffffff"><span class="swatch-dot" style="background:#ffffff"></span></button>
          <button class="swatch-option background-swatch" data-bg="#f4f7fb"><span class="swatch-dot" style="background:#f4f7fb"></span></button>
          <button class="swatch-option background-swatch" data-bg="#fff5ea"><span class="swatch-dot" style="background:#fff5ea"></span></button>
          <button class="swatch-option background-swatch" data-bg="#121212"><span class="swatch-dot" style="background:#121212"></span></button>
        </div>
        <p class="panel-subtext">Change the current page background while keeping the Fabric editor active.</p>
      `,
      arrange: `
        <div class="panel-header">
          <h2>Arrange</h2>
          <span>${escapeHtml(capitalize(state.side))}</span>
        </div>
        <p class="panel-subtext">Select any item on the canvas, then move it forward, backward, or remove it. This keeps the layout organized instead of stacking items randomly.</p>
        <div class="arrange-actions">
          <button class="panel-outline-btn" id="bring-front-btn">Bring front</button>
          <button class="panel-outline-btn" id="send-back-btn">Send back</button>
          <button class="panel-outline-btn" id="delete-selected-btn">Delete</button>
        </div>
        <div class="arrange-list">
          ${listCanvasObjects().map((item) => `
            <button class="arrange-item ${item.active ? 'active' : ''}" data-select-object="${item.id}">
              <span>${escapeHtml(item.label)}</span>
              <small>${escapeHtml(item.kind)}</small>
            </button>
          `).join('')}
        </div>
      `,
      templates: `
        <div class="panel-header">
          <h2>Change template</h2>
          <span>${state.templates.length} designs</span>
        </div>
        <div class="card-list">${templatesList}</div>
      `,
      'template-color': `
        <div class="panel-header">
          <h2>Template color</h2>
          <span>${theme ? escapeHtml(theme.label) : 'Default'}</span>
        </div>
        <div class="swatch-options">${themeSwatches}</div>
      `,
      admin: `
        <div class="panel-header">
          <h2>Admin add template</h2>
          <span>Create from preset</span>
        </div>
        <form class="admin-form" id="admin-template-form">
          <input class="field-input" name="title" placeholder="Template title" required />
          <input class="field-input" name="subtitle" placeholder="Short subtitle" required />
          <select class="field-select" name="preset">
            ${state.presets.map((preset) => `<option value="${preset.id}">${escapeHtml(preset.title)}</option>`).join('')}
          </select>
          <input class="field-input" name="priceLabel" placeholder="100 for INR 200.00" />
          <button class="primary-action-btn" type="submit">Save template</button>
        </form>
      `
    };

    el.leftPanel.innerHTML = panelById[state.panel] || panelById.product;
    bindLeftPanelEvents();
  }

  function bindLeftPanelEvents() {
    const returnBtn = document.getElementById('return-to-catalog');
    if (returnBtn) {
      returnBtn.onclick = showCatalog;
    }

    el.leftPanel.querySelectorAll('.panel-text-input').forEach((input) => {
      input.addEventListener('input', () => {
        state.fields[input.dataset.fieldId] = input.value;
        applyFieldValuesToCanvas();
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('.panel-font-family').forEach((select) => {
      select.value = state.textStyles[select.dataset.fieldId].fontFamily;
      select.addEventListener('change', () => {
        state.textStyles[select.dataset.fieldId].fontFamily = select.value;
        applyFieldValuesToCanvas();
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('.panel-font-size').forEach((input) => {
      input.addEventListener('input', () => {
        state.textStyles[input.dataset.fieldId].fontSize = Number(input.value || 28);
        applyFieldValuesToCanvas();
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('.panel-font-color').forEach((input) => {
      input.addEventListener('input', () => {
        state.textStyles[input.dataset.fieldId].fill = input.value;
        applyFieldValuesToCanvas();
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('.panel-font-weight').forEach((select) => {
      select.value = state.textStyles[select.dataset.fieldId].fontWeight;
      select.addEventListener('change', () => {
        state.textStyles[select.dataset.fieldId].fontWeight = select.value;
        applyFieldValuesToCanvas();
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('[data-slot-id]').forEach((button) => {
      button.addEventListener('click', () => {
        setSelectedSlot(button.dataset.slotId);
        renderLeftPanel();
      });
    });

    el.leftPanel.querySelectorAll('[data-theme-id]').forEach((button) => {
      button.addEventListener('click', () => switchTheme(button.dataset.themeId));
    });

    const uploadInput = document.getElementById('upload-input');
    if (uploadInput) {
      uploadInput.addEventListener('change', async (event) => {
        const file = event.target.files && event.target.files[0];
        if (!file) {
          return;
        }
        await assignImageToSide(file);
      });
    }

    el.leftPanel.querySelectorAll('[data-graphic-index]').forEach((button) => {
      button.addEventListener('click', async () => {
        const src = graphicsLibrary[Number(button.dataset.graphicIndex)];
        await addGraphicToCanvas(src, 380, 150, 0.6, 0.6, true);
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('[data-symbol-index]').forEach((button) => {
      button.addEventListener('click', async () => {
        const src = symbolLibrary[Number(button.dataset.symbolIndex)];
        await addGraphicToCanvas(src, 560, 180, 0.28, 0.28, true);
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('[data-recent-upload]').forEach((button) => {
      button.addEventListener('click', async () => {
        const src = state.recentUploads[Number(button.dataset.recentUpload)];
        if (!src) {
          return;
        }
        const slotOnPage = activeSlot();
        if (slotOnPage) {
          setAssignedSlotImage(
            slotOnPage.id,
            {
              src,
              shape: slotOnPage.frame || 'rect'
            },
            state.side
          );
          await drawSide();
          renderPageSwitcher();
          pushHistory();
        } else {
          await addGraphicToCanvas(src, 300, 180, 0.45, 0.45, true);
          pushHistory();
        }
      });
    });

    const colorPicker = document.getElementById('bg-color-picker');
    const colorValue = document.getElementById('bg-color-value');
    if (colorPicker && colorValue) {
      const apply = (value) => {
        const bgObject = backgroundObject();
        if (!bgObject) {
          return;
        }
        bgObject.set('fill', value);
        colorPicker.value = normalizeHex(value);
        colorValue.value = normalizeHex(value);
        state.canvas.renderAll();
        updateSidePreview();
        pushHistory();
      };
      colorPicker.addEventListener('input', () => apply(colorPicker.value));
      colorValue.addEventListener('change', () => apply(colorValue.value));
    }

    el.leftPanel.querySelectorAll('.background-swatch').forEach((button) => {
      button.addEventListener('click', () => {
        const value = button.dataset.bg;
        const bgObject = backgroundObject();
        if (!bgObject) {
          return;
        }
        bgObject.set('fill', value);
        state.canvas.renderAll();
        updateSidePreview();
        if (colorPicker) {
          colorPicker.value = normalizeHex(value);
        }
        if (colorValue) {
          colorValue.value = normalizeHex(value);
        }
        pushHistory();
      });
    });

    el.leftPanel.querySelectorAll('[data-switch-template]').forEach((button) => {
      button.addEventListener('click', () => openTemplate(button.dataset.switchTemplate));
    });

    const adminForm = document.getElementById('admin-template-form');
    if (adminForm) {
      adminForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(adminForm);
        const body = Object.fromEntries(formData.entries());
        const response = await api('/api/admin/templates', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        });
        state.notice = `Saved "${response.template.title}" to the template library.`;
        await loadBootstrapData();
        renderCatalog();
        renderLeftPanel();
      });
    }

    const bringFrontBtn = document.getElementById('bring-front-btn');
    if (bringFrontBtn) {
      bringFrontBtn.addEventListener('click', () => {
        if (!state.activeObject) {
          return;
        }
        state.canvas.bringToFront(state.activeObject);
        state.canvas.renderAll();
        persistExtraObjects();
        updateSidePreview();
        renderLeftPanel();
        pushHistory();
      });
    }

    const sendBackBtn = document.getElementById('send-back-btn');
    if (sendBackBtn) {
      sendBackBtn.addEventListener('click', () => {
        if (!state.activeObject) {
          return;
        }
        state.canvas.sendBackwards(state.activeObject);
        state.canvas.renderAll();
        persistExtraObjects();
        updateSidePreview();
        renderLeftPanel();
        pushHistory();
      });
    }

    const deleteSelectedBtn = document.getElementById('delete-selected-btn');
    if (deleteSelectedBtn) {
      deleteSelectedBtn.addEventListener('click', async () => {
        if (!state.activeObject) {
          return;
        }
        const object = state.activeObject;
        if (object.data && object.data.slotId) {
          removeAssignedSlotImage(object.data.slotId, state.side);
          await drawSide();
        } else {
          state.canvas.remove(object);
          state.activeObject = null;
          state.canvas.renderAll();
          persistExtraObjects();
        }
        updateSidePreview();
        renderPageSwitcher();
        renderLeftPanel();
        pushHistory();
      });
    }

    el.leftPanel.querySelectorAll('[data-select-object]').forEach((button) => {
      button.addEventListener('click', () => {
        const object = state.canvas.getObjects().find((entry) => String(entry.data && entry.data.id) === button.dataset.selectObject);
        if (!object) {
          return;
        }
        state.canvas.setActiveObject(object);
        state.activeObject = object;
        state.canvas.renderAll();
        renderSelectionToolbar();
        renderLeftPanel();
      });
    });
  }

  function listCanvasObjects() {
    if (!state.canvas) {
      return [];
    }

    return state.canvas
      .getObjects()
      .filter((object) => object.data && object.data.id && !(object.type === 'rect' && object.left === 0 && object.top === 0))
      .map((object, index) => ({
        id: String(object.data.id),
        label:
          (object.data.editor && object.data.editor.label) ||
          (object.data.slotId ? `Image frame ${index + 1}` : `Layer ${index + 1}`),
        kind: object.data.kind || object.type,
        active: state.activeObject && object === state.activeObject
      }))
      .reverse();
  }

  function renderPageSwitcher() {
    const summary = templateSummary();
    el.pageSwitcher.innerHTML = (state.template.pages || [])
      .map((page) => {
        const src =
          state.previews[page.name] ||
          `${summary.previewUrl}?page=${page.name}${state.themeId ? `&themeId=${encodeURIComponent(state.themeId)}` : ''}`;
        return `
          <button class="page-thumb ${page.name === state.side ? 'active' : ''}" data-side="${page.name}">
            <div class="page-thumb-preview"><img src="${src}" alt="${escapeHtml(page.name)}" /></div>
            <div class="page-thumb-label">${escapeHtml(capitalize(page.name))}</div>
          </button>
        `;
      })
      .join('');

    el.pageSwitcher.querySelectorAll('[data-side]').forEach((button) => {
      button.addEventListener('click', async () => {
        state.side = button.dataset.side;
        await drawSide();
        renderPageSwitcher();
        renderLeftPanel();
      });
    });
  }

  function renderSelectionToolbar() {
    const object = state.activeObject;
    if (!object || !object.data || !object.data.kind) {
      el.selectedToolbar.classList.add('hidden');
      el.selectedToolbar.innerHTML = '';
      return;
    }

    if (object.data.kind !== 'image' && object.data.kind !== 'graphic') {
      el.selectedToolbar.classList.add('hidden');
      el.selectedToolbar.innerHTML = '';
      return;
    }

    el.selectedToolbar.classList.remove('hidden');
    const opacity = Math.round((object.opacity == null ? 1 : object.opacity) * 100);
    const isLocked = Boolean(object.lockMovementX && object.lockMovementY);
    el.selectedToolbar.innerHTML = `
      <button id="toolbar-fit">Fit</button>
      <button id="toolbar-circle">Circle</button>
      <button id="toolbar-rounded">Rounded</button>
      <button id="toolbar-hexagon">Hexagon</button>
      <button id="toolbar-square">Square</button>
      <button id="toolbar-lock">${isLocked ? 'Unlock' : 'Lock'}</button>
      <label class="toolbar-inline">
        <span>Opacity</span>
        <input id="toolbar-opacity" type="range" min="10" max="100" value="${opacity}" />
      </label>
      <button id="toolbar-remove">Remove</button>
    `;

    document.getElementById('toolbar-fit').onclick = () => {
      const slot = object.data.slot || { width: 180, height: 180, left: object.left, top: object.top };
      const fitScale = Math.min(slot.width / object.width, slot.height / object.height);
      object.set({
        scaleX: fitScale,
        scaleY: fitScale,
        left: slot.left,
        top: slot.top
      });
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-circle').onclick = () => {
      applyShapeClip(object, 'circle', object.data.slot || { width: object.getScaledWidth(), height: object.getScaledHeight() });
      object.data.shape = 'circle';
      if (object.data.slotId && getAssignedSlotImage(object.data.slotId, state.side)) {
        getAssignedSlotImage(object.data.slotId, state.side).shape = 'circle';
      }
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-rounded').onclick = () => {
      applyShapeClip(object, 'rounded', object.data.slot || { width: object.getScaledWidth(), height: object.getScaledHeight() });
      object.data.shape = 'rounded';
      if (object.data.slotId && getAssignedSlotImage(object.data.slotId, state.side)) {
        getAssignedSlotImage(object.data.slotId, state.side).shape = 'rounded';
      }
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-hexagon').onclick = () => {
      applyShapeClip(object, 'hexagon', object.data.slot || { width: object.getScaledWidth(), height: object.getScaledHeight() });
      object.data.shape = 'hexagon';
      if (object.data.slotId && getAssignedSlotImage(object.data.slotId, state.side)) {
        getAssignedSlotImage(object.data.slotId, state.side).shape = 'hexagon';
      }
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-square').onclick = () => {
      object.clipPath = null;
      object.data.shape = 'rect';
      if (object.data.slotId && getAssignedSlotImage(object.data.slotId, state.side)) {
        getAssignedSlotImage(object.data.slotId, state.side).shape = 'rect';
      }
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-lock').onclick = () => {
      const nextLocked = !(object.lockMovementX && object.lockMovementY);
      object.set({
        lockMovementX: nextLocked,
        lockMovementY: nextLocked,
        lockScalingX: nextLocked,
        lockScalingY: nextLocked,
        lockRotation: nextLocked
      });
      renderSelectionToolbar();
      syncObjectChange(object, true);
    };

    document.getElementById('toolbar-opacity').oninput = (event) => {
      object.set('opacity', Number(event.target.value) / 100);
      syncObjectChange(object, false);
    };

    document.getElementById('toolbar-remove').onclick = async () => {
      if (object.data.slotId) {
        removeAssignedSlotImage(object.data.slotId, state.side);
        await drawSide();
      } else {
        state.canvas.remove(object);
        persistExtraObjects();
        state.canvas.renderAll();
      }
      updateSidePreview();
      renderPageSwitcher();
      pushHistory();
    };
  }

  function backgroundObject() {
    return state.canvas
      .getObjects()
      .find((object) => object.type === 'rect' && object.left === 0 && object.top === 0);
  }

  function findBackgroundColor() {
    const bg = backgroundObject();
    return normalizeHex(bg ? bg.fill : '#ffffff');
  }

  async function switchTheme(themeId) {
    const previousFields = clone(state.fields);
    const previousImages = clone(state.imagesBySlot);
    const previousExtra = clone(state.extraObjectsBySide);

    const data = await api(`/api/templates/${state.template.id}?themeId=${encodeURIComponent(themeId)}`);
    state.template = data.template;
    state.themeId = themeId;
    hydrateFieldState(state.template);
    state.fields = { ...state.fields, ...previousFields };
    state.imagesBySlot = previousImages;
    state.extraObjectsBySide = previousExtra;
    await drawSide();
    renderCatalog();
    renderLeftPanel();
    renderPageSwitcher();
    pushHistory();
  }

  function normalizeHex(value) {
    const next = String(value || '').trim();
    return /^#[0-9a-fA-F]{6}$/.test(next) ? next : '#ffffff';
  }

  function capitalize(value) {
    return value.charAt(0).toUpperCase() + value.slice(1);
  }

  function dataUrlFromFile(file) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(String(reader.result));
      reader.onerror = reject;
      reader.readAsDataURL(file);
    });
  }

  function dataUrlFromDroppedFile(file) {
    return dataUrlFromFile(file);
  }

  function cropDataUrlToFrame(src, width, height) {
    return new Promise((resolve, reject) => {
      const image = new Image();
      image.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        const scale = Math.max(width / image.width, height / image.height);
        const drawWidth = image.width * scale;
        const drawHeight = image.height * scale;
        ctx.drawImage(image, (width - drawWidth) / 2, (height - drawHeight) / 2, drawWidth, drawHeight);
        resolve(canvas.toDataURL('image/png'));
      };
      image.onerror = reject;
      image.src = src;
    });
  }

  async function assignImageToSide(file) {
    const slot = activeSlot();
    const raw = await dataUrlFromFile(file);
    rememberRecentUpload(raw);
    if (!slot) {
      await addImageToCanvas(
        {
          src: raw,
          left: 300,
          top: 170,
          scaleX: 0.45,
          scaleY: 0.45,
          opacity: 1
        },
        { id: `free-image-${Date.now()}`, left: 300, top: 170, width: 240, height: 240 },
        false,
        'rect'
      );
      persistExtraObjects();
      state.notice = 'Image added as a free layer because this side has no fixed placeholder.';
      renderLeftPanel();
      renderPageSwitcher();
      pushHistory();
      return;
    }

    setAssignedSlotImage(
      slot.id,
      {
        src: raw,
        shape: slot.frame || 'rect'
      },
      state.side
    );
    state.notice = 'Image added to the placeholder area.';
    await drawSide();
    renderLeftPanel();
    renderPageSwitcher();
    pushHistory();
  }

  function addImageToCanvas(imageState, slot, lockToSlot, shape) {
    return new Promise((resolve) => {
      const sourceState = typeof imageState === 'string' ? { src: imageState } : imageState;
      fabric.Image.fromURL(
        sourceState.src,
        (image) => {
          if (!image) {
            resolve();
            return;
          }

          const coverScale = Math.max(slot.width / image.width, slot.height / image.height);
          image.set({
            left: sourceState.left != null ? sourceState.left : slot.left,
            top: sourceState.top != null ? sourceState.top : slot.top,
            scaleX: sourceState.scaleX || coverScale,
            scaleY: sourceState.scaleY || coverScale,
            angle: sourceState.angle || 0,
            opacity: sourceState.opacity == null ? 1 : sourceState.opacity,
            hasControls: true,
            lockRotation: false,
            cornerStyle: 'circle',
            transparentCorners: false
          });

          image.data = {
            id: lockToSlot ? slot.id : slot.id || `free-image-${Date.now()}`,
            kind: 'image',
            slotId: lockToSlot ? slot.id : null,
            source: sourceState.src,
            shape: shape || 'rect',
            slot
          };

          applyShapeClip(image, shape || 'rect', slot);

          state.canvas.add(image);
          state.canvas.bringToFront(image);
          resolve();
        },
        { crossOrigin: 'anonymous' }
      );
    });
  }

  function addGraphicToCanvas(src, left, top, scaleX, scaleY, persist, initialState) {
    return new Promise((resolve) => {
      fabric.Image.fromURL(
        src,
        (image) => {
          if (!image) {
            resolve();
            return;
          }

          image.set({
            left: initialState && initialState.left != null ? initialState.left : left,
            top: initialState && initialState.top != null ? initialState.top : top,
            scaleX: (initialState && initialState.scaleX) || scaleX || 0.55,
            scaleY: (initialState && initialState.scaleY) || scaleY || 0.55,
            angle: (initialState && initialState.angle) || 0,
            opacity: initialState && initialState.opacity != null ? initialState.opacity : 1,
            cornerStyle: 'circle',
            transparentCorners: false
          });
          image.data = {
            id: (initialState && initialState.id) || `graphic-${Date.now()}-${Math.round(Math.random() * 10000)}`,
            kind: (initialState && initialState.kind) || 'graphic',
            source: src,
            shape: (initialState && initialState.shape) || 'rect'
          };
          state.canvas.add(image);
          state.canvas.bringToFront(image);
          if (persist) {
            persistExtraObjects();
          }
          state.canvas.renderAll();
          updateSidePreview();
          renderPageSwitcher();
          resolve();
        },
        { crossOrigin: 'anonymous' }
      );
    });
  }

  function persistExtraObjects() {
    if (!state.template || !state.canvas) {
      return;
    }

    state.extraObjectsBySide[state.side] = state.canvas
      .getObjects()
      .filter((object) => object.data && (object.data.kind === 'graphic' || (object.data.kind === 'image' && !object.data.slotId)))
      .map((object) => ({
        id: object.data.id,
        src: object.data.source,
        left: object.left,
        top: object.top,
        scaleX: object.scaleX,
        scaleY: object.scaleY,
        angle: object.angle || 0,
        opacity: object.opacity == null ? 1 : object.opacity,
        width: object.width,
        height: object.height,
        shape: object.data.shape || 'rect',
        kind: object.data.kind
      }));
  }

  function updateSidePreview() {
    if (!state.template || !state.canvas) {
      return;
    }
    state.previews[state.side] = state.canvas.toDataURL({ format: 'png', multiplier: 0.2 });
  }

  function renderAssignedSlotToDataUrl(assigned, slot) {
    return new Promise((resolve, reject) => {
      const image = new Image();
      image.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = slot.width;
        canvas.height = slot.height;
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, slot.width, slot.height);
        ctx.save();
        if (assigned.shape === 'circle') {
          ctx.beginPath();
          ctx.arc(slot.width / 2, slot.height / 2, Math.min(slot.width, slot.height) / 2, 0, Math.PI * 2);
          ctx.clip();
        } else if (assigned.shape === 'rounded') {
          const radius = 26;
          ctx.beginPath();
          ctx.moveTo(radius, 0);
          ctx.lineTo(slot.width - radius, 0);
          ctx.quadraticCurveTo(slot.width, 0, slot.width, radius);
          ctx.lineTo(slot.width, slot.height - radius);
          ctx.quadraticCurveTo(slot.width, slot.height, slot.width - radius, slot.height);
          ctx.lineTo(radius, slot.height);
          ctx.quadraticCurveTo(0, slot.height, 0, slot.height - radius);
          ctx.lineTo(0, radius);
          ctx.quadraticCurveTo(0, 0, radius, 0);
          ctx.closePath();
          ctx.clip();
        } else if (assigned.shape === 'hexagon') {
          ctx.beginPath();
          ctx.moveTo(0, slot.height / 2);
          ctx.lineTo(slot.width * 0.28, 0);
          ctx.lineTo(slot.width * 0.72, 0);
          ctx.lineTo(slot.width, slot.height / 2);
          ctx.lineTo(slot.width * 0.72, slot.height);
          ctx.lineTo(slot.width * 0.28, slot.height);
          ctx.closePath();
          ctx.clip();
        }

        const coverScale = Math.max(slot.width / image.width, slot.height / image.height);
        const liveScaleX = assigned.scaleX || coverScale;
        const liveScaleY = assigned.scaleY || coverScale;
        const offsetX = assigned.left != null ? assigned.left - slot.left : 0;
        const offsetY = assigned.top != null ? assigned.top - slot.top : 0;
        const drawWidth = image.width * liveScaleX;
        const drawHeight = image.height * liveScaleY;
        ctx.globalAlpha = assigned.opacity == null ? 1 : assigned.opacity;
        ctx.drawImage(image, offsetX, offsetY, drawWidth, drawHeight);
        ctx.restore();
        resolve(canvas.toDataURL('image/png'));
      };
      image.onerror = reject;
      image.src = assigned.src;
    });
  }

  async function workingTemplateForExport() {
    persistExtraObjects();
    const template = clone(state.template);
    template.assets = template.assets || { images: [], fonts: [] };
    template.assets.images = [];

    for (const page of template.pages || []) {
      page.layers = (page.layers || []).filter(
        (layer) =>
          !(
            layer.editor &&
            layer.editor.kind === 'image-placeholder' &&
            getAssignedSlotImage(layer.editor.slotId, page.name)
          )
      );

      (page.layers || []).forEach((layer) => {
        const fieldId = layer.editor && layer.editor.fieldId;
        if (fieldId) {
          layer.properties.text = state.fields[fieldId] || '';
          const style = state.textStyles[fieldId];
          if (style) {
            layer.properties.fontFamily = style.fontFamily;
            layer.properties.fontSize = Number(style.fontSize);
            layer.properties.fill = style.fill;
            layer.properties.fontWeight = style.fontWeight;
          }
        }
      });

      const slots = ((page.metadata || {}).imageSlots || []).slice();
      for (const [index, slot] of slots.entries()) {
        const assigned = getAssignedSlotImage(slot.id, page.name);
        if (!assigned) {
          continue;
        }
        const liveObject =
          page.name === state.side
            ? state.canvas
                .getObjects()
                .find((object) => object.data && object.data.kind === 'image' && object.data.slotId === slot.id)
            : null;
        const exportAssigned =
          liveObject && liveObject.data
            ? {
                ...assigned,
                left: liveObject.left,
                top: liveObject.top,
                scaleX: liveObject.scaleX,
                scaleY: liveObject.scaleY,
                angle: liveObject.angle || 0,
                opacity: liveObject.opacity == null ? 1 : liveObject.opacity
              }
            : assigned;
        const assetId = `${slot.id}-asset`;
        const rasterized = await renderAssignedSlotToDataUrl(exportAssigned, slot);
        template.assets.images.push({ id: assetId, dataUrl: rasterized });
        page.layers.push({
          id: `${slot.id}-image`,
          type: 'image',
          visible: true,
          zIndex: 92 + index,
          properties: {
            srcId: assetId,
            left: slot.left,
            top: slot.top,
            scaleX: 1,
            scaleY: 1,
            angle: 0
          }
        });
      }

      const extras = state.extraObjectsBySide[page.name] || [];
      extras.forEach((item, index) => {
        const assetId = `${page.name}-graphic-${index}`;
        template.assets.images.push({ id: assetId, dataUrl: item.src });
        page.layers.push({
          id: `graphic-${page.name}-${index}`,
          type: 'image',
          visible: true,
          zIndex: 140 + index,
          properties: {
            srcId: assetId,
            left: item.left,
            top: item.top,
            scaleX: item.scaleX,
            scaleY: item.scaleY
          }
        });
      });
    }

    return template;
  }

  async function exportDesign() {
    const fabricDocument = await buildFabricDocumentForApi();
    const payload = {
      fabricDocument,
      fileName: `${state.template.id}-${Date.now()}`,
      formats: 'png,jpg,pdf,svg,tiff',
      dpi: 300
    };

    const data = await api('/api/fabric/render', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    state.lastRender = data;
    state.notice = `Rendered ${data.files.length} output files successfully.`;
    renderLeftPanel();
    openPreviewModal();
  }

  async function ensurePreviewImages() {
    const originalSide = state.side;
    if (!state.previews.front) {
      state.side = 'front';
      await drawSide();
    }
    if (state.template.pages.some((page) => page.name === 'back') && !state.previews.back) {
      state.side = 'back';
      await drawSide();
    }
    state.side = originalSide;
    await drawSide();
  }

  async function buildFabricDocumentForApi() {
    const originalSide = state.side;
    const originalPanel = state.panel;
    const pages = [];

    for (const page of state.template.pages || []) {
      state.side = page.name;
      await drawSide();
      pages.push({
        name: page.name,
        width: state.template.canvas.width,
        height: state.template.canvas.height,
        backgroundColor: findBackgroundColor(),
        json: state.canvas.toJSON(['data'])
      });
    }

    state.side = originalSide;
    state.panel = originalPanel;
    await drawSide();
    renderPageSwitcher();
    renderLeftPanel();

    return {
      title: state.template.title,
      name: state.template.id,
      print: clone((state.template.canvas && state.template.canvas.print) || {}),
      pages
    };
  }

  async function openPreviewModal() {
    await ensurePreviewImages();
    el.previewFrontImage.src = state.previews.front || '';
    el.previewBackImage.src = state.previews.back || '';
    el.previewDownloads.innerHTML = buildDownloadButtons();
    el.previewNote.textContent = state.lastRender
      ? 'Download PNG, JPG, TIFF, SVG, PDF proof, or the exact JSON used for the 300 DPI render.'
      : 'Preview is from the live editor. Use Download to render 300 DPI server files.';
    el.previewModal.classList.remove('hidden');
  }

  function buildDownloadButtons() {
    const buttons = [];
    if (state.lastRender && Array.isArray(state.lastRender.files)) {
      const preferred = ['pdf', 'png', 'jpg', 'tiff', 'svg'];
      preferred.forEach((format) => {
        const file = state.lastRender.files.find((entry) => entry.format === format);
        if (file && file.url) {
          buttons.push(
            `<button class="download-btn" data-download-url="${file.url}" data-download-name="${state.template.id}.${format}">Download ${format === 'pdf' ? 'PDF proof' : format.toUpperCase()}</button>`
          );
        }
      });
    } else {
      buttons.push('<button class="download-btn" id="render-from-preview">Render 300 DPI files</button>');
    }
    buttons.push('<button class="download-btn" id="download-json-btn">Download JSON</button>');
    return buttons.join('');
  }

  function downloadJsonTemplate() {
    workingTemplateForExport().then((templateJson) => {
      const blob = new Blob([JSON.stringify(templateJson, null, 2)], {
        type: 'application/json'
      });
      const url = URL.createObjectURL(blob);
      const anchor = document.createElement('a');
      anchor.href = url;
      anchor.download = `${state.template.id}-editor-template.json`;
      anchor.click();
      URL.revokeObjectURL(url);
    });
  }

  async function downloadRenderedFile(url, fileName) {
    const response = await fetch(url);
    if (!response.ok) {
      throw new Error(`Download failed with status ${response.status}`);
    }
    const blob = await response.blob();
    const blobUrl = URL.createObjectURL(blob);
    const anchor = document.createElement('a');
    anchor.href = blobUrl;
    anchor.download = fileName || 'download';
    document.body.appendChild(anchor);
    anchor.click();
    anchor.remove();
    URL.revokeObjectURL(blobUrl);
  }

  async function openTemplate(templateId) {
    const data = await api(`/api/templates/${templateId}`);
    state.template = data.template;
    state.themeId = ((data.template.themeOptions || [])[0] || {}).id || null;
    state.side = 'front';
    state.panel = 'product';
    state.imagesBySlot = {};
    state.extraObjectsBySide = {};
    state.previews = {};
    state.notice = '';
    state.zoom = 1;
    state.selectedSlotId = activeSlot('front') ? activeSlot('front').id : null;
    state.history = [];
    state.historyIndex = -1;
    hydrateFieldState(state.template);
    showEditor();
    el.productName.textContent = state.template.productLabel;
    await drawSide();
    renderLeftPanel();
    renderPageSwitcher();
    renderToolRail();
    pushHistory();
  }

  function showCatalog() {
    state.activeObject = null;
    el.editorScreen.classList.add('hidden');
    el.catalogScreen.classList.remove('hidden');
  }

  function showEditor() {
    el.catalogScreen.classList.add('hidden');
    el.editorScreen.classList.remove('hidden');
  }

  function renderToolRail() {
    document.querySelectorAll('.tool-rail-btn').forEach((button) => {
      button.classList.toggle('active', button.dataset.panel === state.panel);
    });
  }

  function bindGlobalEvents() {
    el.search.addEventListener('input', () => {
      state.search = el.search.value;
      renderCatalog();
    });

    el.jumpToEditor.addEventListener('click', () => {
      if (state.templates[0]) {
        openTemplate(state.templates[0].id);
      }
    });

    el.backBtn.addEventListener('click', showCatalog);
    el.resetBtn.addEventListener('click', () => {
      if (state.template) {
        openTemplate(state.template.id);
      }
    });
    if (el.undoBtn) {
      el.undoBtn.addEventListener('click', () => {
        undoHistory().catch((error) => {
          state.notice = error.message;
          renderLeftPanel();
        });
      });
    }
    if (el.redoBtn) {
      el.redoBtn.addEventListener('click', () => {
        redoHistory().catch((error) => {
          state.notice = error.message;
          renderLeftPanel();
        });
      });
    }

    el.previewBtn.addEventListener('click', () => {
      if (!state.template) {
        return;
      }
      openPreviewModal();
    });

    el.exportBtn.addEventListener('click', () => {
      exportDesign().catch((error) => {
        state.notice = error.message;
        renderLeftPanel();
      });
    });

    el.closePreviewModal.addEventListener('click', () => {
      el.previewModal.classList.add('hidden');
    });

    el.previewModal.addEventListener('click', (event) => {
      if (event.target === el.previewModal) {
        el.previewModal.classList.add('hidden');
      }
    });

    el.previewDownloads.addEventListener('click', (event) => {
      const target = event.target;
      if (!(target instanceof HTMLElement)) {
        return;
      }
      if (target.id === 'download-json-btn') {
        downloadJsonTemplate();
      }
      if (target.id === 'render-from-preview') {
        exportDesign().catch((error) => {
          state.notice = error.message;
          renderLeftPanel();
        });
      }
      if (target.dataset.downloadUrl) {
        downloadRenderedFile(target.dataset.downloadUrl, target.dataset.downloadName).catch((error) => {
          state.notice = error.message;
          renderLeftPanel();
        });
      }
    });

    el.zoomIn.addEventListener('click', () => {
      state.zoom += 0.1;
      applyZoom();
      state.canvas.renderAll();
      pushHistory();
    });

    el.zoomOut.addEventListener('click', () => {
      state.zoom -= 0.1;
      applyZoom();
      state.canvas.renderAll();
      pushHistory();
    });

    document.querySelectorAll('.tool-rail-btn').forEach((button) => {
      button.addEventListener('click', () => {
        state.panel = button.dataset.panel;
        renderToolRail();
        renderLeftPanel();
      });
    });

    document.addEventListener('keydown', (event) => {
      if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'z' && !event.shiftKey) {
        event.preventDefault();
        undoHistory().catch(() => {});
        return;
      }
      if (
        (event.ctrlKey || event.metaKey) &&
        (event.key.toLowerCase() === 'y' || (event.shiftKey && event.key.toLowerCase() === 'z'))
      ) {
        event.preventDefault();
        redoHistory().catch(() => {});
        return;
      }
      if (!state.canvas) {
        return;
      }
      if (event.key === 'Delete' && state.activeObject) {
        event.preventDefault();
        const object = state.activeObject;
        if (object.data && object.data.slotId) {
          removeAssignedSlotImage(object.data.slotId, state.side);
          drawSide().then(() => {
            renderPageSwitcher();
            renderLeftPanel();
            pushHistory();
          });
        } else {
          state.canvas.remove(object);
          state.activeObject = null;
          persistExtraObjects();
          state.canvas.renderAll();
          updateSidePreview();
          renderLeftPanel();
          pushHistory();
        }
      }
    });

    ['dragenter', 'dragover'].forEach((eventName) => {
      el.canvasBoard.addEventListener(eventName, (event) => {
        event.preventDefault();
        el.canvasBoard.style.outline = '3px dashed #68c6ee';
      });
    });

    ['dragleave', 'drop'].forEach((eventName) => {
      el.canvasBoard.addEventListener(eventName, () => {
        el.canvasBoard.style.outline = 'none';
      });
    });

    el.canvasBoard.addEventListener('click', (event) => {
      const target = event.target;
      if (
        target instanceof HTMLElement &&
        (target.closest('.canvas-inline-editor') || target.closest('.selected-toolbar') || target.closest('.zoom-control'))
      ) {
        return;
      }

      const textObject = findTopTextObjectAtPoint(event.clientX, event.clientY);
      if (textObject) {
        focusTextObjectForCanvasEditing(textObject);
      }
    });

    el.canvasBoard.addEventListener('drop', async (event) => {
      event.preventDefault();
      const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
      if (!file || !file.type.startsWith('image/')) {
        return;
      }
      const src = await dataUrlFromDroppedFile(file);
      rememberRecentUpload(src);
      const boardRect = el.canvasBoard.getBoundingClientRect();
      const zoom = state.zoom || 1;
      const pointerX = (event.clientX - boardRect.left) / zoom;
      const pointerY = (event.clientY - boardRect.top) / zoom;
      const slot =
        currentSlots().find(
          (item) =>
            pointerX >= item.left &&
            pointerX <= item.left + item.width &&
            pointerY >= item.top &&
            pointerY <= item.top + item.height
        ) || activeSlot();
      if (slot) {
        setAssignedSlotImage(
          slot.id,
          {
            src,
            shape: slot.frame || 'rect'
          },
          state.side
        );
        state.selectedSlotId = slot.id;
        state.notice = `Image dropped into ${slot.label}. Double-click the image to adjust fit and opacity.`;
        await drawSide();
      } else {
        await addImageToCanvas(
          {
            src,
            left: pointerX - 110,
            top: pointerY - 110,
            scaleX: 0.45,
            scaleY: 0.45,
            opacity: 1
          },
          { id: `drop-${Date.now()}`, left: pointerX - 110, top: pointerY - 110, width: 220, height: 220 },
          false,
          'rect'
        );
        persistExtraObjects();
        state.notice = 'Image dropped on the stage as a movable layer.';
      }
      renderLeftPanel();
      renderPageSwitcher();
      pushHistory();
    });
  }

  async function loadBootstrapData() {
    const [templatesData, presetsData] = await Promise.all([api('/api/templates'), api('/api/presets')]);
    state.templates = templatesData.templates;
    state.presets = presetsData.presets;
    if (state.templates[0]) {
      el.rating.textContent = `${state.templates[0].rating} (${state.templates[0].reviewCount})`;
    }
  }

  async function init() {
    initCanvas();
    bindGlobalEvents();
    await loadBootstrapData();
    renderCatalog();
  }

  init().catch((error) => {
    console.error(error);
    document.body.innerHTML = `<pre style="padding:24px">${escapeHtml(error.message)}</pre>`;
  });
})();
