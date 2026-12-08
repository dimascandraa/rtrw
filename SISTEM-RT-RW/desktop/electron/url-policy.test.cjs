'use strict';

const assert = require('node:assert/strict');
const { test } = require('node:test');
const { getSafeUrlLabel, resolveApplicationUrl } = require('./url-policy.cjs');

test('allows HTTP only for loopback hosts', () => {
  for (const host of ['localhost', '127.0.0.1', '127.0.0.2', '[::1]']) {
    assert.equal(resolveApplicationUrl(`http://${host}:8000/`).protocol, 'http:');
  }
});

test('rejects HTTP for non-loopback hosts', () => {
  assert.throws(
    () => resolveApplicationUrl('http://192.168.1.25:8000/'),
    /Gunakan HTTPS/
  );
});

test('allows HTTPS for non-loopback hosts and rejects credential-bearing URLs', () => {
  assert.equal(resolveApplicationUrl('https://rtrw.example/').protocol, 'https:');
  assert.throws(
    () => resolveApplicationUrl('https://user:password@rtrw.example/'),
    /tanpa kredensial/
  );
});

test('shows only a safe origin in startup errors', () => {
  assert.equal(
    getSafeUrlLabel('https://user:password@rtrw.example/path?token=secret'),
    'https://rtrw.example'
  );
  assert.equal(getSafeUrlLabel('not-a-url'), 'format URL tidak valid');
});
