(function () {
  const mobileApiServerKey = "rtrw-api-server";
  const isDirectWebDirectory = /\/web(?:\/|$)/.test(window.location.pathname);
  let accessToken = null;

  function isNativeApp() {
    const capacitor = window.Capacitor;
    return Boolean(
      capacitor
      && typeof capacitor.isNativePlatform === "function"
      && capacitor.isNativePlatform()
    );
  }

  function normalizeApiServerUrl(value) {
    let url;
    try {
      url = new URL(value);
    } catch (error) {
      throw new Error("Masukkan alamat server yang valid, misalnya https://rtrw.example.");
    }

    if (
      !["http:", "https:"].includes(url.protocol)
      || url.username
      || url.password
      || url.search
      || url.hash
      || (url.pathname !== "/" && url.pathname !== "")
    ) {
      throw new Error("Alamat server harus berupa origin HTTP/HTTPS tanpa path, kredensial, atau parameter.");
    }

    const isLocalDevelopmentHost = /^(localhost|127(?:\.\d{1,3}){3}|\[::1\])$/.test(url.hostname);
    if (url.protocol !== "https:" && !isLocalDevelopmentHost) {
      throw new Error("Gunakan HTTPS untuk server Mobile. HTTP hanya diizinkan untuk localhost saat pengembangan.");
    }

    return url.origin;
  }

  function getApiBaseUrl() {
    if (isNativeApp()) {
      const serverUrl = window.localStorage.getItem(mobileApiServerKey);
      if (!serverUrl) {
        throw new Error("Alamat backend Mobile belum diatur. Isi alamat server terlebih dahulu.");
      }
      return `${normalizeApiServerUrl(serverUrl)}/api/v1`;
    }

    return new URL(
      isDirectWebDirectory ? "../backend/public/api/v1" : "/api/v1",
      window.location.href
    )
      .toString()
      .replace(/\/+$/, "");
  }

  function setApiServerUrl(value) {
    const serverUrl = normalizeApiServerUrl(value);
    window.localStorage.setItem(mobileApiServerKey, serverUrl);
    return serverUrl;
  }

  function getApiServerUrl() {
    if (!isNativeApp()) {
      return "";
    }
    return window.localStorage.getItem(mobileApiServerKey) || "";
  }

  class ApiError extends Error {
    constructor(message, status, code) {
      super(message);
      this.name = "ApiError";
      this.status = status;
      this.code = code;
    }
  }

  async function request(path, options = {}) {
    const headers = { Accept: "application/json" };
    const nativeApp = isNativeApp();
    const requestBody = options.body === undefined ? undefined : { ...options.body };
    const controller = new AbortController();
    const timeoutMs = Number.isFinite(options.timeoutMs) && options.timeoutMs > 0
      ? options.timeoutMs
      : 15000;
    const timeoutSeconds = Math.ceil(timeoutMs / 1000);
    let timedOut = false;
    const requestOptions = {
      method: options.method || "GET",
      credentials: nativeApp ? "omit" : "same-origin",
      cache: "no-store",
      signal: controller.signal,
      headers
    };
    const timeoutId = window.setTimeout(() => {
      timedOut = true;
      controller.abort();
    }, timeoutMs);

    if (nativeApp && path === "/auth/login") {
      requestBody.client = "mobile";
    }

    if (nativeApp && accessToken && path !== "/auth/login") {
      headers.Authorization = `Bearer ${accessToken}`;
    }

    if (requestBody !== undefined) {
      headers["Content-Type"] = "application/json";
      requestOptions.body = JSON.stringify(requestBody);
    }

    let response;
    let responseText;
    try {
      response = await fetch(`${getApiBaseUrl()}${path}`, requestOptions);
      responseText = await response.text();
    } catch (error) {
      if (timedOut) {
        throw new Error(`API tidak merespons dalam ${timeoutSeconds} detik. Periksa backend dan koneksi database.`);
      }
      if (error instanceof TypeError) {
        throw new Error("Tidak dapat terhubung ke API. Jalankan server PHP dan periksa konfigurasi database.");
      }
      throw error;
    } finally {
      window.clearTimeout(timeoutId);
    }

    let payload;
    try {
      payload = JSON.parse(responseText);
    } catch (error) {
      throw new Error("API mengirim respons yang tidak valid. Periksa konfigurasi server.");
    }

    if (!response.ok) {
      const apiError = payload && payload.error ? payload.error : {};
      if (nativeApp && response.status === 401 && accessToken) {
        accessToken = null;
        window.dispatchEvent(new Event("rtrw:session-expired"));
      }
      throw new ApiError(
        apiError.message || "Permintaan ke API gagal.",
        response.status,
        apiError.code || "api_error"
      );
    }

    if (!payload || !Object.prototype.hasOwnProperty.call(payload, "data")) {
      throw new Error("Format respons API tidak sesuai.");
    }

    if (nativeApp && path === "/auth/login") {
      if (typeof payload.data.accessToken !== "string" || payload.data.accessToken.length === 0) {
        throw new Error("Backend tidak mengembalikan token Mobile. Periksa versi backend dan konfigurasi client.");
      }
      accessToken = payload.data.accessToken;
    } else if (nativeApp && path === "/auth/logout") {
      accessToken = null;
    }

    return payload.data;
  }

  async function download(path) {
    const nativeApp = isNativeApp();
    const headers = { Accept: "application/octet-stream, application/json" };
    if (nativeApp && accessToken) {
      headers.Authorization = `Bearer ${accessToken}`;
    }

    let response;
    try {
      response = await fetch(`${getApiBaseUrl()}${path}`, {
        method: "GET",
        credentials: nativeApp ? "omit" : "same-origin",
        cache: "no-store",
        headers
      });
    } catch (error) {
      if (error instanceof TypeError) {
        throw new Error("Tidak dapat terhubung ke API. Periksa server dan koneksi.");
      }
      throw error;
    }

    if (!response.ok) {
      if (nativeApp && response.status === 401 && accessToken) {
        accessToken = null;
        window.dispatchEvent(new Event("rtrw:session-expired"));
      }
      let payload = {};
      try {
        payload = await response.json();
      } catch (error) {
        throw new Error("API mengirim respons unduhan yang tidak valid.");
      }
      const apiError = payload && payload.error ? payload.error : {};
      throw new ApiError(
        apiError.message || "Unduhan dari API gagal.",
        response.status,
        apiError.code || "api_error"
      );
    }

    return response.blob();
  }

  window.RtrwApi = {
    request,
    download,
    ApiError,
    isNativeApp,
    isConfigured: () => !isNativeApp() || Boolean(getApiServerUrl()),
    hasSession: () => !isNativeApp() || Boolean(accessToken),
    getApiServerUrl,
    setApiServerUrl
  };
})();
