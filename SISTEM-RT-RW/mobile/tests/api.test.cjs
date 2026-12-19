'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { test } = require('node:test');
const vm = require('node:vm');

const apiClientSource = fs.readFileSync(
  path.join(__dirname, '..', '..', 'web', 'assets', 'js', 'api.js'),
  'utf8'
);

function createApiClient({ native = true, fetchHandler } = {}) {
  const storedValues = new Map();
  const calls = [];
  const events = [];
  const window = {
    Capacitor: { isNativePlatform: () => native },
    location: { pathname: '/', href: 'https://localhost/' },
    localStorage: {
      getItem: (key) => storedValues.get(key) || null,
      setItem: (key, value) => storedValues.set(key, String(value))
    },
    setTimeout,
    clearTimeout,
    dispatchEvent: (event) => events.push(event.type)
  };
  const context = {
    window,
    URL,
    AbortController,
    Event,
    TypeError,
    setTimeout,
    clearTimeout,
    fetch: async (url, options) => {
      calls.push({ url, options });
      return fetchHandler
        ? fetchHandler(url, options)
        : {
          ok: true,
          status: 200,
          text: async () => JSON.stringify({ data: {} })
        };
    }
  };

  vm.runInNewContext(apiClientSource, context);
  return { api: window.RtrwApi, calls, events, storedValues };
}

test('native login requests a mobile token without persisting it', async () => {
  const { api, calls, storedValues } = createApiClient({
    fetchHandler: async () => ({
      ok: true,
      status: 200,
      text: async () => JSON.stringify({ data: { accessToken: 'test-token' } })
    })
  });

  api.setApiServerUrl('https://rtrw.example');
  await api.request('/auth/login', {
    method: 'POST',
    body: { identity: 'test@example.id', password: 'not-a-real-password' }
  });
  await api.request('/resources/warga');

  assert.equal(JSON.parse(calls[0].options.body).client, 'mobile');
  assert.equal(calls[0].options.credentials, 'omit');
  assert.equal(calls[0].options.headers.Authorization, undefined);
  assert.equal(calls[1].options.headers.Authorization, 'Bearer test-token');
  assert.equal(storedValues.size, 1);
  assert.equal(api.hasSession(), true);
});

test('native session expiry clears the token and notifies the app', async () => {
  let requestCount = 0;
  const { api, events } = createApiClient({
    fetchHandler: async () => {
      requestCount += 1;
      return requestCount === 1
        ? {
          ok: true,
          status: 200,
          text: async () => JSON.stringify({ data: { accessToken: 'test-token' } })
        }
        : {
          ok: false,
          status: 401,
          text: async () => JSON.stringify({ error: { code: 'unauthorized' } })
        };
    }
  });

  api.setApiServerUrl('https://rtrw.example');
  await api.request('/auth/login', { method: 'POST', body: {} });
  await assert.rejects(api.request('/auth/me'), (error) => error.status === 401);

  assert.equal(api.hasSession(), false);
  assert.deepEqual(events, ['rtrw:session-expired']);
});

test('native configuration rejects insecure public server URLs', () => {
  const { api } = createApiClient();

  assert.throws(() => api.setApiServerUrl('http://rtrw.example'), /HTTPS/);
  assert.throws(() => api.setApiServerUrl('https://user:pass@rtrw.example'), /kredensial/);
});

test('web requests keep same-origin cookie authentication', async () => {
  const { api, calls } = createApiClient({ native: false });

  await api.request('/auth/me');

  assert.equal(calls[0].url, 'https://localhost/api/v1/auth/me');
  assert.equal(calls[0].options.credentials, 'same-origin');
  assert.equal(calls[0].options.headers.Authorization, undefined);
});
