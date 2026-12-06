import { saveContactMessage } from '../services/contact.service.js';

export async function handleCreateContact(req, res, next) {
  try {
    const entry = await saveContactMessage(req.validatedContact);
    res.status(201).json({
      success: true,
      message: 'Thank you for reaching out. Your message has been received.',
      id: entry.id,
    });
  } catch (error) {
    next(error);
  }
}
