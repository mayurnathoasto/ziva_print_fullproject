const { exportFromFile } = require('../src/index');
const path = require('path');

async function run() {
  console.log('Rendering Business Card Example in multiple print-ready formats...');

  const templatePath = path.join(__dirname, 'business-card.json');
  const outputDir = path.join(__dirname, '../output');

  try {
    const start = Date.now();
    const results = await exportFromFile(templatePath, {
      outputDir,
      formats: ['png', 'jpg', 'webp', 'pdf', 'svg', 'tiff'],
      dpi: 300,
      bleed: { value: 3, unit: 'mm' },
      safeMargin: { value: 3, unit: 'mm' },
      showCropMarks: true,
      colorProfile: 'cmyk'
    });
    const end = Date.now();

    console.log(`Success! Rendered in ${end - start}ms`);
    for (const result of results) {
      console.log(`- ${result.format.toUpperCase()}: ${result.outputPath}`);
    }
  } catch (err) {
    console.error('Render failed:', err);
    process.exitCode = 1;
  }
}

run();
