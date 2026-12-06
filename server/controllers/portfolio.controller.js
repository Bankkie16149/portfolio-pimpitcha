import { getPortfolioData, getProjectById } from '../services/portfolio.service.js';

export async function handleGetPortfolio(_req, res, next) {
  try {
    const data = await getPortfolioData();
    res.json(data);
  } catch (error) {
    next(error);
  }
}

export async function handleGetProjectById(req, res, next) {
  try {
    const project = await getProjectById(req.params.id);
    res.json(project);
  } catch (error) {
    next(error);
  }
}
