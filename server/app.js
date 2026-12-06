import express from 'express';
import cors from 'cors';
import fs from 'node:fs/promises';
import path from 'node:path';
import { env } from './config/env.js';
import apiRouter from './routes/index.js';
import { errorHandler } from './middlewares/errorHandler.js';

export function createApp() {
  const app = express();

  app.use(cors());
  app.use(express.json({ limit: '100kb' }));

  // API routes
  app.use('/api', apiRouter);

  // Serve built Vue SPA from dist/
  app.use(express.static(env.paths.distDir));
  app.get('/{*splat}', async (_req, res) => {
    const indexHtml = path.join(env.paths.distDir, 'index.html');
    try {
      await fs.access(indexHtml);
      res.sendFile(indexHtml);
    } catch {
      res.status(404).send('Frontend build not found. Run `npm run build` or use `npm run dev`.');
    }
  });

  // Centralized error handler
  app.use(errorHandler);

  return app;
}
