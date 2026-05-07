const os = require('os');
const path = require('path');
const { exportTemplate } = require('./index');

class RenderJobQueue {
  constructor(options = {}) {
    this.concurrency = Math.max(1, options.concurrency || Math.max(2, os.cpus().length - 1));
    this.outputRoot = options.outputRoot || path.join(process.cwd(), 'output', 'api');
    this.jobs = new Map();
    this.pending = [];
    this.activeCount = 0;
  }

  createJob(payload) {
    const jobId = `${Date.now()}-${Math.round(Math.random() * 1e6)}`;
    const job = {
      id: jobId,
      status: 'queued',
      createdAt: new Date().toISOString(),
      startedAt: null,
      completedAt: null,
      error: null,
      progress: 0,
      outputDir: path.join(this.outputRoot, jobId),
      fileName: payload.fileName || `render-${jobId}`,
      template: payload.template,
      options: payload.options || {},
      result: null
    };

    this.jobs.set(jobId, job);
    this.pending.push(job);
    this.pump();
    return job;
  }

  getJob(jobId) {
    return this.jobs.get(jobId) || null;
  }

  async waitForJob(jobId) {
    const job = this.getJob(jobId);
    if (!job) {
      throw new Error(`JOB_NOT_FOUND: ${jobId}`);
    }

    if (['completed', 'failed'].includes(job.status)) {
      return job;
    }

    return new Promise((resolve) => {
      const interval = setInterval(() => {
        const current = this.getJob(jobId);
        if (current && ['completed', 'failed'].includes(current.status)) {
          clearInterval(interval);
          resolve(current);
        }
      }, 100);
    });
  }

  async pump() {
    while (this.activeCount < this.concurrency && this.pending.length > 0) {
      const job = this.pending.shift();
      this.activeCount += 1;
      this.runJob(job).finally(() => {
        this.activeCount -= 1;
        this.pump();
      });
    }
  }

  async runJob(job) {
    job.status = 'processing';
    job.progress = 10;
    job.startedAt = new Date().toISOString();

    try {
      const results = await exportTemplate(job.template, {
        ...job.options,
        outputDir: job.outputDir,
        fileName: job.fileName,
        baseDir: job.options.baseDir || process.cwd()
      });

      job.result = results;
      job.progress = 100;
      job.status = 'completed';
      job.completedAt = new Date().toISOString();
    } catch (error) {
      job.error = error.message;
      job.status = 'failed';
      job.completedAt = new Date().toISOString();
    }
  }
}

module.exports = { RenderJobQueue };
