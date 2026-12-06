import express from 'express';
import cors from 'cors';
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const DATA_PATH = path.join(__dirname, 'data', 'portfolio.json');
const MESSAGES_PATH = path.join(__dirname, 'data', 'messages.json');
const DIST_DIR = path.join(ROOT_DIR, 'dist');

const app = express();
const PORT = Number(process.env.PORT) || 3001;

app.use(cors());
app.use(express.json({ limit: '100kb' }));

async function readPortfolioData() {
  const raw = await fs.readFile(DATA_PATH, 'utf-8');
  return JSON.parse(raw);
}

// Health check
app.get('/api/health', (_req, res) => {
  res.json({ status: 'ok', service: 'citu-portfolio-api' });
});

// Get full portfolio dataset
app.get('/api/portfolio', async (_req, res) => {
  try {
    const data = await readPortfolioData();
    res.json(data);
  } catch (error) {
    console.error('Failed to read portfolio.json:', error);
    res.status(500).json({ error: 'Unable to load portfolio data.' });
  }
});

// Get a single project by id
app.get('/api/projects/:id', async (req, res) => {
  try {
    const data = await readPortfolioData();
    const project = data.works.projects.find((item) => item.id === req.params.id);
    if (!project) {
      return res.status(404).json({ error: 'Project not found.' });
    }
    res.json(project);
  } catch (error) {
    console.error('Failed to read project:', error);
    res.status(500).json({ error: 'Unable to load project.' });
  }
});

// Submit a contact inquiry
app.post('/api/contact', async (req, res) => {
  const name = typeof req.body?.name === 'string' ? req.body.name.trim() : '';
  const email = typeof req.body?.email === 'string' ? req.body.email.trim() : '';
  const topic = typeof req.body?.topic === 'string' ? req.body.topic.trim() : 'General Inquiry';
  const message = typeof req.body?.message === 'string' ? req.body.message.trim() : '';

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!name || name.length < 2) {
    return res.status(400).json({ error: 'Please provide your name (at least 2 characters).' });
  }
  if (!email || !emailPattern.test(email)) {
    return res.status(400).json({ error: 'Please provide a valid email address.' });
  }
  if (!message || message.length < 10) {
    return res.status(400).json({ error: 'Please enter a message of at least 10 characters.' });
  }

  const entry = {
    id: `msg_${Date.now()}`,
    name,
    email,
    topic: topic || 'General Inquiry',
    message,
    createdAt: new Date().toISOString(),
  };

  try {
    let existing = [];
    try {
      const raw = await fs.readFile(MESSAGES_PATH, 'utf-8');
      existing = JSON.parse(raw);
      if (!Array.isArray(existing)) existing = [];
    } catch {
      existing = [];
    }
    existing.unshift(entry);
    await fs.writeFile(MESSAGES_PATH, JSON.stringify(existing, null, 2), 'utf-8');

    res.status(201).json({
      success: true,
      message: 'Thank you for reaching out. Your message has been received.',
      id: entry.id,
    });
  } catch (error) {
    console.error('Failed to save contact message:', error);
    res.status(500).json({ error: 'Unable to save your message right now. Please try again.' });
  }
});

// Serve built Vue SPA in production (or whenever dist/ exists)
app.use(express.static(DIST_DIR));
app.get('/{*splat}', async (req, res, next) => {
  if (req.path.startsWith('/api/')) return next();
  try {
    await fs.access(path.join(DIST_DIR, 'index.html'));
    res.sendFile(path.join(DIST_DIR, 'index.html'));
  } catch {
    res.status(404).send('Frontend build not found. Run `npm run build` or use `npm run dev`.');
  }
});

app.listen(PORT, () => {
  console.log(`Portfolio API server running on http://localhost:${PORT}`);
});
