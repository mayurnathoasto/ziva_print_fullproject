const path = require('path');
const { exportFromFile } = require('../src/index');

async function run() {
  const templatePath = path.join(__dirname, 'business-card-front-back.json');
  const outputDir = path.join(__dirname, '../output');

  try {
    const results = await exportFromFile(templatePath, {
      outputDir,
      formats: ['pdf', 'png', 'tiff'],
      dpi: 300,
      bleed: { value: 3, unit: 'mm' },
      safeMargin: { value: 3, unit: 'mm' },
      showCropMarks: true,
      colorProfile: 'cmyk'
    });

    for (const result of results) {
      console.log(`${result.format}: ${result.outputPath}`);
    }
  } catch (error) {
    console.error(error);
    process.exitCode = 1;
  }
}

run();
