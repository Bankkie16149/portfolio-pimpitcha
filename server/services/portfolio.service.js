import fs from 'node:fs/promises';
import { env } from '../config/env.js';
import { AppError } from '../middlewares/errorHandler.js';

export async function getPortfolioData() {
  const raw = await fs.readFile(env.paths.portfolioData, 'utf-8');
  return JSON.parse(raw);
}

export async function getProjectById(projectId) {
  const data = await getPortfolioData();
  const project = data.works.projects.find((item) => item.id === projectId);

  if (!project) {
    throw new AppError('Project not found.', 404);
  }

  return project;
}
