import { Router } from 'express';
import {
  handleGetPortfolio,
  handleGetProjectById,
} from '../controllers/portfolio.controller.js';

const router = Router();

router.get('/portfolio', handleGetPortfolio);
router.get('/projects/:id', handleGetProjectById);

export default router;
