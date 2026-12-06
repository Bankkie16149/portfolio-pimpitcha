import { Router } from 'express';
import { validateContactPayload } from '../middlewares/validateContact.js';
import { handleCreateContact } from '../controllers/contact.controller.js';

const router = Router();

router.post('/contact', validateContactPayload, handleCreateContact);

export default router;
