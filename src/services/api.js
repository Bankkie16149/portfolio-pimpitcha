const TOKEN_KEY = 'citu_portfolio_admin_token';
const TOKEN_EXPIRES_KEY = 'citu_portfolio_admin_token_expires_at';
const DEFAULT_TOKEN_TTL_MS = 60 * 60 * 1000; // 1 hour

export const API_BASE_URL = (import.meta.env.VITE_API_URL || '').trim().replace(/\/+$/, '');

export function apiUrl(path) {
  if (/^https?:\/\//i.test(path)) return path;
  const normalized = path.startsWith('/') ? path : `/${path}`;
  return `${API_BASE_URL}${normalized}`;
}

export function getTokenRemainingMs() {
  const token = localStorage.getItem(TOKEN_KEY);
  const rawExpires = localStorage.getItem(TOKEN_EXPIRES_KEY);
  if (!token || !rawExpires) return 0;

  const expiresAt = Number(rawExpires);
  if (!Number.isFinite(expiresAt)) return 0;

  return Math.max(0, expiresAt - Date.now());
}

export function getAuthToken() {
  const token = localStorage.getItem(TOKEN_KEY) || '';
  if (!token) return '';

  if (getTokenRemainingMs() <= 0) {
    clearAuthToken();
    return '';
  }

  return token;
}

export function setAuthToken(token, expiresAtIso = null) {
  const parsed = expiresAtIso ? Date.parse(expiresAtIso) : NaN;
  const expiresAt = Number.isFinite(parsed) ? parsed : Date.now() + DEFAULT_TOKEN_TTL_MS;

  localStorage.setItem(TOKEN_KEY, token);
  localStorage.setItem(TOKEN_EXPIRES_KEY, String(expiresAt));
}

export function clearAuthToken() {
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(TOKEN_EXPIRES_KEY);
}

export async function apiRequest(path, options = {}) {
  const token = getAuthToken();
  const headers = {
    Accept: 'application/json',
    ...(options.body && !(options.body instanceof FormData)
      ? { 'Content-Type': 'application/json' }
      : {}),
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
    ...(options.headers || {}),
  };

  const response = await fetch(apiUrl(path), {
    ...options,
    headers,
    body:
      options.body && !(options.body instanceof FormData) && typeof options.body !== 'string'
        ? JSON.stringify(options.body)
        : options.body,
  });

  if (response.status === 401 && path.startsWith('/api/admin') && path !== '/api/admin/login') {
    clearAuthToken();
  }

  let data = null;
  try {
    data = await response.json();
  } catch {
    data = null;
  }

  if (!response.ok) {
    const firstValidationError = data?.errors
      ? Object.values(data.errors).flat()[0]
      : null;
    const message = firstValidationError || data?.error || data?.message || `Request failed (${response.status})`;
    const error = new Error(message);
    error.status = response.status;
    error.data = data;
    throw error;
  }

  return data;
}

export async function uploadMediaFile(file, folder = 'general') {
  const formData = new FormData();
  formData.append('file', file);
  formData.append('folder', folder);

  const result = await apiRequest('/api/admin/upload', {
    method: 'POST',
    body: formData,
  });

  return result.url;
}
