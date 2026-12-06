import fs from 'node:fs/promises';
import { env } from '../config/env.js';

export async function saveContactMessage({ name, email, topic, message }) {
  const entry = {
    id: `msg_${Date.now()}`,
    name,
    email,
    topic,
    message,
    createdAt: new Date().toISOString(),
  };

  let existing = [];
  try {
    const raw = await fs.readFile(env.paths.messagesData, 'utf-8');
    const parsed = JSON.parse(raw);
    existing = Array.isArray(parsed) ? parsed : [];
  } catch {
    existing = [];
  }

  existing.unshift(entry);
  await fs.writeFile(env.paths.messagesData, JSON.stringify(existing, null, 2), 'utf-8');

  return entry;
}
