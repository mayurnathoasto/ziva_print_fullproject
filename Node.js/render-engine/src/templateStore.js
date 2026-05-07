const fs = require('fs');
const path = require('path');
const {
  createTemplateFromPreset,
  listPresetSummaries,
  applyThemeToTemplate
} = require('./templatePresets');

const templatesDir = path.join(process.cwd(), 'data', 'templates');

function ensureStore() {
  fs.mkdirSync(templatesDir, { recursive: true });
}

function slugify(value) {
  return String(value || '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function getTemplatePath(id) {
  return path.join(templatesDir, `${slugify(id)}.json`);
}

function saveTemplate(template) {
  ensureStore();
  fs.writeFileSync(getTemplatePath(template.id), JSON.stringify(template, null, 2));
}

function seedTemplatesIfNeeded() {
  ensureStore();
  for (const preset of listPresetSummaries()) {
    saveTemplate(createTemplateFromPreset(preset.id));
  }
}

function summarizeTemplate(template) {
  return {
    id: template.id,
    title: template.title,
    subtitle: template.subtitle,
    shortDescription: template.shortDescription,
    category: template.category,
    productLabel: template.productLabel,
    priceLabel: template.priceLabel,
    rating: template.rating,
    reviewCount: template.reviewCount,
    resultCount: template.resultCount,
    themeOptions: template.themeOptions || [],
    previewUrl: `/api/templates/${template.id}/preview`
  };
}

function listTemplates() {
  seedTemplatesIfNeeded();

  return fs
    .readdirSync(templatesDir)
    .filter((file) => file.endsWith('.json'))
    .map((file) => {
      const raw = fs.readFileSync(path.join(templatesDir, file), 'utf8');
      return summarizeTemplate(JSON.parse(raw));
    })
    .sort((a, b) => a.title.localeCompare(b.title));
}

function getTemplate(id, options = {}) {
  seedTemplatesIfNeeded();
  const templatePath = getTemplatePath(id);
  if (!fs.existsSync(templatePath)) {
    return null;
  }

  let template = JSON.parse(fs.readFileSync(templatePath, 'utf8'));
  if (options.themeId) {
    template = applyThemeToTemplate(template, options.themeId);
  }

  return template;
}

function createAdminTemplate(payload = {}) {
  const preset = payload.preset || 'classic-blue';
  const seed = createTemplateFromPreset(preset);
  const themeId = payload.themeId || (seed.themeOptions[0] && seed.themeOptions[0].id);
  const template = applyThemeToTemplate(seed, themeId);

  template.id = slugify(payload.id || payload.title || `${preset}-${Date.now()}`);
  template.title = payload.title || template.title;
  template.subtitle = payload.subtitle || template.subtitle;
  template.shortDescription = payload.shortDescription || template.shortDescription;
  template.priceLabel = payload.priceLabel || template.priceLabel;

  const fields = payload.fields || {};
  for (const page of template.pages || []) {
    for (const layer of page.layers || []) {
      const fieldId = layer.editor && layer.editor.fieldId;
      if (fieldId && fields[fieldId]) {
        layer.properties.text = String(fields[fieldId]);
      }
    }
  }

  saveTemplate(template);
  return template;
}

module.exports = {
  ensureStore,
  seedTemplatesIfNeeded,
  summarizeTemplate,
  listTemplates,
  getTemplate,
  createAdminTemplate,
  listPresetSummaries
};
