import { Router } from 'express';
import portfolioRoutes from './portfolio.routes.js';
import contactRoutes from './contact.routes.js';
import { apiNotFoundHandler } from '../middlewares/errorHandler.js';

const apiRouter = Router();

apiRouter.get('/health', (_req, res) => {
  res.json({ status: 'ok', service: 'citu-portfolio-api' });
});

apiRouter.use(portfolioRoutes);
apiRouter.use(contactRoutes);
apiRouter.use(apiNotFoundHandler);

export default apiRouter;
