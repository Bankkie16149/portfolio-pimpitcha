import { AppError } from './errorHandler.js';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

export function validateContactPayload(req, _res, next) {
  const name = typeof req.body?.name === 'string' ? req.body.name.trim() : '';
  const email = typeof req.body?.email === 'string' ? req.body.email.trim() : '';
  const topic = typeof req.body?.topic === 'string' ? req.body.topic.trim() : 'General Inquiry';
  const message = typeof req.body?.message === 'string' ? req.body.message.trim() : '';

  if (!name || name.length < 2) {
    return next(new AppError('Please provide your name (at least 2 characters).', 400));
  }
  if (!email || !EMAIL_PATTERN.test(email)) {
    return next(new AppError('Please provide a valid email address.', 400));
  }
  if (!message || message.length < 10) {
    return next(new AppError('Please enter a message of at least 10 characters.', 400));
  }

  req.validatedContact = {
    name,
    email,
    topic: topic || 'General Inquiry',
    message,
  };

  next();
}
