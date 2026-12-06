import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const SERVER_DIR = path.resolve(__dirname, '..');
const ROOT_DIR = path.resolve(SERVER_DIR, '..');

export const env = {
  port: Number(process.env.PORT) || 3001,
  nodeEnv: process.env.NODE_ENV || 'development',
  paths: {
    rootDir: ROOT_DIR,
    distDir: path.join(ROOT_DIR, 'dist'),
    portfolioData: path.join(SERVER_DIR, 'data', 'portfolio.json'),
    messagesData: path.join(SERVER_DIR, 'data', 'messages.json'),
  },
};
