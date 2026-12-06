export class AppError extends Error {
  constructor(message, statusCode = 500) {
    super(message);
    this.name = 'AppError';
    this.statusCode = statusCode;
  }
}

export function apiNotFoundHandler(req, _res, next) {
  next(new AppError(`API route not found: ${req.method} ${req.originalUrl}`, 404));
}

export function errorHandler(err, _req, res, _next) {
  const statusCode = err.statusCode || 500;
  const isServerError = statusCode >= 500;

  if (isServerError) {
    console.error('[Server Error]', err);
  }

  res.status(statusCode).json({
    error: isServerError ? 'Internal server error.' : err.message,
  });
}
