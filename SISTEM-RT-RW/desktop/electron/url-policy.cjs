'use strict';

const { isIP } = require('node:net');
const { URL } = require('node:url');

function isLoopbackHostname(hostname) {
  const normalized = hostname.toLowerCase();
  const address = normalized.startsWith('[') && normalized.endsWith(']')
    ? normalized.slice(1, -1)
    : normalized;

  if (address === 'localhost' || address === '::1') {
    return true;
  }

  return isIP(address) === 4 && address.split('.')[0] === '127';
}

function resolveApplicationUrl(rawUrl) {
  let url;
  try {
    url = new URL(rawUrl);
  } catch {
    throw new Error('URL aplikasi tidak valid.');
  }

  if (!['http:', 'https:'].includes(url.protocol) || url.username || url.password) {
    throw new Error('URL aplikasi harus menggunakan HTTP atau HTTPS tanpa kredensial.');
  }

  if (url.protocol === 'http:' && !isLoopbackHostname(url.hostname)) {
    throw new Error('Gunakan HTTPS untuk server di luar komputer ini.');
  }

  return url;
}

function getSafeUrlLabel(rawUrl) {
  try {
    return new URL(rawUrl).origin;
  } catch {
    return 'format URL tidak valid';
  }
}

module.exports = { getSafeUrlLabel, resolveApplicationUrl };
