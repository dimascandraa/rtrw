'use strict';

const { app, BrowserWindow, dialog, shell } = require('electron');
const { URL } = require('node:url');

const DEFAULT_WEB_URL = 'http://127.0.0.1:8000/';
let applicationUrl;

function resolveApplicationUrl() {
  const commandLineUrl = process.argv.find((argument) => argument.startsWith('--url='));
  const rawUrl = commandLineUrl
    ? commandLineUrl.slice('--url='.length)
    : process.env.RTRW_WEB_URL || DEFAULT_WEB_URL;

  let url;
  try {
    url = new URL(rawUrl);
  } catch {
    throw new Error('URL aplikasi tidak valid.');
  }

  if (!['http:', 'https:'].includes(url.protocol) || url.username || url.password) {
    throw new Error('URL aplikasi harus menggunakan HTTP atau HTTPS tanpa kredensial.');
  }

  return url;
}

function isHttpUrl(value) {
  try {
    const url = new URL(value);
    return ['http:', 'https:'].includes(url.protocol) && !url.username && !url.password;
  } catch {
    return false;
  }
}

async function openExternalUrl(value) {
  if (!isHttpUrl(value)) {
    return;
  }

  try {
    await shell.openExternal(value);
  } catch (error) {
    console.error('Tidak dapat membuka tautan eksternal:', error);
  }
}

async function createWindow() {
  const window = new BrowserWindow({
    width: 1366,
    height: 900,
    minWidth: 960,
    minHeight: 640,
    autoHideMenuBar: true,
    webPreferences: {
      contextIsolation: true,
      nodeIntegration: false,
      sandbox: true
    }
  });

  window.webContents.on('will-navigate', (event, navigationUrl) => {
    let targetOrigin;
    try {
      targetOrigin = new URL(navigationUrl).origin;
    } catch {
      event.preventDefault();
      return;
    }

    if (targetOrigin !== applicationUrl.origin) {
      event.preventDefault();
      void openExternalUrl(navigationUrl);
    }
  });

  window.webContents.setWindowOpenHandler(({ url }) => {
    if (url === 'about:blank') {
      return { action: 'allow' };
    }

    void openExternalUrl(url);
    return { action: 'deny' };
  });

  try {
    await window.loadURL(applicationUrl.href);
  } catch (error) {
    if (!window.isDestroyed()) {
      window.close();
    }
    throw error;
  }
}

app.whenReady().then(async () => {
  try {
    applicationUrl = resolveApplicationUrl();
    await createWindow();
  } catch (error) {
    console.error('Aplikasi desktop gagal dibuka:', error);
    dialog.showErrorBox(
      'Tidak dapat membuka Sistem RT/RW',
      `Pastikan web dan backend PHP berjalan, lalu periksa URL aplikasi.\n\nURL: ${
        applicationUrl ? applicationUrl.href : 'tidak valid'
      }\n\n${error.message}`
    );
    app.quit();
  }
});

app.on('activate', () => {
  if (BrowserWindow.getAllWindows().length === 0 && applicationUrl) {
    void createWindow().catch((error) => {
      console.error('Aplikasi desktop gagal dibuka:', error);
      dialog.showErrorBox('Tidak dapat membuka Sistem RT/RW', error.message);
    });
  }
});

app.on('window-all-closed', () => {
  if (process.platform !== 'darwin') {
    app.quit();
  }
});
