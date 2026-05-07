const path = require('path');
const { renderBatch } = require('../src/index');

async function run() {
  console.log('Rendering multiple templates in parallel...');

  const templatePath = path.join(__dirname, 'business-card.json');
  const outputDir = path.join(__dirname, '../output');

  const jobs = [
    {
      templatePath,
      outputPath: path.join(outputDir, 'business-card-front.png')
    },
    {
      templatePath,
      outputPath: path.join(outputDir, 'business-card-back.png')
    }
  ];

  try {
    const startedAt = Date.now();
    const results = await renderBatch(jobs, {
      format: 'png',
      concurrency: 2,
      dpi: 300,
      bleed: { value: 3, unit: 'mm' }
    });

    const durationMs = Date.now() - startedAt;
    console.log(`Completed ${results.length} renders in ${durationMs}ms`);
    for (const result of results) {
      console.log(`- ${result.outputPath} (${result.durationMs}ms)`);
    }
  } catch (err) {
    console.error('Batch render failed:', err);
    process.exitCode = 1;
  }
}

run();
