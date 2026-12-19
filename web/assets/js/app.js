const modules = [
  {
    id: "reports",
    title: "Dashboard & Laporan",
    short: "D",
    description: "Ringkasan data dan laporan lingkungan.",
    tables: ["transaksi_kas", "tagihan", "pembayaran", "warga"],
    features: [
      {
        title: "Dashboard statistik interaktif",
        description: "Grafik saldo kas, tagihan lunas/belum, tunggakan, pemasukan/pengeluaran, dan warga.",
        tables: ["transaksi_kas", "tagihan", "pembayaran", "warga"]
      },
      {
        title: "Laporan PDF/Excel",
        description: "Ekspor laporan kas, iuran, tunggakan, dan rekap pembayaran.",
        tables: ["transaksi_kas", "tagihan", "pembayaran"]
      },
      {
        title: "Arus Kas",
        description: "Lihat pemasukan dan pengeluaran kas lingkungan.",
        tables: ["transaksi_kas"]
      }
    ]
  },
  {
    id: "residents",
    title: "Manajemen Data Warga",
    short: "M",
    description: "Data warga, keluarga, dan mutasi.",
    tables: ["warga", "keluarga", "mutasi_warga"],
    features: [
      {
        title: "Data warga & kepala keluarga",
        description: "Kelola profil warga, anggota keluarga, dan kepala keluarga per wilayah.",
        tables: ["warga", "keluarga"]
      },
      {
        title: "Data keluarga",
        description: "Tinjau dan kelola alamat, nomor rumah, serta jenis hunian keluarga.",
        tables: ["keluarga"]
      },
      {
        title: "Mutasi dan riwayat warga",
        description: "Ajukan mutasi warga untuk persetujuan Ketua RT, lalu Ketua RW.",
        tables: ["mutasi_warga", "warga"]
      }
    ]
  },
  {
    id: "finance",
    title: "Keuangan RT/RW",
    short: "K",
    description: "Iuran, tagihan, pembayaran, dan kas.",
    tables: ["kategori_iuran", "aturan_iuran", "tagihan", "pembayaran", "transaksi_kas"],
    features: [
      {
        title: "Kategori dan aturan iuran",
        description: "Atur jenis iuran, nominal, siklus, jatuh tempo, dan cakupan RT.",
        tables: ["kategori_iuran", "aturan_iuran"]
      },
      {
        title: "Tagihan otomatis",
        description: "Terbitkan tagihan bulanan berdasarkan keluarga, periode, dan aturan iuran.",
        tables: ["periode_tagihan", "tagihan", "rincian_tagihan"]
      },
      {
        title: "Pembayaran QRIS/transfer/tunai",
        description: "Catat pembayaran warga melalui QRIS, transfer, atau pembayaran tunai.",
        tables: ["pembayaran", "tagihan"]
      },
      {
        title: "Verifikasi bukti pembayaran",
        description: "Periksa bukti transfer dan tindak lanjuti pembayaran yang menunggu verifikasi.",
        tables: ["pembayaran", "bukti_pembayaran", "berkas"]
      },
      {
        title: "Riwayat pembayaran & kuitansi",
        description: "Telusuri pembayaran terverifikasi dan kuitansi digital yang diterbitkan.",
        tables: ["pembayaran", "kuitansi"]
      },
      {
        title: "Kas masuk dan pengeluaran",
        description: "Catat arus kas lingkungan dan lihat saldo berdasarkan transaksi.",
        tables: ["transaksi_kas", "kategori_pengeluaran", "v_saldo_kas"]
      },
      {
        title: "Pengingat iuran/tunggakan",
        description: "Kirim pengingat tagihan yang mendekati jatuh tempo atau belum dibayar.",
        tables: ["tagihan", "notifikasi", "log_notifikasi"]
      },
      {
        title: "Aturan dan tarif iuran",
        description: "Kelola tarif berdasarkan cakupan wilayah, jenis hunian, dan siklus tagihan.",
        tables: ["aturan_iuran", "kategori_iuran"]
      }
    ]
  },
  {
    id: "letters",
    title: "Administrasi Surat",
    short: "A",
    description: "Pengajuan dan persetujuan surat.",
    tables: ["jenis_surat", "pengajuan_surat", "persetujuan_surat"],
    features: [
      {
        title: "Pengajuan surat online",
        description: "Ajukan surat keterangan domisili, pengantar, dan surat keterangan usaha.",
        tables: ["jenis_surat", "pengajuan_surat"]
      },
      {
        title: "Verifikasi dan persetujuan surat",
        description: "Persetujuan dilakukan berurutan oleh Ketua RT lalu Ketua RW sebelum surat diterbitkan.",
        tables: ["pengajuan_surat", "persetujuan_surat"]
      }
    ]
  },
  {
    id: "services",
    title: "Layanan Warga",
    short: "L",
    description: "Penilaian warga atas layanan pengurus.",
    tables: ["survei", "jawaban_survei"],
    features: [
      {
        title: "Survei kepuasan warga",
        description: "Buat survei layanan dan lihat ringkasan penilaian serta masukan warga.",
        tables: ["survei", "jawaban_survei"]
      }
    ]
  },
  {
    id: "communications",
    title: "Informasi & Komunikasi",
    short: "I",
    description: "Pengumuman dan notifikasi.",
    tables: ["pengumuman", "target_pengumuman", "notifikasi", "log_notifikasi"],
    features: [
      {
        title: "Pengumuman RT/RW",
        description: "Terbitkan informasi kepada seluruh lingkungan atau wilayah tertentu.",
        tables: ["pengumuman", "target_pengumuman"]
      },
      {
        title: "Notifikasi aplikasi",
        description: "Pantau pemberitahuan tagihan, pembayaran, dan informasi lingkungan.",
        tables: ["notifikasi", "log_notifikasi"]
      }
    ]
  },
  {
    id: "activities",
    title: "Sosial & Kegiatan",
    short: "S",
    description: "Agenda kerja bakti dan kegiatan sosial.",
    tables: ["kegiatan", "kehadiran_kegiatan"],
    features: [
      {
        title: "Jadwal kegiatan/kerja bakti",
        description: "Bagikan agenda warga dan catat konfirmasi kehadiran kegiatan.",
        tables: ["kegiatan", "kehadiran_kegiatan"]
      }
    ]
  },
  {
    id: "safety",
    title: "Keamanan & Lingkungan",
    short: "K",
    description: "Laporan kejadian dan kontak darurat.",
    tables: ["pengaduan", "tanggapan_pengaduan", "kontak_darurat"],
    features: [
      {
        title: "Laporan keluhan/kejadian",
        description: "Laporan disetujui RT lalu RW sebelum masuk ke tahap penanganan.",
        tables: ["pengaduan", "tanggapan_pengaduan"]
      },
      {
        title: "Kontak darurat/direktori layanan",
        description: "Simpan kontak pengurus, keamanan, ambulans, polisi, dan layanan lainnya.",
        tables: ["kontak_darurat"]
      }
    ]
  },
  {
    id: "access",
    title: "Registrasi & Akses",
    short: "R",
    description: "Pendaftaran, verifikasi, dan hak akses.",
    tables: ["pengguna", "kode_verifikasi", "peran", "izin_akses", "penugasan_pengguna"],
    features: [
      {
        title: "Registrasi warga",
        description: "Daftarkan akun warga dan kirim kode verifikasi melalui email atau telepon.",
        tables: ["pengguna", "kode_verifikasi"]
      },
      {
        title: "Verifikasi akun oleh Admin",
        description: "Tinjau pendaftaran dan hubungkan akun dengan data warga serta wilayahnya.",
        tables: ["pengguna", "warga", "penugasan_pengguna"]
      },
      {
        title: "Manajemen peran dan hak akses",
        description: "Atur peran, penugasan wilayah, dan izin aksi setiap pengguna.",
        tables: ["peran", "izin_akses", "peran_izin_akses", "penugasan_pengguna"]
      }
    ]
  },
  {
    id: "account-security",
    title: "Keamanan Akun",
    short: "K",
    description: "Riwayat aktivitas dan sesi login.",
    tables: ["log_audit", "sesi_pengguna"],
    features: [
      {
        title: "Riwayat aktivitas/audit log",
        description: "Lihat jejak aktivitas penting untuk membantu pengawasan dan audit.",
        tables: ["log_audit"]
      },
      {
        title: "Manajemen sesi/perangkat",
        description: "Periksa perangkat yang pernah masuk dan cabut sesi yang tidak digunakan.",
        tables: ["sesi_pengguna"]
      }
    ]
  },
  {
    id: "platform",
    title: "Manajemen Platform",
    short: "M",
    description: "Multi-lingkungan serta ekspor dan backup data.",
    tables: ["organisasi", "rw", "rt", "cadangan_data", "jadwal_cadangan", "pengaturan"],
    features: [
      {
        title: "Multi-RT/RW",
        description: "Kelola organisasi, RW, RT, dan pengaturan lingkungan dalam satu platform.",
        tables: ["organisasi", "rw", "rt", "pengaturan"]
      },
      {
        title: "Ekspor dan backup data",
        description: "Ekspor data sesuai izin, atur backup terjadwal, dan pulihkan database.",
        tables: ["cadangan_data", "jadwal_cadangan"]
      }
    ]
  }
];

const demoData = {
  organization: "Perumahan Griya Contoh",
  region: "RW 05",
  user: "Rina Wijaya",
  role: "Admin RW",
  residents: 12,
  families: 6,
  unpaidInvoices: 5,
  cashBalance: 130000,
  collected: 50000,
  billed: 310000
};

let dashboardData = { ...demoData };
let selectedDashboardPeriodId = "";
let dashboardPeriodLoading = false;
let dashboardSummaryRequestId = 0;
let currentUser = {
  name: demoData.user,
  role: demoData.role,
  organizationName: demoData.organization,
  region: demoData.region
};
let announcements = [
  {
    title: "Kerja bakti lingkungan",
    body: "Kerja bakti dilaksanakan Minggu, 15 November 2026 pukul 07.00 di area RW 05.",
    publishedAt: "2026-11-05 08:00:00"
  },
  {
    title: "Pengumuman iuran RT 01",
    body: "Iuran November jatuh tempo tanggal 10. Mohon dibayar melalui aplikasi.",
    publishedAt: "2026-11-02 08:00:00"
  }
];
let activities = [
  { title: "Pembayaran November telah diverifikasi", detail: "Tagihan TGH/2026/11/0001 · Rp 50.000", actor: "Dewi Lestari", createdAt: "2026-11-03 09:30:00" },
  { title: "Pengajuan surat pengantar diterima", detail: "Andi Wijaya · 7 November 2026", actor: "Hendra Gunawan", createdAt: "2026-11-07 09:00:00" },
  { title: "1 pembayaran menunggu verifikasi", detail: "Transfer · Rp 55.000", actor: "Agus Pratama", createdAt: "2026-11-07 21:10:00" }
];
let notifications = [
  { title: "Pembayaran perlu diverifikasi", message: "Ada 1 pembayaran menunggu verifikasi.", type: "pembayaran", readAt: null, createdAt: "2026-11-07 21:10:00" },
  { title: "Kerja bakti lingkungan", message: "Minggu, 15 November · Taman RW 05", type: "pengumuman", readAt: null, createdAt: "2026-11-05 08:00:00" }
];
let unreadNotificationCount = notifications.length;
let isConnectedToApi = false;
let cashFlowRows = [];
let cashFlowLoaded = false;
let cashFlowLoading = false;
let cashFlowError = "";

const appShell = document.querySelector("#app-shell");
const loginScreen = document.querySelector("#login-screen");
const navigation = document.querySelector("#main-navigation");
const pageContent = document.querySelector("#page-content");
const globalSearch = document.querySelector("#global-search");
const toast = document.querySelector("#toast");
let activePage = "home";
let activeFeature = null;
let featureRows = [];
let featureLoading = false;
let featureError = "";
let featureRequestId = 0;
let toastTimeout;

function showAppDialog({ title, message, inputLabel = "", inputValue = "", confirmLabel = "OK", cancelLabel = "Batal", prompt = false }) {
  const dialog = document.querySelector("#app-dialog");
  const inputWrap = document.querySelector("#app-dialog-input-wrap");
  const input = document.querySelector("#app-dialog-input");
  const confirm = document.querySelector("#app-dialog-confirm");
  const cancel = document.querySelector("#app-dialog-cancel");
  document.querySelector("#app-dialog-title").textContent = title;
  document.querySelector("#app-dialog-message").textContent = message;
  document.querySelector("#app-dialog-input-label").textContent = inputLabel;
  inputWrap.hidden = !prompt;
  input.value = inputValue;
  confirm.textContent = confirmLabel;
  cancel.textContent = cancelLabel;
  cancel.hidden = !prompt && cancelLabel === "";

  return new Promise((resolve) => {
    const finish = (value) => {
      confirm.removeEventListener("click", onConfirm);
      cancel.removeEventListener("click", onCancel);
      dialog.close();
      resolve(value);
    };
    const onConfirm = () => finish(prompt ? input.value : true);
    const onCancel = () => finish(prompt ? null : false);
    confirm.addEventListener("click", onConfirm);
    cancel.addEventListener("click", onCancel);
    dialog.addEventListener("close", () => finish(prompt ? null : false), { once: true });
    dialog.showModal();
    if (prompt) input.focus();
  });
}

function showAppConfirm(message, title = "Konfirmasi") {
  return showAppDialog({ title, message, confirmLabel: "Ya", cancelLabel: "Tidak" });
}

function showAppPrompt(message, title = "Masukkan nilai", inputValue = "", inputLabel = "Nilai") {
  return showAppDialog({ title, message, inputLabel, inputValue, confirmLabel: "Simpan", prompt: true });
}

function operationOrganizationId(form, resourceName) {
  if (currentUser.organizationId !== null && currentUser.organizationId !== undefined) {
    return Number(currentUser.organizationId);
  }
  const explicitOrganizationId = form.elements.organizationId?.value;
  if (explicitOrganizationId) {
    return Number(explicitOrganizationId);
  }
  const resourceOption = form.elements[resourceName]?.selectedOptions[0];
  return resourceOption?.dataset.organizationId
    ? Number(resourceOption.dataset.organizationId)
    : null;
}

async function reloadNotifications() {
  const response = await window.RtrwApi.request("/notifications?limit=5");
  notifications = response.items;
  unreadNotificationCount = response.unreadCount;
  renderNotifications();
}

const featureEndpoints = {
  reports: ["dashboard/summary", "dashboard/summary"],
  residents: ["resources/warga", "resources/keluarga", "resources/mutasi"],
  finance: [
    "resources/kategori-iuran", "resources/tagihan", "resources/pembayaran",
    "resources/pembayaran", "resources/pembayaran", "resources/transaksi-kas",
    "resources/tagihan", "resources/aturan-iuran"
  ],
  letters: ["resources/jenis-surat", "resources/pengajuan-surat"],
  services: ["resources/survei"],
  communications: ["announcements?limit=50", "resources/notifications"],
  activities: ["resources/kegiatan"],
  safety: ["resources/pengaduan", "resources/kontak-darurat"],
  access: ["resources/pengguna", "registrations/pending", "resources/peran"],
  "account-security": ["resources/audit-log", "resources/sesi"],
  platform: ["resources/wilayah", "resources/cadangan-data"]
};

const resourcePermissions = {
  warga: { code: "warga.read", supportsRestrictedAccess: true },
  keluarga: { code: "keluarga.read", supportsRestrictedAccess: true },
  mutasi: { code: "mutasi_warga.read", supportsRestrictedAccess: true },
  "kategori-iuran": { code: "kategori_iuran.read", supportsRestrictedAccess: false },
  "aturan-iuran": { code: "kategori_iuran.read", supportsRestrictedAccess: false },
  "kategori-pengeluaran": { code: "laporan_keuangan.read", supportsRestrictedAccess: false },
  "periode-tagihan": { code: "tagihan.read", supportsRestrictedAccess: false },
  tagihan: { code: "tagihan.read", supportsRestrictedAccess: true },
  pembayaran: { code: "pembayaran.read", supportsRestrictedAccess: true },
  "transaksi-kas": { code: "laporan_keuangan.read", supportsRestrictedAccess: false },
  "jenis-surat": { code: "pengajuan_surat.create", supportsRestrictedAccess: false },
  "pengajuan-surat": { code: "pengajuan_surat.read", supportsRestrictedAccess: true },
  survei: { code: "warga.read", supportsRestrictedAccess: true },
  pengumuman: { code: "pengumuman.read", supportsRestrictedAccess: true },
  notifications: { code: null, supportsRestrictedAccess: true },
  kegiatan: { code: "kegiatan.read", supportsRestrictedAccess: false },
  pengaduan: { code: "pengaduan.read", supportsRestrictedAccess: true },
  "kontak-darurat": { code: "warga.read", supportsRestrictedAccess: true },
  pengguna: { code: "pengguna.read", supportsRestrictedAccess: false },
  peran: { code: "pengguna.read", supportsRestrictedAccess: false },
  "audit-log": { code: "laporan_aktivitas.read", supportsRestrictedAccess: false },
  wilayah: { code: "wilayah.read", supportsRestrictedAccess: false },
  organisasi: { code: "wilayah.read", supportsRestrictedAccess: false },
  pengaturan: { code: "pengaturan.read", supportsRestrictedAccess: false },
  "cadangan-data": { code: "pengaturan.read", supportsRestrictedAccess: false }
};

const exportableResources = [
  { id: "warga", label: "Data warga" },
  { id: "keluarga", label: "Data keluarga" },
  { id: "mutasi", label: "Riwayat mutasi warga" },
  { id: "kategori-iuran", label: "Kategori iuran" },
  { id: "aturan-iuran", label: "Aturan iuran" },
  { id: "kategori-pengeluaran", label: "Kategori pengeluaran", permission: "laporan_keuangan.read" },
  { id: "periode-tagihan", label: "Periode tagihan", permission: "tagihan.read" },
  { id: "tagihan", label: "Tagihan" },
  { id: "pembayaran", label: "Pembayaran" },
  { id: "transaksi-kas", label: "Transaksi kas" },
  { id: "jenis-surat", label: "Jenis surat" },
  { id: "pengajuan-surat", label: "Pengajuan surat" },
  { id: "survei", label: "Survei" },
  { id: "pengumuman", label: "Pengumuman" },
  { id: "kegiatan", label: "Kegiatan" },
  { id: "pengaduan", label: "Pengaduan" },
  { id: "kontak-darurat", label: "Kontak darurat" },
  { id: "pengguna", label: "Pengguna" },
  { id: "peran", label: "Daftar peran" },
  { id: "audit-log", label: "Riwayat aktivitas" },
  { id: "wilayah", label: "Data wilayah" },
  { id: "organisasi", label: "Daftar organisasi" },
  { id: "pengaturan", label: "Pengaturan" },
  { id: "cadangan-data", label: "Riwayat backup" }
];

function escapeHtml(value) {
  return String(value ?? "").replace(/[&<>"']/g, (character) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    "\"": "&quot;",
    "'": "&#39;"
  })[character]);
}

function formatRupiah(value) {
  if (value === null || value === undefined || !Number.isFinite(Number(value))) {
    return "—";
  }
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(Number(value));
}

function formatShortDate(value) {
  const match = String(value ?? "").match(/^(\d{4})-(\d{2})-(\d{2})/);
  if (!match) {
    return "Tanggal tidak tersedia";
  }
  const date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]), 12);
  return new Intl.DateTimeFormat("id-ID", { day: "numeric", month: "short" }).format(date);
}

function renderNotifications() {
  const unreadElement = document.querySelector("#notification-unread");
  const notificationButton = document.querySelector("#notification-toggle");
  const notificationDot = notificationButton.querySelector(".notification-dot");
  const itemsContainer = document.querySelector("#notification-items");

  unreadElement.textContent = `${unreadNotificationCount} baru`;
  notificationDot.hidden = unreadNotificationCount === 0;
  notificationButton.setAttribute(
    "aria-label",
    unreadNotificationCount > 0 ? `Notifikasi, ${unreadNotificationCount} belum dibaca` : "Notifikasi"
  );

  if (!notifications.length) {
    itemsContainer.innerHTML = '<p class="notification-empty">Belum ada notifikasi.</p>';
    return;
  }

  itemsContainer.innerHTML = `
    ${unreadNotificationCount ? '<button class="button button-outline" type="button" data-mark-all-notifications> Tandai semua dibaca</button>' : ""}
    ${notifications.map((notification) => `
      <article class="notification-item${notification.readAt ? "" : " unread"}">
        <span class="notification-icon ${notification.type === "pembayaran" ? "warning-icon" : "green-icon"}" aria-hidden="true">${notification.type === "pembayaran" ? "!" : "↗"}</span>
        <div>
          <strong>${escapeHtml(notification.title)}</strong>
          <p>${escapeHtml(notification.message)}</p>
          <time>${escapeHtml(formatShortDate(notification.createdAt))}</time>
          ${notification.readAt ? "" : `<button class="notification-read-button" type="button" data-mark-notification="${Number(notification.id)}">Tandai dibaca</button>`}
        </div>
      </article>
    `).join("")}
  `;
}

function renderAnnouncements() {
  if (!announcements.length) {
    return '<p class="empty-state">Belum ada pengumuman aktif.</p>';
  }

  return announcements.map((announcement) => {
    const date = formatShortDate(announcement.publishedAt).split(" ");
    return `
      <article class="announcement-item">
        <div class="announcement-date"><strong>${escapeHtml(date[0])}</strong><span>${escapeHtml(date[1] || "")}</span></div>
        <div class="announcement-copy"><h3>${escapeHtml(announcement.title)}</h3><p>${escapeHtml(announcement.body)}</p></div>
      </article>
    `;
  }).join("");
}

function renderActivities() {
  if (!activities.length) {
    return '<p class="empty-state">Belum ada aktivitas yang dapat ditampilkan.</p>';
  }

  return activities.map((activity, index) => `
    <div class="activity-item">
      <span class="activity-mark" aria-hidden="true">${index === 0 ? "✓" : "↗"}</span>
      <div class="activity-copy">
        <strong>${escapeHtml(activity.title)}</strong>
        <span>${escapeHtml(activity.detail || activity.actor || "Aktivitas lingkungan")} · ${escapeHtml(formatShortDate(activity.createdAt))}</span>
      </div>
    </div>
  `).join("");
}

function updateUserDisplay() {
  const userName = currentUser.name || "Pengguna";
  const userRegion = currentUser.region || "Semua wilayah";
  const organizationName = currentUser.organizationName || "Semua organisasi";

  document.querySelector("#profile-name").textContent = userName;
  document.querySelector("#profile-role").textContent = `${currentUser.role || "Pengguna"} · ${userRegion}`;
  document.querySelector("#profile-avatar").textContent = userName.trim().charAt(0).toLocaleUpperCase("id-ID");
  document.querySelector("#organization-name").textContent = organizationName;
  document.querySelector("#region-name").textContent = userRegion;
  document.querySelector("#connection-status").textContent = isConnectedToApi
    ? "Terhubung ke API · Data dari MySQL"
    : "Mode demo offline · Data contoh";
}

function renderNavigation() {
  const moduleLinks = getAccessibleModules().map((module) => `
    <button class="nav-link${activePage === module.id ? " active" : ""}" type="button" data-page="${module.id}"${activePage === module.id ? ' aria-current="page"' : ""}>
      <span class="nav-icon" aria-hidden="true">${module.short}</span>
      <span class="nav-label">${module.title}</span>
      <span class="nav-count">${getAccessibleFeatures(module).length}</span>
    </button>
  `).join("");

  navigation.innerHTML = `
    <p class="nav-section-label">Menu utama</p>
    <button class="nav-link${activePage === "home" ? " active" : ""}" type="button" data-page="home"${activePage === "home" ? ' aria-current="page"' : ""}>
      <span class="nav-icon" aria-hidden="true">B</span><span class="nav-label">Beranda</span>
    </button>
    <p class="nav-section-label">Modul</p>
    ${moduleLinks}
  `;
  document.querySelector("#account-settings-button").classList.toggle("active", activePage === "account");
}

function renderModuleCards(query = "") {
  const normalizedQuery = query.trim().toLocaleLowerCase("id-ID");
  const visibleModules = getAccessibleModules().filter((module) =>
    `${module.title} ${module.description} ${getAccessibleFeatures(module).map(({ feature }) => feature.title).join(" ")}`
      .toLocaleLowerCase("id-ID")
      .includes(normalizedQuery)
  );

  if (!visibleModules.length) {
    return '<div class="empty-state">Tidak ada modul yang cocok dengan pencarian Anda.</div>';
  }

  return visibleModules.map((module) => `
    <button class="module-card" type="button" data-page="${module.id}" aria-label="Buka modul ${module.title}">
      <span class="module-card-top">
        <span class="module-icon" aria-hidden="true">${module.short}</span>
        <span class="module-arrow" aria-hidden="true">↗</span>
      </span>
      <h3>${module.title}</h3>
      <p>${module.description}</p>
      <span class="module-card-bottom"><span>${getAccessibleFeatures(module).length} fitur</span><span>Buka modul</span></span>
    </button>
  `).join("");
}

function renderHome() {
  const query = globalSearch.value;
  const visibleModules = getAccessibleModules();
  const filteredModules = visibleModules.filter((module) =>
    `${module.title} ${module.description} ${getAccessibleFeatures(module).map(({ feature }) => feature.title).join(" ")}`
      .toLocaleLowerCase("id-ID")
      .includes(query.trim().toLocaleLowerCase("id-ID"))
  );
  const moduleContent = renderModuleCards(query);
  const featureCount = visibleModules.reduce((count, module) => count + getAccessibleFeatures(module).length, 0);
  const moduleDescription = query.trim()
    ? `${filteredModules.length} dari ${visibleModules.length} modul ditemukan.`
    : `Pilih menu untuk mulai mengelola lingkungan ${escapeHtml(currentUser.region || "Anda")}.`;
  const periodName = dashboardData?.currentPeriodName || "Periode berjalan";
  const cashNote = isConnectedToApi ? "Saldo berdasarkan transaksi kas" : "Akumulasi transaksi kas demo";
  const canViewAnnouncements = !isConnectedToApi || userCanUsePermission(currentUser, "pengumuman.read", true);
  const canViewActivities = !isConnectedToApi || userCanUsePermission(currentUser, "laporan_aktivitas.read");
  const lowerPanelCount = Number(canViewAnnouncements) + Number(canViewActivities);

  pageContent.innerHTML = `
    <section class="page-heading">
      <div>
        <p class="eyebrow">Ringkasan lingkungan</p>
        <h1>Selamat datang, ${escapeHtml((currentUser.name || "Pengguna").split(" ")[0])}!</h1>
        <p>${moduleDescription}</p>
      </div>
      <span class="heading-tag"><span class="demo-dot" aria-hidden="true"></span>${escapeHtml(dashboardData.organizationName)} · ${escapeHtml(dashboardData.region)}</span>
    </section>

    ${dashboardData?.summaryAvailable === false ? "" : `
    ${renderDashboardPeriodFilter("stats-period-filter")}
    <section class="stats-grid" aria-label="Ringkasan data lingkungan">
      <article class="stat-card">
        <div class="stat-card-top"><span class="stat-label">Warga terdaftar</span><span class="stat-icon" aria-hidden="true">W</span></div>
        <strong>${dashboardData.residents}</strong><small>Data aktif di lingkungan</small>
      </article>
      <article class="stat-card">
        <div class="stat-card-top"><span class="stat-label">Kepala keluarga</span><span class="stat-icon" aria-hidden="true">K</span></div>
        <strong>${dashboardData.families}</strong><small>Rumah tangga terdata</small>
      </article>
      <article class="stat-card warning">
        <div class="stat-card-top"><span class="stat-label">Tagihan belum lunas</span><span class="stat-icon" aria-hidden="true">!</span></div>
        <strong>${dashboardData.unpaidInvoices}</strong><small>${escapeHtml(periodName)}</small>
      </article>
      <article class="stat-card gold">
        <div class="stat-card-top"><span class="stat-label">Saldo kas lingkungan</span><span class="stat-icon" aria-hidden="true">Rp</span></div>
        <strong>${formatRupiah(dashboardData.cashBalance)}</strong><small>${cashNote}</small>
      </article>
    </section>
    `}

    <section aria-labelledby="modules-title">
      <div class="section-heading">
        <div><h2 id="modules-title">Jelajahi modul</h2><p>${isConnectedToApi ? "Modul yang tersedia sesuai izin peran Anda." : "Semua kebutuhan pengelolaan lingkungan dalam satu tempat."}</p></div>
        <span class="heading-tag">${visibleModules.length} modul · ${featureCount} fitur</span>
      </div>
      <div class="module-grid">${moduleContent}</div>
    </section>

    ${query.trim() || lowerPanelCount === 0 ? "" : `
      <section class="home-lower-grid${lowerPanelCount === 1 ? " single-panel" : ""}" aria-label="Informasi terbaru">
        ${canViewAnnouncements ? `
        <article class="panel">
          <div class="panel-heading"><div><h2>Informasi lingkungan</h2><p>Pengumuman terbaru dari pengurus</p></div><span class="heading-tag">${announcements.length} aktif</span></div>
          <div class="announcement-list">${renderAnnouncements()}</div>
        </article>
        ` : ""}
        ${canViewActivities ? `
        <article class="panel">
          <div class="panel-heading"><div><h2>Aktivitas terbaru</h2><p>Ringkasan dari log aktivitas</p></div></div>
          <div class="activity-list">${renderActivities()}</div>
        </article>
        ` : ""}
      </section>
    `}
  `;
}

function renderDashboardPeriodFilter(className = "") {
  const periods = Array.isArray(dashboardData.periods) ? dashboardData.periods : [];
  if (!isConnectedToApi || periods.length === 0) {
    return "";
  }

  const emptyLabel = dashboardData.currentPeriodName ? "Periode berjalan" : "Pilih periode";
  return `
    <label class="dashboard-period-filter ${className}">
      <span>Periode tagihan</span>
      <select data-dashboard-period-filter aria-label="Filter statistik berdasarkan periode tagihan"${dashboardPeriodLoading ? " disabled" : ""}>
        <option value=""${selectedDashboardPeriodId === "" ? " selected" : ""}>${emptyLabel}</option>
        ${periods.map((period) => `
          <option value="${period.id}"${String(period.id) === selectedDashboardPeriodId ? " selected" : ""}>${escapeHtml(period.name)}</option>
        `).join("")}
      </select>
      ${dashboardPeriodLoading ? '<small role="status">Memuat statistik...</small>' : ""}
    </label>
  `;
}

function dashboardSummaryRows(summary) {
  const { stats, period } = summary;
  const periodName = period.name || "Periode berjalan";
  return [
    { label: "Warga terdaftar", value: stats.residents },
    { label: "Kepala keluarga", value: stats.families },
    { label: `Tagihan belum lunas · ${periodName}`, value: period.unpaidInvoices },
    { label: "Saldo kas", value: stats.cashBalance === null ? "Tidak tersedia" : formatRupiah(stats.cashBalance) },
    { label: `Total tagihan · ${periodName}`, value: formatRupiah(period.billed) },
    { label: `Pembayaran terkumpul · ${periodName}`, value: formatRupiah(period.collected) },
    { label: `Keluarga lunas · ${periodName}`, value: period.paidFamilies },
    { label: `Menunggu verifikasi · ${periodName}`, value: period.pendingPayments }
  ];
}

async function changeDashboardPeriod(periodId) {
  const requestId = ++dashboardSummaryRequestId;
  const statisticsWorkspace = () => activePage === "reports"
    && activeFeature?.moduleId === "reports"
    && resourcePath(activeFeature.moduleId, activeFeature.featureIndex) === "dashboard/summary";
  selectedDashboardPeriodId = periodId;
  dashboardPeriodLoading = true;
  if (statisticsWorkspace()) {
    document.querySelectorAll("[data-dashboard-period-filter]").forEach((select) => {
      select.disabled = true;
    });
  } else {
    renderPage();
  }

  try {
    const query = periodId ? `?periodId=${encodeURIComponent(periodId)}` : "";
    const summary = await window.RtrwApi.request(`/dashboard/summary${query}`);
    if (requestId !== dashboardSummaryRequestId) {
      return;
    }

    dashboardData = {
      ...dashboardData,
      residents: summary.stats.residents,
      families: summary.stats.families,
      unpaidInvoices: summary.stats.unpaidInvoices,
      cashBalance: summary.stats.cashBalance,
      currentPeriodName: summary.period.name,
      periodId: summary.period.id,
      periods: summary.periods,
      collected: summary.period.collected,
      billed: summary.period.billed,
      paidFamilies: summary.period.paidFamilies,
      pendingPayments: summary.period.pendingPayments
    };
    selectedDashboardPeriodId = summary.period.id === null ? "" : String(summary.period.id);
    activities = summary.activities || [];
    if (statisticsWorkspace()) {
      featureRows = dashboardSummaryRows(summary);
      featureLoading = false;
      featureError = "";
      const module = modules.find((item) => item.id === activeFeature.moduleId);
      const feature = module?.features[activeFeature.featureIndex];
      const container = document.querySelector("#resource-data");
      if (module && feature && container) {
        container.innerHTML = renderWorkspaceData(module, feature, "dashboard/summary");
      }
    }
  } catch (error) {
    if (requestId === dashboardSummaryRequestId) {
      selectedDashboardPeriodId = dashboardData.periodId === null || dashboardData.periodId === undefined
        ? ""
        : String(dashboardData.periodId);
      showToast(error.message);
    }
  } finally {
    if (requestId === dashboardSummaryRequestId) {
      dashboardPeriodLoading = false;
      if (statisticsWorkspace()) {
        document.querySelectorAll("[data-dashboard-period-filter]").forEach((select) => {
          select.disabled = false;
          select.value = selectedDashboardPeriodId;
        });
        document.querySelectorAll(".dashboard-period-filter > small[role=status]").forEach((status) => status.remove());
      } else {
        renderPage();
      }
    }
  }
}

function renderFeatureCards(module, query = "") {
  const normalizedQuery = query.trim().toLocaleLowerCase("id-ID");
  const visibleFeatures = getAccessibleFeatures(module).filter(({ feature }) =>
    `${feature.title} ${feature.description} ${feature.tables.join(" ")}`
      .toLocaleLowerCase("id-ID")
      .includes(normalizedQuery)
  );

  if (!visibleFeatures.length) {
    return '<div class="empty-state">Tidak ada fitur dalam modul ini yang cocok dengan pencarian.</div>';
  }

  return visibleFeatures.map((feature, index) => `
    <button class="feature-card" type="button" data-feature-module="${module.id}" data-feature-index="${feature.index}" aria-label="Buka fitur ${feature.feature.title}">
      <span class="feature-icon" aria-hidden="true">${String(index + 1).padStart(2, "0")}</span>
      <h3>${feature.feature.title}</h3>
      <p>${feature.feature.description}</p>
      <span class="feature-card-footer"><span class="button button-secondary">Buka fitur</span><span class="feature-arrow" aria-hidden="true">→</span></span>
    </button>
  `).join("");
}

function renderReportPreview() {
  const maximum = Math.max(1, ...cashFlowRows.flatMap((row) => [Number(row.income) || 0, Number(row.expense) || 0]));
  const bars = cashFlowRows.map((row) => {
    const month = new Date(`${row.period}-01T12:00:00`);
    const label = new Intl.DateTimeFormat("id-ID", { month: "short" }).format(month);
    const incomeHeight = Math.round(((Number(row.income) || 0) / maximum) * 100);
    const expenseHeight = Math.round(((Number(row.expense) || 0) / maximum) * 100);
    return `
    <div class="chart-group" aria-label="${escapeHtml(label)}: pemasukan ${formatRupiah(row.income)}, pengeluaran ${formatRupiah(row.expense)}">
      <span class="chart-bar" style="height:${incomeHeight}%"></span>
      <span class="chart-bar expense" style="height:${expenseHeight}%"></span>
    </div>
  `;
  }).join("");
  const collected = Number(dashboardData.collected) || 0;
  const billed = Number(dashboardData.billed) || 0;
  const collectionRate = billed > 0 ? Math.min(100, Math.round((collected / billed) * 100)) : 0;
  const paidFamilies = Number(dashboardData.paidFamilies) || 0;
  const pendingPayments = Number(dashboardData.pendingPayments) || 0;
  const periodName = dashboardData.currentPeriodName || "Tidak ada periode aktif";

  return `
    <section class="dashboard-preview" aria-label="Ringkasan keuangan">
      <article class="panel chart-panel">
        <div class="panel-heading"><div><h2>Arus kas lingkungan</h2><p>Rekap enam bulan dari transaksi kas API</p></div><div class="chart-legend"><span><i class="legend-dot"></i>Masuk</span><span><i class="legend-dot expense"></i>Keluar</span></div></div>
        ${!isConnectedToApi
          ? '<p class="empty-state">Masuk melalui API untuk melihat arus kas.</p>'
          : !userCanUsePermission(currentUser, "laporan_keuangan.read")
            ? '<p class="empty-state">Arus kas agregat tidak tersedia untuk akses keuangan terbatas.</p>'
            : cashFlowLoading
              ? '<p class="empty-state" role="status">Memuat arus kas dari API...</p>'
              : cashFlowError
                ? `<p class="empty-state resource-error" role="alert">${escapeHtml(cashFlowError)}</p>`
                : `<div class="chart-area" role="img" aria-label="Arus kas enam bulan terakhir">${bars}</div>
                   <div class="chart-labels">${cashFlowRows.map((row) => `<span>${escapeHtml(new Intl.DateTimeFormat("id-ID", { month: "short" }).format(new Date(`${row.period}-01T12:00:00`)))}</span>`).join("")}</div>`}
      </article>
      <article class="panel collection-panel">
        <div class="panel-heading">
          <div><h2>Iuran</h2><p>Ringkasan periode tagihan</p></div>
          ${dashboardData.periods?.length
            ? renderDashboardPeriodFilter("collection-period-filter")
            : `<span class="heading-tag">${escapeHtml(periodName)}</span>`}
        </div>
        <div class="collection-content">
          <div class="collection-amount"><strong>${formatRupiah(collected)}</strong><span>dari ${formatRupiah(billed)}</span></div>
          <div class="progress-track" aria-label="${collectionRate} persen tagihan terkumpul"><span style="width:${collectionRate}%"></span></div>
          <div class="collection-foot"><span>${paidFamilies} dari ${dashboardData.families} keluarga lunas</span><span>${collectionRate}%</span></div>
          <div class="collection-separator"></div>
          <div class="collection-list">
            <div class="collection-row"><span>Tagihan belum lunas</span><strong>${dashboardData.unpaidInvoices} tagihan</strong></div>
            <div class="collection-row"><span>Menunggu verifikasi</span><strong>${pendingPayments} pembayaran</strong></div>
          </div>
        </div>
      </article>
    </section>
  `;
}

function renderModule(module) {
  const query = globalSearch.value;
  const accessibleFeatures = getAccessibleFeatures(module);
  const matchingFeatures = accessibleFeatures.filter(({ feature }) =>
    `${feature.title} ${feature.description} ${feature.tables.join(" ")}`
      .toLocaleLowerCase("id-ID")
      .includes(query.trim().toLocaleLowerCase("id-ID"))
  );
  const resultDescription = query.trim()
    ? `${matchingFeatures.length} dari ${accessibleFeatures.length} fitur cocok dengan pencarian.`
    : module.description;

  pageContent.innerHTML = `
    <section class="page-heading">
      <div><p class="eyebrow">${escapeHtml(currentUser.role)} · ${escapeHtml(currentUser.region)}</p><h1>${module.title}</h1><p>${resultDescription}</p></div>
      <span class="heading-tag"><span class="demo-dot" aria-hidden="true"></span>${accessibleFeatures.length} fitur tersedia</span>
    </section>
    ${module.id === "reports" && !query.trim() ? renderReportPreview() : ""}
    <section aria-label="Daftar fitur ${module.title}">
      <div class="section-heading"><div><h2>Fitur modul</h2><p>Pilih fitur untuk membuka ruang kerja dan data terkait.</p></div></div>
      <div class="feature-grid">${renderFeatureCards(module, query)}</div>
    </section>
  `;

  if (module.id === "reports" && !cashFlowLoaded && !cashFlowLoading
    && isConnectedToApi && userCanUsePermission(currentUser, "laporan_keuangan.read")) {
    cashFlowLoading = true;
    void window.RtrwApi.request("/reports/cash-flow")
      .then((response) => {
        cashFlowRows = Array.isArray(response.items) ? response.items : [];
      })
      .catch((error) => {
        cashFlowError = error.message;
      })
      .finally(() => {
        cashFlowLoaded = true;
        cashFlowLoading = false;
        if (activePage === "reports" && !activeFeature) {
          renderPage();
        }
      });
  }
}

function renderAccountSettings() {
  pageContent.innerHTML = `
    <section class="page-heading">
      <div><p class="eyebrow">Pengaturan pribadi</p><h1>Akun saya</h1><p>Perbarui profil dan keamanan akun. Peran hanya dapat ditetapkan oleh pengurus.</p></div>
      <span class="heading-tag">${escapeHtml(currentUser.role || "Pengguna")}</span>
    </section>
    <section class="account-settings-grid">
      <article class="panel account-panel">
        <div class="panel-heading"><div><h2>Profil</h2><p>Informasi kontak untuk akun RT/RW.</p></div></div>
        <form id="profile-form" class="account-form">
          <label for="profile-name-input">Nama lengkap</label>
          <input id="profile-name-input" name="name" type="text" maxlength="150" value="${escapeHtml(currentUser.name || "")}" required>
          <label for="profile-email-input">Email</label>
          <input id="profile-email-input" name="email" type="email" maxlength="150" value="${escapeHtml(currentUser.email || "")}">
          <label for="profile-phone-input">Nomor telepon</label>
          <input id="profile-phone-input" name="phone" type="tel" maxlength="20" value="${escapeHtml(currentUser.phone || "")}">
          <button class="button button-primary" type="submit">Simpan profil</button>
        </form>
      </article>
      <article class="panel account-panel">
        <div class="panel-heading"><div><h2>Ganti kata sandi</h2><p>Gunakan minimal 8 karakter.</p></div></div>
        <form id="password-form" class="account-form">
          <label for="current-password">Kata sandi saat ini</label>
          <input id="current-password" name="currentPassword" type="password" autocomplete="current-password" required>
          <label for="new-password">Kata sandi baru</label>
          <input id="new-password" name="newPassword" type="password" autocomplete="new-password" minlength="8" required>
          <label for="confirm-password">Ulangi kata sandi baru</label>
          <input id="confirm-password" name="confirmPassword" type="password" autocomplete="new-password" minlength="8" required>
          <button class="button button-primary" type="submit">Perbarui kata sandi</button>
        </form>
      </article>
      <p class="account-role-note">Peran saat ini: <strong>${escapeHtml(currentUser.role || "Pengguna")}</strong>. Hubungi admin/RT/RW untuk perubahan peran; pendaftaran baru selalu dimulai sebagai Warga.</p>
    </section>
  `;
}

function xmlEscape(value) {
  return String(value ?? "")
    .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&apos;");
}

async function loadAllReportRows(resource) {
  const rows = [];
  let offset = 0;
  while (offset < 1000000) {
    const response = await window.RtrwApi.request(`/resources/${resource}?limit=100&offset=${offset}`);
    const pageRows = Array.isArray(response.items) ? response.items : [];
    rows.push(...pageRows);
    if (pageRows.length < 100) {
      return rows;
    }
    offset += pageRows.length;
  }
  throw new Error("Ekspor dihentikan karena jumlah data melewati batas aman.");
}

function reportWorkbookXml(sheets) {
  const worksheetXml = sheets.map(({ name, rows }) => {
    const columns = rows.length ? Object.keys(rows[0]) : ["Data"];
    const tableRows = [
      columns,
      ...rows.map((row) => columns.map((column) => row[column] ?? ""))
    ].map((values, rowIndex) => `
      <Row>${values.map((value, columnIndex) => {
        const column = columns[columnIndex];
        const numeric = rowIndex > 0
          && /(nominal|saldo|jumlah|total)/i.test(column)
          && /^-?\d+(?:\.\d+)?$/.test(String(value));
        return `<Cell><Data ss:Type="${numeric ? "Number" : "String"}">${xmlEscape(value)}</Data></Cell>`;
      }).join("")}</Row>`).join("");
    return `<Worksheet ss:Name="${name}"><Table>${tableRows}</Table></Worksheet>`;
  }).join("");

  return `<?xml version="1.0" encoding="UTF-8"?><?mso-application progid="Excel.Sheet"?>
    <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
      xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">${worksheetXml}</Workbook>`;
}

function reportPrintHtml(sheets) {
  const sections = sheets.map(({ name, rows }) => {
    const columns = rows.length ? Object.keys(rows[0]) : ["Data"];
    return `<section><h2>${escapeHtml(name)}</h2><table><thead><tr>${columns.map((column) => `<th>${escapeHtml(column.replace(/_/g, " "))}</th>`).join("")}</tr></thead><tbody>${rows.length
      ? rows.map((row) => `<tr>${columns.map((column) => `<td>${escapeHtml(row[column] ?? "—")}</td>`).join("")}</tr>`).join("")
      : `<tr><td colspan="${columns.length}">Tidak ada data</td></tr>`}</tbody></table></section>`;
  }).join("");
  return `<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan RT/RW</title>
    <style>body{font:12px Arial,sans-serif;color:#17231e;margin:24px}h1{font-size:20px}h2{font-size:15px;margin-top:24px}p{color:#53635b}table{width:100%;border-collapse:collapse;font-size:9px}th,td{border:1px solid #ccd5cf;padding:6px;text-align:left;overflow-wrap:anywhere}th{background:#edf2ef;text-transform:capitalize}@media print{body{margin:12mm}section{break-inside:avoid}h2{break-after:avoid}}</style>
    </head><body><h1>Laporan Sistem Informasi RT/RW</h1><p>${escapeHtml(currentUser.organizationName)} · ${escapeHtml(currentUser.region)} · ${new Date().toLocaleString("id-ID")}</p>${sections}</body></html>`;
}

async function exportReports(format) {
  try {
    showToast("Mengambil seluruh data laporan dari API...");
    const [cash, invoices, payments] = await Promise.all([
      loadAllReportRows("transaksi-kas"),
      loadAllReportRows("tagihan"),
      loadAllReportRows("pembayaran")
    ]);
    const sheets = [
      { name: "Kas", rows: cash },
      { name: "Tagihan", rows: invoices },
      { name: "Pembayaran", rows: payments }
    ];

    if (format === "excel") {
      const workbook = reportWorkbookXml(sheets);
      const blob = new Blob([workbook], { type: "application/vnd.ms-excel;charset=utf-8" });
      const downloadUrl = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = downloadUrl;
      link.download = `laporan-rtrw-${new Date().toISOString().slice(0, 10)}.xls`;
      document.body.append(link);
      link.click();
      link.remove();
      window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
      showToast("File Excel berhasil diunduh.");
      return;
    }

    const blob = new Blob([reportPrintHtml(sheets)], { type: "text/html;charset=utf-8" });
    saveBlob(blob, `laporan-rtrw-${new Date().toISOString().slice(0, 10)}.html`);
    showToast("Laporan siap dibuka dan dicetak sebagai PDF.");
  } catch (error) {
    showToast(error.message);
  }
}

function resourcePath(moduleId, featureIndex) {
  const endpoints = featureEndpoints[moduleId];
  return endpoints ? endpoints[featureIndex] : null;
}

function userHasPermission(user, permission) {
  return user?.roleCode === "super_admin"
    || (Array.isArray(user?.permissions) && user.permissions.includes(permission));
}

function userCanUsePermission(user, permission, supportsRestrictedAccess = false) {
  if (!userHasPermission(user, permission)) {
    return false;
  }
  if (user?.roleCode === "super_admin" || supportsRestrictedAccess) {
    return true;
  }
  return !Array.isArray(user?.restrictedPermissions)
    || !user.restrictedPermissions.includes(permission);
}

function featureRequiredPermissions(moduleId, featureIndex) {
  const endpoint = resourcePath(moduleId, featureIndex);
  if (!endpoint) {
    return null;
  }

  const route = endpoint.split("?")[0];
  if (route === "dashboard/summary") {
    return [
      { code: "warga.read", supportsRestrictedAccess: true },
      { code: "laporan_keuangan.read", supportsRestrictedAccess: true }
    ];
  }
  if (route === "announcements") {
    return [{ code: "pengumuman.read", supportsRestrictedAccess: true }];
  }
  if (route === "notifications") {
    return [];
  }
  if (route === "resources/sesi") {
    return [];
  }
  if (route === "registrations/pending") {
    return [];
  }

  const resourceMatch = route.match(/^resources\/([a-z-]+)$/);
  if (!resourceMatch || !Object.prototype.hasOwnProperty.call(resourcePermissions, resourceMatch[1])) {
    return null;
  }
  if (resourceMatch[1] === "notifications") {
    return [];
  }
  return [resourcePermissions[resourceMatch[1]]];
}

function canAccessFeature(moduleId, featureIndex) {
  if (!isConnectedToApi) {
    return true;
  }

  if (resourcePath(moduleId, featureIndex) === "registrations/pending") {
    return ["super_admin", "admin_rw", "ketua_rw", "ketua_rt"].includes(currentUser.roleCode);
  }

  const requiredPermissions = featureRequiredPermissions(moduleId, featureIndex);
  return requiredPermissions !== null
    && requiredPermissions.every(({ code, supportsRestrictedAccess }) =>
      userCanUsePermission(currentUser, code, supportsRestrictedAccess)
    );
}

function getAccessibleFeatures(module) {
  return module.features.reduce((features, feature, index) => {
    if (canAccessFeature(module.id, index)) {
      features.push({ feature, index });
    }
    return features;
  }, []);
}

function getAccessibleModules() {
  return modules.filter((module) => getAccessibleFeatures(module).length > 0);
}

function renderWorkspaceData(module, feature, endpoint) {
  if (featureLoading) {
    return '<div class="empty-state" role="status">Memuat data dari API...</div>';
  }
  if (featureError) {
    return `<div class="empty-state resource-error" role="alert">${escapeHtml(featureError)}</div>`;
  }
  if (!isConnectedToApi) {
    return '<div class="empty-state">Masuk melalui API untuk memuat data lingkungan. Mode demo tidak mengubah atau menyimpan data.</div>';
  }
  if (!featureRows.length) {
    return '<div class="empty-state">Belum ada data untuk fitur ini.</div>';
  }

  const query = (document.querySelector("#resource-search")?.value || "").trim().toLocaleLowerCase("id-ID");
  const filteredRows = featureRows.filter((row) =>
    Object.values(row).some((value) => String(value ?? "").toLocaleLowerCase("id-ID").includes(query))
  );
  if (!filteredRows.length) {
    return '<div class="empty-state">Tidak ada data yang cocok dengan pencarian.</div>';
  }

  if (endpoint === "dashboard/summary") {
    return `
      <div class="resource-stat-grid">
        ${filteredRows.map((row) => `
          <article class="resource-stat">
            <span>${escapeHtml(row.label)}</span>
            <strong>${escapeHtml(row.value)}</strong>
          </article>
        `).join("")}
      </div>
    `;
  }

  const internalColumns = new Set(["id_organisasi", "id_rw", "id_rt", "id_peran", "kode_peran"]);
  const columns = Object.keys(filteredRows[0]).filter((column) => !internalColumns.has(column)).slice(0, 7);
  const canApproveLetters = endpoint === "resources/pengajuan-surat"
    && userHasPermission(currentUser, "pengajuan_surat.approve");
  const canApproveMutations = endpoint === "resources/mutasi"
    && userHasPermission(currentUser, "mutasi_warga.approve");
  const canApproveRtStage = ["super_admin", "ketua_rt"].includes(currentUser.roleCode);
  const canApproveRwStage = ["super_admin", "admin_rw", "ketua_rw"].includes(currentUser.roleCode);
  const canDecideComplaints = endpoint === "resources/pengaduan"
    && userHasPermission(currentUser, "pengaduan.update");
  const canRsvpActivities = endpoint === "resources/kegiatan"
    && Boolean(currentUser.residentId)
    && userHasPermission(currentUser, "kegiatan.read");
  const canAnswerSurveys = endpoint === "resources/survei"
    && Boolean(currentUser.residentId)
    && userHasPermission(currentUser, "warga.read");
  const canMarkNotifications = endpoint === "resources/notifications";
  const canManageResidents = endpoint === "resources/warga"
    && (userCanUsePermission(currentUser, "warga.update", true)
      || userCanUsePermission(currentUser, "warga.delete", true));
  const canManageFamilies = endpoint === "resources/keluarga"
    && (userCanUsePermission(currentUser, "keluarga.update", true)
      || userCanUsePermission(currentUser, "keluarga.delete", true));
  const canCancelInvoices = endpoint === "resources/tagihan"
    && userCanUsePermission(currentUser, "tagihan.delete", true);
  const canDeactivateFeeCategories = endpoint === "resources/kategori-iuran"
    && userCanUsePermission(currentUser, "kategori_iuran.delete", true);
  const canDeactivateFeeRules = endpoint === "resources/aturan-iuran"
    && userCanUsePermission(currentUser, "kategori_iuran.delete", true);
  const canUpdateFeeCategories = endpoint === "resources/kategori-iuran"
    && userCanUsePermission(currentUser, "kategori_iuran.update", true);
  const canUpdateFeeRules = endpoint === "resources/aturan-iuran"
    && userCanUsePermission(currentUser, "kategori_iuran.update", true);
  const canManageAnnouncements = endpoint === "announcements?limit=50"
    && (userCanUsePermission(currentUser, "pengumuman.update", true)
      || userCanUsePermission(currentUser, "pengumuman.delete", true));
  const canManageActivities = endpoint === "resources/kegiatan"
    && (userCanUsePermission(currentUser, "kegiatan.update", true)
      || userCanUsePermission(currentUser, "kegiatan.delete", true));
  const canDecidePayments = endpoint === "resources/pembayaran"
    && userHasPermission(currentUser, "pembayaran.update");
  const canGetPaymentReceipts = endpoint === "resources/pembayaran"
    && userCanUsePermission(currentUser, "pembayaran.read", true);
  const canApproveRegistrations = endpoint === "registrations/pending";
  const canRevokeSessions = endpoint === "resources/sesi";
  return `
    <div class="resource-table-wrap">
      <table class="resource-table">
        <thead><tr>${columns.map((column) => `<th scope="col">${escapeHtml(column.replace(/_/g, " "))}</th>`).join("")}${canApproveLetters || canApproveMutations || canDecideComplaints || canRsvpActivities || canAnswerSurveys || canMarkNotifications || canManageResidents || canManageFamilies || canCancelInvoices || canDeactivateFeeCategories || canDeactivateFeeRules || canUpdateFeeCategories || canUpdateFeeRules || canManageAnnouncements || canManageActivities || canApproveRegistrations || canDecidePayments || canGetPaymentReceipts || canRevokeSessions ? "<th scope=\"col\">Tindakan</th>" : ""}</tr></thead>
        <tbody>
          ${filteredRows.map((row) => `
            <tr>
              ${columns.map((column) => `<td>${escapeHtml(row[column] === null || row[column] === "" ? "—" : row[column])}</td>`).join("")}
              ${canApproveLetters ? `<td>${row.status === "diajukan" && canApproveRtStage || row.status === "diproses" && canApproveRwStage ? `<button class="button button-secondary table-action" type="button" data-letter-decision="setuju" data-letter-id="${Number(row.id)}">${row.status === "diajukan" ? "Setujui & teruskan ke RW" : "Setujui & terbitkan"}</button> <button class="button button-outline table-action" type="button" data-letter-decision="tolak" data-letter-id="${Number(row.id)}">Tolak</button>` : "—"}</td>` : ""}
              ${canApproveMutations ? `<td>${row.status_persetujuan === "menunggu_rt" && canApproveRtStage || row.status_persetujuan === "menunggu_rw" && canApproveRwStage ? `<button class="button button-secondary table-action" type="button" data-mutation-decision="setuju" data-mutation-id="${Number(row.id)}" data-mutation-organization="${Number(row.id_organisasi)}">${row.status_persetujuan === "menunggu_rt" ? "Setujui & teruskan ke RW" : "Setujui"}</button> <button class="button button-outline table-action" type="button" data-mutation-decision="tolak" data-mutation-id="${Number(row.id)}" data-mutation-organization="${Number(row.id_organisasi)}">Tolak</button>` : "—"}</td>` : ""}
              ${canDecideComplaints ? `<td>${row.status === "baru" && canApproveRtStage || row.status === "menunggu_rw" && canApproveRwStage ? `<button class="button button-secondary table-action" type="button" data-complaint-status="setuju" data-complaint-id="${Number(row.id)}" data-complaint-organization="${Number(row.id_organisasi)}">${row.status === "baru" ? "Setujui & teruskan ke RW" : "Setujui untuk diproses"}</button> <button class="button button-outline table-action" type="button" data-complaint-status="tolak" data-complaint-id="${Number(row.id)}" data-complaint-organization="${Number(row.id_organisasi)}">Tolak</button>` : row.status === "diproses" ? `<button class="button button-secondary table-action" type="button" data-complaint-status="selesai" data-complaint-id="${Number(row.id)}" data-complaint-organization="${Number(row.id_organisasi)}">Selesaikan</button> <button class="button button-outline table-action" type="button" data-complaint-status="ditolak" data-complaint-id="${Number(row.id)}" data-complaint-organization="${Number(row.id_organisasi)}">Tolak</button>` : "—"}</td>` : ""}
              ${canRsvpActivities ? `<td><button class="button button-secondary table-action" type="button" data-activity-attendance="akan_hadir" data-activity-id="${Number(row.id)}" data-activity-organization="${Number(row.id_organisasi)}">${row.status_kehadiran === "akan_hadir" ? "✓ Hadir" : "Saya hadir"}</button> <button class="button button-outline table-action" type="button" data-activity-attendance="tidak_hadir" data-activity-id="${Number(row.id)}" data-activity-organization="${Number(row.id_organisasi)}">${row.status_kehadiran === "tidak_hadir" ? "✓ Tidak hadir" : "Tidak hadir"}</button></td>` : ""}
              ${canAnswerSurveys ? `<td>${new Date(String(row.berakhir_pada).replace(" ", "T")) >= new Date() && new Date(String(row.dimulai_pada).replace(" ", "T")) <= new Date() ? `<button class="button button-primary table-action" type="button" data-survey-answer="${Number(row.id)}" data-survey-organization="${Number(row.id_organisasi)}">Isi / ubah jawaban</button>` : "Survei ditutup"}</td>` : ""}
              ${canMarkNotifications ? `<td>${row.read_at ? "Sudah dibaca" : `<button class="button button-outline table-action" type="button" data-mark-notification="${Number(row.id)}">Tandai dibaca</button>`}</td>` : ""}
              ${canManageResidents ? `<td>${userCanUsePermission(currentUser, "warga.update", true) ? `<button class="button button-outline table-action" type="button" data-edit-resident="${Number(row.id)}" data-resident-name="${escapeHtml(row.nama)}" data-resident-phone="${escapeHtml(row.telepon || "")}" data-resident-organization="${Number(row.id_organisasi)}">Ubah</button>` : ""} ${userCanUsePermission(currentUser, "warga.delete", true) ? `<button class="button button-outline table-action" type="button" data-delete-resident="${Number(row.id)}" data-resident-organization="${Number(row.id_organisasi)}">Arsipkan</button>` : ""}</td>` : ""}
              ${canManageFamilies ? `<td>${userCanUsePermission(currentUser, "keluarga.update", true) ? `<button class="button button-outline table-action" type="button" data-edit-family="${Number(row.id)}" data-family-organization="${Number(row.id_organisasi)}" data-family-rt="${Number(row.id_rt)}" data-family-address="${escapeHtml(row.alamat)}" data-family-house-number="${escapeHtml(row.nomor_rumah || "")}" data-family-kelurahan="${escapeHtml(row.kelurahan || "")}" data-family-kecamatan="${escapeHtml(row.kecamatan || "")}" data-family-city="${escapeHtml(row.kota || "")}" data-family-postal-code="${escapeHtml(row.kode_pos || "")}" data-family-housing-type="${escapeHtml(row.jenis_hunian)}">Ubah</button>` : ""} ${userCanUsePermission(currentUser, "keluarga.delete", true) ? `<button class="button button-outline table-action" type="button" data-delete-family="${Number(row.id)}" data-family-organization="${Number(row.id_organisasi)}">Hapus</button>` : ""}</td>` : ""}
              ${canCancelInvoices ? `<td>${row.status !== "batal" ? `<button class="button button-outline table-action" type="button" data-cancel-invoice="${Number(row.id)}" data-invoice-organization="${Number(row.id_organisasi)}">Batalkan</button>` : "—"}</td>` : ""}
              ${canDeactivateFeeCategories || canUpdateFeeCategories ? `<td>${canUpdateFeeCategories ? `<button class="button button-outline table-action" type="button" data-edit-fee-category="${Number(row.id)}" data-category-organization="${Number(row.id_organisasi)}" data-category-name="${escapeHtml(row.nama)}" data-category-type="${escapeHtml(row.jenis_iuran)}" data-category-description="${escapeHtml(row.deskripsi || "")}">Ubah</button>` : ""} ${canDeactivateFeeCategories ? Number(row.aktif) ? `<button class="button button-outline table-action" type="button" data-deactivate-category="${Number(row.id)}" data-category-organization="${Number(row.id_organisasi)}">Nonaktifkan</button>` : "Nonaktif" : ""}</td>` : ""}
              ${canDeactivateFeeRules || canUpdateFeeRules ? `<td>${canUpdateFeeRules && Number(row.aktif) ? `<button class="button button-outline table-action" type="button" data-edit-fee-rule="${Number(row.id)}" data-fee-rule-organization="${Number(row.id_organisasi)}" data-fee-rule-amount="${escapeHtml(row.nominal)}" data-fee-rule-due-day="${Number(row.hari_jatuh_tempo)}">Ubah tarif</button>` : ""} ${canDeactivateFeeRules && Number(row.aktif) ? `<button class="button button-outline table-action" type="button" data-deactivate-fee-rule="${Number(row.id)}" data-fee-rule-organization="${Number(row.id_organisasi)}">Nonaktifkan</button>` : canDeactivateFeeRules ? "Nonaktif" : ""}</td>` : ""}
              ${canManageAnnouncements ? `<td>${userCanUsePermission(currentUser, "pengumuman.update", true) && (!currentUser.restrictedPermissions?.includes("pengumuman.update") || Number(row.rtId) === Number(currentUser.rtId)) ? `<button class="button button-outline table-action" type="button" data-edit-announcement="${Number(row.id)}" data-announcement-organization="${Number(row.organizationId)}" data-announcement-rt="${Number(row.rtId) || ""}" data-announcement-title="${escapeHtml(row.title)}" data-announcement-body="${escapeHtml(row.body)}" data-announcement-publish="${escapeHtml(row.publishedAt || "")}" data-announcement-expires="${escapeHtml(row.expiresAt || "")}">Ubah</button>` : ""} ${userCanUsePermission(currentUser, "pengumuman.delete", true) && (!currentUser.restrictedPermissions?.includes("pengumuman.delete") || Number(row.rtId) === Number(currentUser.rtId)) ? `<button class="button button-outline table-action" type="button" data-delete-announcement="${Number(row.id)}" data-announcement-organization="${Number(row.organizationId)}">Hapus</button>` : ""}</td>` : ""}
              ${canManageActivities ? `<td>${userCanUsePermission(currentUser, "kegiatan.update", true) && (!currentUser.restrictedPermissions?.includes("kegiatan.update") || Number(row.id_rt) === Number(currentUser.rtId)) ? `<button class="button button-outline table-action" type="button" data-edit-activity="${Number(row.id)}" data-activity-organization="${Number(row.id_organisasi)}" data-activity-rt="${Number(row.id_rt) || ""}" data-activity-title="${escapeHtml(row.judul)}" data-activity-description="${escapeHtml(row.deskripsi || "")}" data-activity-type="${escapeHtml(row.jenis)}" data-activity-start="${escapeHtml(row.mulai_pada || "")}" data-activity-end="${escapeHtml(row.selesai_pada || "")}" data-activity-location="${escapeHtml(row.lokasi || "")}">Ubah</button>` : ""} ${userCanUsePermission(currentUser, "kegiatan.delete", true) && (!currentUser.restrictedPermissions?.includes("kegiatan.delete") || Number(row.id_rt) === Number(currentUser.rtId)) ? `<button class="button button-outline table-action" type="button" data-delete-activity="${Number(row.id)}" data-activity-organization="${Number(row.id_organisasi)}">Hapus</button>` : ""}</td>` : ""}
              ${canDecidePayments || canGetPaymentReceipts ? `<td>${canDecidePayments && row.status === "menunggu_verifikasi" ? `<button class="button button-secondary table-action" type="button" data-payment-decision="setuju" data-payment-id="${Number(row.id)}">Verifikasi</button> <button class="button button-outline table-action" type="button" data-payment-decision="tolak" data-payment-id="${Number(row.id)}">Tolak</button>` : ""}${canGetPaymentReceipts && row.status === "terverifikasi" && Number(row.has_receipt) ? `<button class="button button-outline table-action" type="button" data-payment-receipt="${Number(row.id)}" data-payment-organization="${Number(row.id_organisasi)}">Kuitansi</button>` : ""}${(row.status !== "menunggu_verifikasi" || !canDecidePayments) && !(canGetPaymentReceipts && row.status === "terverifikasi" && Number(row.has_receipt)) ? "—" : ""}</td>` : ""}
              ${canApproveRegistrations ? `<td>${row.id_warga ? `<button class="button button-primary table-action" type="button" data-approve-registration="${Number(row.id)}">Setujui sebagai Warga</button>` : '<span class="muted">Data warga/telepon belum cocok</span>'} <button class="button button-outline table-action" type="button" data-reject-registration="${Number(row.id)}">Tolak</button></td>` : ""}
              ${canRevokeSessions ? `<td>${!row.dicabut_pada && !Number(row.sesi_saat_ini) ? `<button class="button button-outline table-action" type="button" data-revoke-session="${Number(row.id)}">Cabut sesi</button>` : Number(row.sesi_saat_ini) ? '<span class="muted">Sesi saat ini</span>' : '<span class="muted">Tidak aktif</span>'}</td>` : ""}
            </tr>
          `).join("")}
        </tbody>
      </table>
    </div>
  `;
}

function renderFeatureForms(moduleId, featureIndex) {
  const forms = [];
  const apiDisabled = !isConnectedToApi;
  const restrictedRtMissing = (permission) =>
    currentUser.restrictedPermissions?.includes(permission) && !currentUser.rtId;
  const showOrganizationSelector = currentUser.roleCode === "super_admin"
    && currentUser.organizationId === null;
  const organizationSelector = (id) => showOrganizationSelector ? `
    <label for="${id}">Organisasi</label>
    <select id="${id}" name="organizationId" data-form-resource="organisasi" required disabled>
      <option value="">Memuat organisasi...</option>
    </select>
  ` : "";

  if (moduleId === "services" && featureIndex === 0
    && ["super_admin", "admin_rw", "ketua_rw", "ketua_rt", "sekretaris"].includes(currentUser.roleCode)) {
    forms.push(`
      <form id="survey-create-form" class="workspace-form">
        <h3>Buat survei kepuasan warga</h3>
        ${organizationSelector("survey-organization")}
        <label for="survey-title">Judul survei</label>
        <input id="survey-title" name="title" maxlength="200" required>
        <label for="survey-description">Deskripsi</label>
        <textarea id="survey-description" name="description" maxlength="500" rows="3"></textarea>
        <div class="form-field-row">
          <div><label for="survey-starts">Mulai</label><input id="survey-starts" name="startsAt" type="datetime-local" required></div>
          <div><label for="survey-ends">Berakhir</label><input id="survey-ends" name="endsAt" type="datetime-local" required></div>
        </div>
        <label class="checkbox-label"><input id="survey-anonymous" name="anonymous" type="checkbox"> Survei anonim</label>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Terbitkan survei</button>
      </form>
    `);
  }

  if (moduleId === "access" && featureIndex === 2
    && userHasPermission(currentUser, "pengguna.update")) {
    forms.push(`
      <form id="user-assignment-form" class="workspace-form">
        <h3>Ubah peran dan wilayah akun</h3>
        <label for="assignment-user">Akun</label>
        <select id="assignment-user" name="userId" data-form-resource="pengguna" required disabled>
          <option value="">Memuat akun...</option>
        </select>
        <label for="assignment-role">Peran</label>
        <select id="assignment-role" name="roleId" data-form-resource="peran" required disabled>
          <option value="">Memuat peran...</option>
        </select>
        <label id="assignment-region-label" for="assignment-region">Organisasi dan wilayah</label>
        <select id="assignment-region" name="region" data-form-resource="wilayah" required disabled>
          <option value="">Memuat wilayah...</option>
        </select>
        <p class="form-help">Perubahan berlaku pada permintaan berikutnya. Admin RW tidak dapat menetapkan peran Super Admin atau Admin RW.</p>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan penugasan</button>
      </form>
    `);
  }

  if (moduleId === "residents" && featureIndex === 0
    && userHasPermission(currentUser, "warga.create")) {
    forms.push(`
      <form id="resident-create-form" class="workspace-form">
        <h3>Tambah data warga</h3>
        ${organizationSelector("resident-organization")}
        <label for="resident-family-number">Nomor KK</label>
        <input id="resident-family-number" name="familyNumber" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" placeholder="16 digit Nomor KK" required>
        <p class="form-help">Nomor KK harus terdaftar pada data keluarga di wilayah yang dapat Anda akses.</p>
        <label for="resident-nik">NIK</label>
        <input id="resident-nik" name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" placeholder="16 digit NIK" required>
        <label for="resident-name">Nama lengkap</label>
        <input id="resident-name" name="name" maxlength="150" required>
        <div class="form-field-row">
          <div><label for="resident-sex">Jenis kelamin</label>
            <select id="resident-sex" name="sex" required><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
          </div>
          <div><label for="resident-relationship">Hubungan keluarga</label>
            <select id="resident-relationship" name="relationship" required>
              <option value="kepala_keluarga">Kepala keluarga</option><option value="suami">Suami</option>
              <option value="istri">Istri</option><option value="anak">Anak</option>
              <option value="orang_tua">Orang tua</option><option value="famili_lain">Famili lain</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
        </div>
        <div class="form-field-row">
          <div><label for="resident-birth-place">Tempat lahir</label><input id="resident-birth-place" name="birthPlace" maxlength="100"></div>
          <div><label for="resident-birth-date">Tanggal lahir</label><input id="resident-birth-date" name="birthDate" type="date"></div>
        </div>
        <div class="form-field-row">
          <div><label for="resident-occupation">Pekerjaan</label><input id="resident-occupation" name="occupation" maxlength="100"></div>
          <div><label for="resident-phone">Nomor telepon</label><input id="resident-phone" name="phone" type="tel" maxlength="20"></div>
        </div>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan data warga</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menyimpan data.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "residents" && featureIndex === 1
    && userHasPermission(currentUser, "keluarga.create")) {
    const canChooseRt = userCanUsePermission(currentUser, "wilayah.read");
    const fixedRtField = currentUser.rtId
      ? `<input type="hidden" name="rtId" value="${Number(currentUser.rtId)}"><p class="form-help">Wilayah: RT ${escapeHtml(currentUser.rtNumber || "")} · RW ${escapeHtml(currentUser.rwNumber || "")}</p>`
      : "";
    forms.push(`
      <form id="family-create-form" class="workspace-form">
        <h3>Tambah data keluarga</h3>
        ${canChooseRt ? `
          <label for="family-rw">RW</label>
          <select id="family-rw" name="rwId" required disabled><option value="">Memuat wilayah...</option></select>
          <label for="family-rt">RT</label>
          <select id="family-rt" name="rtId" required disabled><option value="">Pilih RW terlebih dahulu</option></select>
        ` : fixedRtField || '<p class="registration-note">Akun belum memiliki akses ke pilihan wilayah RT.</p>'}
        <label for="family-number">Nomor KK</label>
        <input id="family-number" name="familyNumber" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" required>
        <label for="family-address">Nama jalan/gang</label>
        <input id="family-address" name="address" maxlength="255" required>
        <label for="family-house-number">Nomor rumah</label>
        <input id="family-house-number" name="houseNumber" maxlength="20">
        <label for="family-kelurahan">Kelurahan/desa</label>
        <input id="family-kelurahan" name="kelurahan" maxlength="100">
        <label for="family-kecamatan">Kecamatan</label>
        <input id="family-kecamatan" name="kecamatan" maxlength="100">
        <label for="family-city">Kota/kabupaten</label>
        <input id="family-city" name="city" maxlength="100">
        <label for="family-postal-code">Kode pos</label>
        <input id="family-postal-code" name="postalCode" inputmode="numeric" maxlength="10">
        <label for="family-housing-type">Jenis hunian</label>
        <select id="family-housing-type" name="housingType" required>
          <option value="milik_sendiri">Milik sendiri</option><option value="kontrak">Kontrak</option>
          <option value="kos">Kos</option><option value="kosong">Kosong</option>
        </select>
        <button class="button button-primary" type="submit"${apiDisabled || (!canChooseRt && !currentUser.rtId) ? " disabled" : ""}>Simpan data keluarga</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menyimpan data.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "platform" && featureIndex === 0
    && userCanUsePermission(currentUser, "wilayah.create")
    && ["super_admin", "admin_rw"].includes(currentUser.roleCode)) {
    forms.push(`
      <form id="rw-create-form" class="workspace-form">
        <h3>Tambah RW</h3>
        ${organizationSelector("rw-organization")}
        <label for="rw-number">Nomor RW</label>
        <input id="rw-number" name="number" maxlength="5" required>
        <label for="rw-chair-name">Nama Ketua RW</label>
        <input id="rw-chair-name" name="chairName" maxlength="100">
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan RW</button>
      </form>
      <form id="rt-create-form" class="workspace-form">
        <h3>Tambah RT</h3>
        ${showOrganizationSelector ? organizationSelector("rt-organization") : ""}
        <label for="rt-rw">RW</label>
        <select id="rt-rw" name="rwId" data-form-resource="wilayah" required disabled><option value="">Memuat RW...</option></select>
        <label for="rt-number">Nomor RT</label>
        <input id="rt-number" name="number" maxlength="5" required>
        <label for="rt-chair-name">Nama Ketua RT</label>
        <input id="rt-chair-name" name="chairName" maxlength="100">
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan RT</button>
      </form>
    `);
  }

  if (moduleId === "residents" && featureIndex === 2
    && userHasPermission(currentUser, "mutasi_warga.create")) {
    forms.push(`
      <form id="resident-mutation-form" class="workspace-form">
        <h3>Catat mutasi warga</h3>
        ${organizationSelector("mutation-organization")}
        <label for="mutation-resident">Warga</label>
        <select id="mutation-resident" name="residentId" data-form-resource="warga" required disabled>
          <option value="">Memuat warga...</option>
        </select>
        <label for="mutation-type">Jenis mutasi</label>
        <select id="mutation-type" name="type" required>
          <option value="pindah_masuk">Pindah masuk</option><option value="pindah_keluar">Pindah keluar</option>
          <option value="lahir">Kelahiran</option><option value="meninggal">Meninggal</option>
          <option value="perubahan_status">Perubahan status</option>
        </select>
        <label for="mutation-date">Tanggal berlaku</label>
        <input id="mutation-date" name="effectiveDate" type="date" required>
        <label for="mutation-destination">Asal/tujuan</label>
        <input id="mutation-destination" name="originDestination" maxlength="255">
        <label for="mutation-note">Catatan</label>
        <textarea id="mutation-note" name="note" maxlength="500" rows="3"></textarea>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan mutasi</button>
      </form>
    `);
  }

  if (moduleId === "finance" && featureIndex === 1
    && userHasPermission(currentUser, "tagihan.create")) {
    forms.push(`
      <form id="billing-period-form" class="workspace-form">
        <h3>Buat dan terbitkan periode tagihan</h3>
        ${organizationSelector("billing-period-organization")}
        <label for="billing-period-name">Nama periode</label>
        <input id="billing-period-name" name="name" maxlength="50" required placeholder="Contoh: Oktober 2026">
        <div class="form-field-row">
          <div><label for="billing-period-start">Mulai</label><input id="billing-period-start" name="startDate" type="date" required></div>
          <div><label for="billing-period-end">Selesai</label><input id="billing-period-end" name="endDate" type="date" required></div>
        </div>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Terbitkan periode</button>
      </form>
      <form id="invoice-create-form" class="workspace-form">
        <h3>Buat tagihan iuran</h3>
        <label for="invoice-family">Keluarga</label>
        <select id="invoice-family" name="familyId" data-form-resource="keluarga" required disabled><option value="">Memuat daftar keluarga...</option></select>
        <label for="invoice-period">Periode tagihan</label>
        <select id="invoice-period" name="periodId" data-form-resource="periode-tagihan" required disabled><option value="">Memuat periode...</option></select>
        <label for="invoice-category">Kategori iuran</label>
        <select id="invoice-category" name="categoryId" data-form-resource="kategori-iuran" required disabled><option value="">Memuat kategori...</option></select>
        <label for="invoice-amount">Nominal (Rp)</label>
        <input id="invoice-amount" name="amount" type="number" min="1" step="1" required>
        <label for="invoice-due-date">Tanggal jatuh tempo</label>
        <input id="invoice-due-date" name="dueDate" type="date" required>
        <label for="invoice-description">Keterangan</label>
        <input id="invoice-description" name="description" maxlength="255" placeholder="Opsional">
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Buat tagihan</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menyimpan tagihan.</p>' : ""}
      </form>
      <form id="invoice-generation-form" class="workspace-form">
        <h3>Terbitkan tagihan otomatis</h3>
        <label for="invoice-generation-period">Periode terbit</label>
        <select id="invoice-generation-period" name="periodId" data-form-resource="periode-tagihan" required disabled><option value="">Memuat periode...</option></select>
        <label for="invoice-generation-due-date">Tanggal jatuh tempo</label>
        <input id="invoice-generation-due-date" name="dueDate" type="date" required>
        <p class="form-help">Satu tagihan per keluarga; aturan aktif dipilih berdasarkan wilayah, jenis hunian, dan siklus. Tagihan yang sudah ada dilewati.</p>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Buat tagihan otomatis</button>
      </form>
    `);
  }

  if (moduleId === "finance" && featureIndex === 0
    && userHasPermission(currentUser, "kategori_iuran.create")) {
    forms.push(`
      <form id="fee-category-form" class="workspace-form">
        <h3>Tambah kategori iuran</h3>
        ${organizationSelector("fee-category-organization")}
        <label for="fee-category-name">Nama kategori</label>
        <input id="fee-category-name" name="name" maxlength="100" required>
        <label for="fee-category-type">Jenis iuran</label>
        <select id="fee-category-type" name="type" required>
          <option value="wajib">Wajib</option><option value="sukarela">Sukarela</option>
        </select>
        <label for="fee-category-description">Deskripsi</label>
        <input id="fee-category-description" name="description" maxlength="255">
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan kategori</button>
      </form>
    `);
  }

  if (moduleId === "finance" && featureIndex === 7
    && userHasPermission(currentUser, "kategori_iuran.create")) {
    const canChooseFeeRuleRegion = userCanUsePermission(currentUser, "wilayah.read");
    const feeRuleRegionMissingPermission = !canChooseFeeRuleRegion
      && Boolean(currentUser.rtId || currentUser.rwId || ["ketua_rt", "ketua_rw"].includes(currentUser.roleCode));
    forms.push(`
      <form id="fee-rule-form" class="workspace-form">
        <h3>Tambah aturan tarif iuran</h3>
        <label for="fee-rule-category">Kategori</label>
        <select id="fee-rule-category" name="categoryId" data-form-resource="kategori-iuran" required disabled><option value="">Memuat kategori...</option></select>
        ${canChooseFeeRuleRegion ? `
          <label for="fee-rule-rt">Cakupan RT (opsional untuk pengelola organisasi)</label>
          <select id="fee-rule-rt" name="rtId" data-form-resource="wilayah" disabled><option value="">Tanpa batas RT</option></select>
        ` : '<input type="hidden" name="rtId" value="">'}
        <label for="fee-rule-housing">Jenis hunian (opsional)</label>
        <select id="fee-rule-housing" name="housingType">
          <option value="">Semua jenis hunian</option><option value="milik_sendiri">Milik sendiri</option>
          <option value="kontrak">Kontrak</option><option value="kos">Kos</option><option value="kosong">Kosong</option>
        </select>
        <label for="fee-rule-amount">Tarif (Rp)</label>
        <input id="fee-rule-amount" name="amount" type="number" min="1" step="1" required>
        <div class="form-field-row">
          <div><label for="fee-rule-cycle">Siklus</label><select id="fee-rule-cycle" name="cycle"><option value="bulanan">Bulanan</option><option value="tahunan">Tahunan</option><option value="sekali">Sekali</option></select></div>
          <div><label for="fee-rule-due-day">Tanggal jatuh tempo</label><input id="fee-rule-due-day" name="dueDay" type="number" min="1" max="28" value="10" required></div>
        </div>
        <label class="checkbox-label"><input name="installments" type="checkbox" checked> Boleh dicicil</label>
        <div class="form-field-row">
          <div><label for="fee-rule-starts">Berlaku mulai</label><input id="fee-rule-starts" name="startsAt" type="date" required></div>
          <div><label for="fee-rule-ends">Berlaku sampai (opsional)</label><input id="fee-rule-ends" name="endsAt" type="date"></div>
        </div>
        <button class="button button-primary" type="submit"${apiDisabled || feeRuleRegionMissingPermission ? " disabled" : ""}>Simpan aturan tarif</button>
        ${feeRuleRegionMissingPermission ? '<p class="registration-note">Akun berwilayah ini memerlukan izin baca wilayah untuk menentukan RT pada aturan tarif.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "finance" && featureIndex === 2
    && userHasPermission(currentUser, "pembayaran.create")) {
    forms.push(`
      <form id="payment-create-form" class="workspace-form">
        <h3>Catat pembayaran tagihan</h3>
        <label for="payment-invoice">Tagihan</label>
        <select id="payment-invoice" name="invoiceId" data-form-resource="tagihan" required disabled>
          <option value="">Memuat tagihan...</option>
        </select>
        <label for="payment-method">Metode pembayaran</label>
        <select id="payment-method" name="method" required>
          <option value="transfer">Transfer</option><option value="qris">QRIS</option>
          ${userHasPermission(currentUser, "pembayaran.update") ? '<option value="tunai">Tunai</option>' : ""}
        </select>
        <label for="payment-amount">Nominal (Rp)</label>
        <input id="payment-amount" name="amount" type="number" min="1" step="1" required>
        <label for="payment-reference">Referensi transfer (wajib untuk transfer)</label>
        <input id="payment-reference" name="reference" maxlength="100" required>
        <div id="payment-qris-preview" class="qris-preview" hidden>
          <strong>QRIS Pembayaran</strong>
          <div class="qris-pattern" aria-label="Kode QRIS pembayaran"><span>QR</span></div>
          <p>Nominal: <strong id="payment-qris-amount">Rp0</strong></p>
        </div>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Kirim pembayaran</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk mencatat pembayaran.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "finance" && featureIndex === 5
    && userHasPermission(currentUser, "laporan_keuangan.create")) {
    forms.push(`
      <form id="cash-transaction-form" class="workspace-form">
        <h3>Catat transaksi kas</h3>
        ${organizationSelector("cash-transaction-organization")}
        <label for="cash-transaction-type">Jenis transaksi</label>
        <select id="cash-transaction-type" name="type" required>
          <option value="keluar">Pengeluaran</option><option value="masuk">Pemasukan</option>
        </select>
        <div id="cash-category-field">
          <label for="cash-transaction-category">Kategori pengeluaran</label>
          <select id="cash-transaction-category" name="categoryId" data-form-resource="kategori-pengeluaran" required disabled>
            <option value="">Memuat kategori...</option>
          </select>
        </div>
        <label for="cash-transaction-amount">Nominal (Rp)</label>
        <input id="cash-transaction-amount" name="amount" type="number" min="1" step="1" required>
        <label for="cash-transaction-date">Tanggal</label>
        <input id="cash-transaction-date" name="date" type="date" required>
        <label for="cash-transaction-description">Keterangan</label>
        <input id="cash-transaction-description" name="description" maxlength="255">
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Simpan transaksi</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menyimpan transaksi.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "communications" && featureIndex === 0
    && userHasPermission(currentUser, "pengumuman.create")) {
    const targetMissing = restrictedRtMissing("pengumuman.create");
    forms.push(`
      <form id="announcement-create-form" class="workspace-form">
        <h3>Buat pengumuman</h3>
        ${organizationSelector("announcement-organization")}
        <label for="announcement-title">Judul</label>
        <input id="announcement-title" name="title" maxlength="200" required>
        <label for="announcement-body">Isi pengumuman</label>
        <textarea id="announcement-body" name="body" rows="4" required></textarea>
        <label for="announcement-publish-at">Waktu publikasi</label>
        <input id="announcement-publish-at" name="publishAt" type="datetime-local" required>
        <label for="announcement-expires-at">Waktu kedaluwarsa</label>
        <input id="announcement-expires-at" name="expiresAt" type="datetime-local">
        <button class="button button-primary" type="submit"${apiDisabled || targetMissing ? " disabled" : ""}>Terbitkan pengumuman</button>
        ${targetMissing ? '<p class="registration-note">Akun dengan akses terbatas perlu penugasan RT untuk menerbitkan pengumuman.</p>' : ""}
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menerbitkan pengumuman.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "activities" && featureIndex === 0
    && userHasPermission(currentUser, "kegiatan.create")) {
    const targetMissing = restrictedRtMissing("kegiatan.create");
    forms.push(`
      <form id="activity-create-form" class="workspace-form">
        <h3>Jadwalkan kegiatan</h3>
        ${organizationSelector("activity-organization")}
        <label for="activity-title">Nama kegiatan</label>
        <input id="activity-title" name="title" maxlength="200" required>
        <label for="activity-type">Jenis kegiatan</label>
        <select id="activity-type" name="type" required>
          <option value="kerja_bakti">Kerja bakti</option><option value="rapat">Rapat</option>
          <option value="posyandu">Posyandu</option><option value="sosial">Sosial</option><option value="lainnya">Lainnya</option>
        </select>
        <label for="activity-start">Waktu mulai</label>
        <input id="activity-start" name="startAt" type="datetime-local" required>
        <label for="activity-end">Waktu selesai</label>
        <input id="activity-end" name="endAt" type="datetime-local">
        <label for="activity-location">Lokasi</label>
        <input id="activity-location" name="location" maxlength="200">
        <label for="activity-description">Deskripsi</label>
        <textarea id="activity-description" name="description" rows="3"></textarea>
        <button class="button button-primary" type="submit"${apiDisabled || targetMissing ? " disabled" : ""}>Simpan kegiatan</button>
        ${targetMissing ? '<p class="registration-note">Akun dengan akses terbatas perlu penugasan RT untuk membuat kegiatan.</p>' : ""}
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk menyimpan kegiatan.</p>' : ""}
      </form>
    `);
  }

  if (moduleId === "safety" && featureIndex === 0
    && userHasPermission(currentUser, "pengaduan.create")
    && currentUser.residentId) {
    forms.push(`
      <form id="complaint-create-form" class="workspace-form">
        <h3>Kirim pengaduan</h3>
        <label for="complaint-category">Kategori</label>
        <select id="complaint-category" name="category" required>
          <option value="kehilangan">Kehilangan</option><option value="keamanan">Keamanan</option>
          <option value="fasilitas_rusak">Fasilitas rusak</option><option value="kebersihan">Kebersihan</option>
          <option value="lainnya">Lainnya</option>
        </select>
        <label for="complaint-title">Judul</label>
        <input id="complaint-title" name="title" maxlength="200" required>
        <label for="complaint-description">Keterangan</label>
        <textarea id="complaint-description" name="description" rows="4" required></textarea>
        <label class="checkbox-label"><input name="private" type="checkbox"> Hanya pengurus yang dapat melihat pengaduan ini</label>
        <button class="button button-primary" type="submit"${apiDisabled ? " disabled" : ""}>Kirim pengaduan</button>
        ${apiDisabled ? '<p class="registration-note">Masuk melalui API untuk mengirim pengaduan.</p>' : ""}
      </form>
    `);
  }

  return forms.length ? `<section class="workspace-form-grid" aria-label="Formulir fitur">${forms.join("")}</section>` : "";
}

async function loadFormResourceOptions(
  resource,
  selectId,
  labelForRow,
  includeRow = () => true,
  valueForRow = (row) => row.id,
  placeholder = "Pilih..."
) {
  const select = document.querySelector(`#${selectId}`);
  if (!select) {
    return;
  }
  if (!isConnectedToApi) {
    select.innerHTML = '<option value="">Masuk ke API untuk memuat pilihan</option>';
    return;
  }

  try {
    const rows = [];
    let offset = 0;
    let hasMore = true;
    while (hasMore) {
      const response = await window.RtrwApi.request(`/resources/${resource}?limit=100&offset=${offset}`);
      rows.push(...(Array.isArray(response.items) ? response.items : []));
      hasMore = Boolean(response.pagination?.hasMore);
      offset += 100;
    }
    const availableRows = rows.filter(includeRow);
    select.replaceChildren(new Option(availableRows.length ? placeholder : "Tidak ada data tersedia", ""));
    availableRows.forEach((row) => {
      const option = new Option(labelForRow(row), String(valueForRow(row)));
      if (resource === "peran") {
        option.dataset.roleCode = row.kode;
      }
      if (row.id_organisasi !== null && row.id_organisasi !== undefined) {
        option.dataset.organizationId = String(row.id_organisasi);
      }
      select.add(option);
    });
    if (selectId === "fee-rule-rt") {
      const categoryOrganizationId = document.querySelector("#fee-rule-category")
        ?.selectedOptions[0]?.dataset.organizationId;
      Array.from(select.options).forEach((option, index) => {
        option.hidden = index > 0 && categoryOrganizationId
          && option.dataset.organizationId !== categoryOrganizationId;
      });
    }
    if (selectId === "rt-rw") {
      const selectedOrganizationId = document.querySelector("#rt-organization")?.value;
      Array.from(select.options).forEach((option, index) => {
        option.hidden = index > 0 && selectedOrganizationId
          && option.dataset.organizationId !== selectedOrganizationId;
      });
    }
    select.disabled = availableRows.length === 0;
  } catch (error) {
    select.replaceChildren(new Option("Pilihan gagal dimuat", ""));
    select.disabled = true;
    showToast(error.message);
  }
}

async function loadFamilyRegionSelectors(rwSelectId, rtSelectId, selectedRtId = null) {
  const rwSelect = document.querySelector(`#${rwSelectId}`);
  const rtSelect = document.querySelector(`#${rtSelectId}`);
  if (!rwSelect || !rtSelect) {
    return;
  }
  if (!isConnectedToApi) {
    rwSelect.replaceChildren(new Option("Masuk ke API untuk memuat pilihan", ""));
    rtSelect.replaceChildren(new Option("Masuk ke API untuk memuat pilihan", ""));
    return;
  }

  try {
    const rows = [];
    let offset = 0;
    let hasMore = true;
    while (hasMore) {
      const response = await window.RtrwApi.request(`/resources/wilayah?limit=100&offset=${offset}`);
      rows.push(...(Array.isArray(response.items) ? response.items : []));
      hasMore = Boolean(response.pagination?.hasMore);
      offset += 100;
    }

    const rwRows = Array.from(new Map(rows.map((row) => [String(row.id_rw), row])).values());
    rwSelect.replaceChildren(new Option(rwRows.length ? "Pilih RW" : "Tidak ada RW tersedia", ""));
    rwRows.forEach((row) => {
      const option = new Option(`RW ${row.nomor_rw}`, String(row.id_rw));
      option.dataset.organizationId = String(row.id_organisasi);
      rwSelect.add(option);
    });
    rwSelect.disabled = rwRows.length === 0;

    const fillRtOptions = (rwId, rtId = null) => {
      const rtRows = rows.filter((row) => String(row.id_rw) === String(rwId) && row.id_rt !== null);
      rtSelect.replaceChildren(new Option(rtRows.length ? "Pilih RT" : "Tidak ada RT pada RW ini", ""));
      rtRows.forEach((row) => {
        const option = new Option(`RT ${row.nomor_rt}`, String(row.id_rt));
        option.dataset.organizationId = String(row.id_organisasi);
        rtSelect.add(option);
      });
      rtSelect.disabled = rtRows.length === 0;
      if (rtId !== null && rtRows.some((row) => Number(row.id_rt) === Number(rtId))) {
        rtSelect.value = String(rtId);
      }
    };

    rwSelect.onchange = () => fillRtOptions(rwSelect.value);
    if (selectedRtId !== null) {
      const selectedRow = rows.find((row) => Number(row.id_rt) === Number(selectedRtId));
      if (selectedRow) {
        rwSelect.value = String(selectedRow.id_rw);
        fillRtOptions(selectedRow.id_rw, selectedRtId);
      } else {
        fillRtOptions("");
      }
    } else {
      fillRtOptions("");
    }
  } catch (error) {
    rwSelect.replaceChildren(new Option("Pilihan gagal dimuat", ""));
    rtSelect.replaceChildren(new Option("Pilihan gagal dimuat", ""));
    rwSelect.disabled = true;
    rtSelect.disabled = true;
    showToast(error.message);
  }
}

function loadRwSelectorOptions(selectId) {
  const seenRwIds = new Set();
  return loadFormResourceOptions(
    "wilayah",
    selectId,
    (row) => `RW ${row.nomor_rw}`,
    (row) => {
      if (seenRwIds.has(String(row.id_rw))) {
        return false;
      }
      seenRwIds.add(String(row.id_rw));
      return true;
    },
    (row) => row.id_rw
  );
}

function refreshActiveFeatureData() {
  const module = modules.find((item) => item.id === activeFeature?.moduleId);
  const feature = module?.features[activeFeature?.featureIndex];
  const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
  if (module && feature && endpoint) {
    void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
  }
}

function renderFeatureWorkspace(module, feature, featureIndex) {
  const endpoint = resourcePath(module.id, featureIndex);
  if (module.id === "platform" && featureIndex === 1) {
    renderBackupWorkspace(module, feature);
    return;
  }
  const canExportReports = module.id === "reports" && featureIndex === 1
    && userCanUsePermission(currentUser, "laporan_keuangan.read");
  pageContent.innerHTML = `
    <section class="page-heading workspace-heading">
      <div>
        <button class="section-link workspace-back" type="button" data-page="${module.id}">← Kembali ke ${escapeHtml(module.title)}</button>
        <p class="eyebrow">${escapeHtml(module.title)} · Ruang kerja fitur</p>
        <h1>${escapeHtml(feature.title)}</h1>
        <p>${escapeHtml(feature.description)}</p>
      </div>
      <span class="heading-tag">${isConnectedToApi ? "Terhubung ke API" : "Mode demo"}</span>
    </section>
    <section class="workspace-grid">
      <article class="panel workspace-panel">
        <div class="panel-heading">
          <div><h2>Data fitur</h2><p>Data dibatasi sesuai izin dan wilayah akun Anda.</p></div>
          <div class="workspace-actions">
            ${canExportReports ? '<button class="button button-secondary" type="button" data-export-report="excel">Unduh Excel</button><button class="button button-secondary" type="button" data-export-report="pdf">Cetak / Simpan PDF</button>' : ""}
            <button class="button button-outline" type="button" data-resource-refresh${!isConnectedToApi ? " disabled" : ""}>Muat ulang</button>
          </div>
        </div>
        ${module.id === "letters" && featureIndex === 0 && userHasPermission(currentUser, "pengajuan_surat.create") ? `
          <div class="letter-request-area">
            <h3>Ajukan surat</h3>
            <form id="letter-request-form" class="inline-form">
              <label for="letter-type">Jenis surat</label>
              <select id="letter-type" name="jenisSuratId" required>
                <option value="">Pilih jenis surat</option>
                ${featureRows.map((row) => `<option value="${Number(row.id)}">${escapeHtml(row.nama)}</option>`).join("")}
              </select>
              <label for="letter-purpose">Keperluan</label>
              <input id="letter-purpose" name="keperluan" type="text" maxlength="255" placeholder="Jelaskan keperluan surat" required>
              <button class="button button-primary" type="submit"${!isConnectedToApi ? " disabled" : ""}>Kirim pengajuan</button>
            </form>
            ${!isConnectedToApi ? '<p class="registration-note">Pengajuan hanya dapat dikirim setelah masuk melalui API.</p>' : ""}
          </div>
        ` : ""}
        ${renderFeatureForms(module.id, featureIndex)}
        ${canExportReports ? '<p class="export-note">Ekspor mengambil seluruh data yang dapat diakses (kas, tagihan, pembayaran) dari API. PDF dibuka melalui dialog cetak browser.</p>' : ""}
        <div class="resource-toolbar">
          <label class="resource-search-label" for="resource-search">Cari dalam data</label>
          <input id="resource-search" class="resource-search" type="search" maxlength="100" placeholder="Ketik kata kunci..." autocomplete="off">
          ${endpoint === "dashboard/summary" ? renderDashboardPeriodFilter("workspace-period-filter") : ""}
        </div>
        ${renderResidentFilters(endpoint)}
        <div id="resource-data" class="resource-data" aria-live="polite">
          ${renderWorkspaceData(module, feature, endpoint)}
        </div>
      </article>
    </section>
  `;

  if (isConnectedToApi && endpoint) {
    void loadFeatureData(module, feature, featureIndex, endpoint);
  }
  if (module.id === "finance" && featureIndex === 1 && userHasPermission(currentUser, "tagihan.create")) {
    void loadFormResourceOptions("keluarga", "invoice-family", (row) =>
      `Keluarga ${row.nomor_rumah ? `No. ${row.nomor_rumah}` : `#${row.id}`} · ${row.alamat}`
    );
    void loadFormResourceOptions("periode-tagihan", "invoice-period", (row) => row.nama, (row) => row.status === "terbit");
    void loadFormResourceOptions("kategori-iuran", "invoice-category", (row) => row.nama, (row) => Number(row.aktif) === 1);
    void loadFormResourceOptions("periode-tagihan", "invoice-generation-period", (row) => row.nama, (row) => row.status === "terbit");
    ["invoice-due-date", "invoice-generation-due-date"].forEach((inputId) => {
      const dateInput = document.querySelector(`#${inputId}`);
      if (dateInput) {
        dateInput.value = new Date().toISOString().slice(0, 10);
      }
    });
    ["billing-period-start", "billing-period-end"].forEach((inputId) => {
      const dateInput = document.querySelector(`#${inputId}`);
      if (dateInput) {
        dateInput.value = new Date().toISOString().slice(0, 10);
      }
    });
  }
  if (module.id === "finance" && featureIndex === 2 && userHasPermission(currentUser, "pembayaran.create")) {
    void loadFormResourceOptions("tagihan", "payment-invoice", (row) =>
      `${row.nomor_tagihan} · Sisa ${formatRupiah(Number(row.total_nominal) - Number(row.nominal_dibayar))}`,
      (row) => !["lunas", "batal"].includes(row.status)
    );
    const methodInput = document.querySelector("#payment-method");
    const amountInput = document.querySelector("#payment-amount");
    const referenceInput = document.querySelector("#payment-reference");
    const preview = document.querySelector("#payment-qris-preview");
    const previewAmount = document.querySelector("#payment-qris-amount");
    const syncPaymentMethod = () => {
      const isQris = methodInput?.value === "qris";
      if (preview) preview.hidden = !isQris;
      if (referenceInput) {
        referenceInput.required = methodInput?.value !== "tunai";
        referenceInput.disabled = isQris;
        if (isQris) referenceInput.value = "";
      }
      if (previewAmount) previewAmount.textContent = formatRupiah(Number(amountInput?.value || 0));
    };
    methodInput?.addEventListener("change", syncPaymentMethod);
    amountInput?.addEventListener("input", syncPaymentMethod);
    syncPaymentMethod();
  }
  if (module.id === "finance" && featureIndex === 5
    && userHasPermission(currentUser, "laporan_keuangan.create")) {
    void loadFormResourceOptions("kategori-pengeluaran", "cash-transaction-category", (row) => row.nama);
    const dateInput = document.querySelector("#cash-transaction-date");
    if (dateInput) {
      dateInput.value = new Date().toISOString().slice(0, 10);
    }
  }
  if (module.id === "finance" && featureIndex === 7
    && userHasPermission(currentUser, "kategori_iuran.create")) {
    void loadFormResourceOptions("kategori-iuran", "fee-rule-category", (row) => row.nama, (row) => Number(row.aktif) === 1);
    if (userCanUsePermission(currentUser, "wilayah.read")) {
      void loadFormResourceOptions("wilayah", "fee-rule-rt",
        (row) => `RT ${row.nomor_rt} · RW ${row.nomor_rw}`,
        (row) => row.id_rt !== null,
        (row) => row.id_rt,
        "Tanpa batas RT (hanya pengelola organisasi)"
      );
    }
    const startsInput = document.querySelector("#fee-rule-starts");
    if (startsInput) {
      startsInput.value = new Date().toISOString().slice(0, 10);
    }
  }
  if (module.id === "residents" && featureIndex === 1
    && userHasPermission(currentUser, "keluarga.create")
    && userCanUsePermission(currentUser, "wilayah.read")) {
    void loadFamilyRegionSelectors("family-rw", "family-rt");
  }
  if (module.id === "platform" && featureIndex === 0
    && userCanUsePermission(currentUser, "wilayah.create")) {
    void loadRwSelectorOptions("rt-rw");
    document.querySelector("#rt-organization")?.addEventListener("change", () => {
      const selectedOrganizationId = document.querySelector("#rt-organization")?.value;
      const select = document.querySelector("#rt-rw");
      Array.from(select?.options || []).forEach((option, index) => {
        option.hidden = index > 0 && selectedOrganizationId
          && option.dataset.organizationId !== selectedOrganizationId;
      });
      if (select?.selectedOptions[0]?.hidden) {
        select.value = "";
      }
    });
  }
  if (module.id === "residents" && featureIndex === 2
    && userHasPermission(currentUser, "mutasi_warga.create")) {
    void loadFormResourceOptions("warga", "mutation-resident", (row) =>
      `${row.nama} · RT ${row.nomor_rt} / RW ${row.nomor_rw}`,
      (row) => row.status === "aktif"
    );
    const dateInput = document.querySelector("#mutation-date");
    if (dateInput) {
      dateInput.value = new Date().toISOString().slice(0, 10);
    }
  }
  if (module.id === "access" && featureIndex === 2
    && userHasPermission(currentUser, "pengguna.update")) {
    void loadFormResourceOptions("pengguna", "assignment-user", (row) =>
      `${row.nama} · ${row.email || row.status}`,
      (row) => Number(row.id) !== Number(currentUser.id)
    );
    void loadFormResourceOptions("peran", "assignment-role", (row) => row.nama,
      (row) => currentUser.roleCode === "super_admin" || !["super_admin", "admin_rw"].includes(row.kode)
    );
    void loadFormResourceOptions("wilayah", "assignment-region", (row) =>
      `Organisasi ${row.id_organisasi} · RW ${row.nomor_rw} · RT ${row.nomor_rt}`,
      (row) => row.id_rt !== null,
      (row) => `${row.id_organisasi}:${row.id_rw}:${row.id_rt}`
    );
  }
  document.querySelectorAll('select[data-form-resource="organisasi"]').forEach((select) => {
    void loadFormResourceOptions("organisasi", select.id, (row) => row.nama);
  });
}

function getExportableResources() {
  return exportableResources.filter(({ id, permission }) => {
    const rule = resourcePermissions[id];
    return rule && userCanUsePermission(currentUser, permission || rule.code, rule.supportsRestrictedAccess);
  });
}

function renderBackupWorkspace(module, feature) {
  const resources = getExportableResources();
  const isSuperAdmin = currentUser.roleCode === "super_admin";
  pageContent.innerHTML = `
    <section class="page-heading workspace-heading">
      <div>
        <button class="section-link workspace-back" type="button" data-page="${module.id}">← Kembali ke ${escapeHtml(module.title)}</button>
        <p class="eyebrow">${escapeHtml(module.title)} · Ruang kerja fitur</p>
        <h1>${escapeHtml(feature.title)}</h1>
        <p>Ekspor mengikuti izin dan wilayah akun. File backup penuh dan pemulihan hanya tersedia untuk Super Admin.</p>
      </div>
      <span class="heading-tag">${isConnectedToApi ? "Terhubung ke API" : "Mode demo"}</span>
    </section>
    <section class="backup-workspace-grid">
      <article class="panel workspace-panel backup-panel">
        <div class="panel-heading">
          <div><h2>Ekspor data</h2><p>Data diambil melalui API dengan batas izin dan wilayah yang sama.</p></div>
        </div>
        <div class="backup-form">
          <label for="backup-export-resource">Jenis data</label>
          <select id="backup-export-resource"${!isConnectedToApi || resources.length === 0 ? " disabled" : ""}>
            ${resources.length
              ? resources.map(({ id, label }) => `<option value="${escapeHtml(id)}">${escapeHtml(label)}</option>`).join("")
              : '<option value="">Tidak ada data dengan izin ekspor</option>'}
          </select>
          <button class="button button-primary" type="button" data-export-resource${!isConnectedToApi || resources.length === 0 ? " disabled" : ""}>Unduh CSV</button>
          <p id="backup-export-status" class="registration-note" role="status">File CSV hanya berisi data yang dapat diakses akun ini.</p>
        </div>
      </article>
      <article class="panel workspace-panel backup-panel">
        <div class="panel-heading">
          <div><h2>Backup terjadwal</h2><p>Backup terenkripsi dijalankan oleh cron server sesuai jadwal tersimpan.</p></div>
        </div>
        ${isSuperAdmin ? `
          <form id="backup-schedule-form" class="backup-form">
            <label class="checkbox-label"><input name="enabled" type="checkbox"> <span>Aktifkan backup otomatis</span></label>
            <label for="backup-frequency">Frekuensi</label>
            <select id="backup-frequency" name="frequency">
              <option value="harian">Setiap hari</option>
              <option value="mingguan">Setiap minggu</option>
            </select>
            <label for="backup-weekday">Hari</label>
            <select id="backup-weekday" name="weekday">
              <option value="1">Senin</option><option value="2">Selasa</option><option value="3">Rabu</option>
              <option value="4">Kamis</option><option value="5">Jumat</option><option value="6">Sabtu</option><option value="7">Minggu</option>
            </select>
            <label for="backup-time">Waktu server</label>
            <input id="backup-time" name="time" type="time" value="02:00" required>
            <div class="backup-actions">
              <button class="button button-primary" type="submit">Simpan jadwal</button>
              <button class="button button-secondary" type="button" data-create-backup>Buat backup sekarang</button>
            </div>
            <p id="backup-schedule-status" class="registration-note" role="status">Jadwal belum dimuat.</p>
          </form>
        ` : '<p class="backup-restricted">Pengaturan jadwal, backup penuh, dan pemulihan hanya dapat dilakukan oleh Super Admin.</p>'}
      </article>
      <article class="panel workspace-panel backup-panel backup-history-panel">
        <div class="panel-heading">
          <div><h2>Riwayat backup</h2><p>File disimpan di penyimpanan privat server, bukan di web publik.</p></div>
          <button class="button button-outline" type="button" data-refresh-backups${!isConnectedToApi ? " disabled" : ""}>Muat ulang</button>
        </div>
        <div id="backup-history-data" class="resource-data"><div class="empty-state">Memuat riwayat backup...</div></div>
      </article>
    </section>
  `;

  if (isConnectedToApi) {
    void loadBackupWorkspace();
  }
}

function formatFileSize(value) {
  const size = Number(value);
  if (!Number.isFinite(size) || size < 0) {
    return "—";
  }
  if (size < 1024) {
    return `${size} B`;
  }
  if (size < 1024 * 1024) {
    return `${(size / 1024).toFixed(1)} KB`;
  }
  return `${(size / (1024 * 1024)).toFixed(1)} MB`;
}

function renderBackupHistory(rows) {
  const container = document.querySelector("#backup-history-data");
  if (!container) {
    return;
  }
  if (!rows.length) {
    container.innerHTML = '<div class="empty-state">Belum ada riwayat backup pada wilayah yang dapat Anda akses.</div>';
    return;
  }

  const canManageBackups = currentUser.roleCode === "super_admin";
  container.innerHTML = `
    <div class="resource-table-wrap">
      <table class="resource-table">
        <thead><tr><th scope="col">Tanggal</th><th scope="col">Jenis</th><th scope="col">Status</th><th scope="col">Ukuran</th>${canManageBackups ? '<th scope="col">Tindakan</th>' : ""}</tr></thead>
        <tbody>
          ${rows.map((row) => {
            const canRestore = canManageBackups && row.status === "berhasil";
            return `<tr>
              <td>${escapeHtml(row.dibuat_pada || "—")}</td>
              <td>${escapeHtml(row.jenis_cadangan || "—")}</td>
              <td>${escapeHtml(row.status || "—")}</td>
              <td>${escapeHtml(formatFileSize(row.ukuran))}</td>
              ${canManageBackups ? `<td>${canRestore
                ? `<button class="button button-outline table-action" type="button" data-download-backup="${Number(row.id)}">Unduh</button> <button class="button button-outline table-action" type="button" data-restore-backup="${Number(row.id)}">Pulihkan</button>`
                : "—"}</td>` : ""}
            </tr>`;
          }).join("")}
        </tbody>
      </table>
    </div>
  `;
}

async function loadBackupWorkspace() {
  const requestId = ++featureRequestId;
  const isSuperAdmin = currentUser.roleCode === "super_admin";
  const historyContainer = document.querySelector("#backup-history-data");
  try {
    const [history, schedule] = await Promise.all([
      isSuperAdmin
        ? window.RtrwApi.request("/backups?limit=100")
        : window.RtrwApi.request("/resources/cadangan-data?limit=100"),
      isSuperAdmin ? window.RtrwApi.request("/backups/schedule") : Promise.resolve(null)
    ]);
    if (requestId !== featureRequestId || activeFeature?.moduleId !== "platform") {
      return;
    }

    renderBackupHistory(Array.isArray(history.items) ? history.items : []);
    if (schedule) {
      const form = document.querySelector("#backup-schedule-form");
      if (form) {
        form.elements.enabled.checked = schedule.enabled;
        form.elements.frequency.value = schedule.frequency;
        form.elements.weekday.value = String(schedule.weekday);
        form.elements.time.value = schedule.time;
        document.querySelector("#backup-schedule-status").textContent = schedule.lastRunAt
          ? `Backup terakhir dijalankan ${schedule.lastRunAt}.`
          : "Belum ada backup otomatis yang dijalankan.";
      }
    }
  } catch (error) {
    if (requestId !== featureRequestId) {
      return;
    }
    if (historyContainer) {
      historyContainer.innerHTML = `<div class="empty-state resource-error" role="alert">${escapeHtml(error.message)}</div>`;
    }
    const status = document.querySelector("#backup-schedule-status");
    if (status) {
      status.textContent = error.message;
      status.classList.add("resource-error");
    }
  }
}

function csvCell(value) {
  let text = value === null || value === undefined
    ? ""
    : typeof value === "object" ? JSON.stringify(value) : String(value);
  if (/^[\t\r ]*[=+\-@]/.test(text)) {
    text = `'${text}`;
  }
  return `"${text.replace(/"/g, '""')}"`;
}

function saveBlob(blob, filename) {
  const url = URL.createObjectURL(blob);
  const link = document.createElement("a");
  link.href = url;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  link.remove();
  window.setTimeout(() => URL.revokeObjectURL(url), 1000);
}

async function exportResourceCsv(button) {
  const selector = document.querySelector("#backup-export-resource");
  const status = document.querySelector("#backup-export-status");
  const resource = getExportableResources().find(({ id }) => id === selector?.value);
  if (!resource) {
    showToast("Data tersebut tidak tersedia untuk diekspor oleh akun ini.");
    return;
  }

  button.disabled = true;
  status.textContent = "Mengumpulkan data yang dapat diakses...";
  try {
    const rows = [];
    let offset = 0;
    let hasMore = true;
    while (hasMore) {
      const response = await window.RtrwApi.request(`/resources/${resource.id}?limit=100&offset=${offset}`);
      rows.push(...(Array.isArray(response.items) ? response.items : []));
      hasMore = Boolean(response.pagination?.hasMore);
      offset += 100;
    }
    if (!rows.length) {
      status.textContent = "Tidak ada data untuk diekspor.";
      return;
    }

    const columns = [...new Set(rows.flatMap((row) => Object.keys(row)))];
    const content = [
      columns.map(csvCell).join(","),
      ...rows.map((row) => columns.map((column) => csvCell(row[column])).join(","))
    ].join("\r\n");
    const filename = `rtrw-${resource.id}-${new Date().toISOString().slice(0, 10)}.csv`;
    saveBlob(new Blob(["\uFEFF", content], { type: "text/csv;charset=utf-8" }), filename);
    status.textContent = `${rows.length} baris data berhasil diekspor.`;
  } catch (error) {
    status.textContent = error.message;
    showToast(error.message);
  } finally {
    button.disabled = false;
  }
}

function updateLetterTypeOptions() {
  const selector = document.querySelector("#letter-type");
  if (!selector) {
    return;
  }
  selector.innerHTML = `<option value="">Pilih jenis surat</option>${featureRows
    .map((row) => `<option value="${Number(row.id)}">${escapeHtml(row.nama)}</option>`)
    .join("")}`;
}

function renderResidentFilters(endpoint) {
  if (!isConnectedToApi || !["resources/warga", "resources/keluarga"].includes(endpoint)) {
    return "";
  }

  const isResidentList = endpoint === "resources/warga";
  return `
    <div class="resident-filter-grid" aria-label="Filter data ${isResidentList ? "warga" : "keluarga"}">
      <label>RT
        <input id="resident-filter-rt" type="search" maxlength="5" placeholder="mis. 01">
      </label>
      <label>RW
        <input id="resident-filter-rw" type="search" maxlength="5" placeholder="mis. 01">
      </label>
      <label>Nama jalan/alamat
        <input id="resident-filter-address" type="search" maxlength="100" placeholder="Cari alamat">
      </label>
      ${isResidentList ? `
        <label>Status warga
          <select id="resident-filter-status">
            <option value="">Semua status</option>
            <option value="aktif">Aktif</option>
            <option value="pindah">Pindah</option>
            <option value="meninggal">Meninggal</option>
            <option value="nonaktif">Nonaktif</option>
          </select>
        </label>
        <label>Jenis kelamin
          <select id="resident-filter-gender">
            <option value="">Semua</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </label>
      ` : `
        <label>Jenis hunian
          <select id="resident-filter-housing">
            <option value="">Semua jenis hunian</option>
            <option value="milik_sendiri">Milik sendiri</option>
            <option value="kontrak">Kontrak</option>
            <option value="kos">Kos</option>
            <option value="kosong">Kosong</option>
          </select>
        </label>
      `}
      <div class="resident-filter-actions">
        <button class="button button-primary" type="button" data-resident-filter-apply>Filter</button>
        <button class="button button-outline" type="button" data-resident-filter-reset>Reset</button>
      </div>
    </div>
  `;
}

function residentFilterQuery(endpoint) {
  if (!["resources/warga", "resources/keluarga"].includes(endpoint)) {
    return "";
  }

  const parameters = new URLSearchParams();
  const search = document.querySelector("#resource-search")?.value.trim();
  if (search) {
    parameters.set("search", search);
  }
  [
    ["resident-filter-rt", "rt"],
    ["resident-filter-rw", "rw"],
    ["resident-filter-address", "address"],
    ["resident-filter-status", "status"],
    ["resident-filter-gender", "gender"],
    ["resident-filter-housing", "housingType"]
  ].forEach(([elementId, parameter]) => {
    const value = document.querySelector(`#${elementId}`)?.value.trim();
    if (value) {
      parameters.set(parameter, value);
    }
  });
  return parameters.toString();
}

async function loadFeatureData(module, feature, featureIndex, endpoint) {
  const requestId = ++featureRequestId;
  featureLoading = true;
  featureError = "";
  const dataContainer = document.querySelector("#resource-data");
  if (dataContainer) {
    dataContainer.innerHTML = '<div class="empty-state" role="status">Memuat data dari API...</div>';
  }

  try {
    const parameters = new URLSearchParams(residentFilterQuery(endpoint));
    if (endpoint === "dashboard/summary" && selectedDashboardPeriodId) {
      parameters.set("periodId", selectedDashboardPeriodId);
    }
    const query = parameters.toString();
    const response = await window.RtrwApi.request(`/${endpoint}${query ? `?${query}` : ""}`);
    if (requestId !== featureRequestId || !activeFeature || activeFeature.moduleId !== module.id || activeFeature.featureIndex !== featureIndex) {
      return;
    }

    if (endpoint === "dashboard/summary") {
      dashboardData = {
        ...dashboardData,
        residents: response.stats.residents,
        families: response.stats.families,
        unpaidInvoices: response.stats.unpaidInvoices,
        cashBalance: response.stats.cashBalance,
        currentPeriodName: response.period.name,
        periodId: response.period.id,
        periods: response.periods,
        collected: response.period.collected,
        billed: response.period.billed,
        paidFamilies: response.period.paidFamilies,
        pendingPayments: response.period.pendingPayments
      };
      selectedDashboardPeriodId = response.period.id === null ? "" : String(response.period.id);
      featureRows = dashboardSummaryRows(response);
    } else {
      featureRows = Array.isArray(response.items) ? response.items : [];
    }
    featureLoading = false;
    if (endpoint === "resources/jenis-surat") {
      updateLetterTypeOptions();
    }
    const container = document.querySelector("#resource-data");
    if (container) {
      container.innerHTML = renderWorkspaceData(module, feature, endpoint);
    }
  } catch (error) {
    if (requestId !== featureRequestId) {
      return;
    }
    featureLoading = false;
    featureError = error.message;
    const container = document.querySelector("#resource-data");
    if (container) {
      container.innerHTML = renderWorkspaceData(module, feature, endpoint);
    }
  }
}

function renderPage() {
  if (activeFeature && !canAccessFeature(activeFeature.moduleId, activeFeature.featureIndex)) {
    activeFeature = null;
  }
  if (activePage !== "home" && activePage !== "account") {
    const activeModule = modules.find((item) => item.id === activePage);
    if (!activeModule || getAccessibleFeatures(activeModule).length === 0) {
      activePage = "home";
    }
  }

  renderNavigation();
  if (activePage === "account") {
    renderAccountSettings();
    return;
  }
  if (activeFeature) {
    const module = modules.find((item) => item.id === activeFeature.moduleId);
    const feature = module?.features[activeFeature.featureIndex];
    if (module && feature) {
      renderFeatureWorkspace(module, feature, activeFeature.featureIndex);
      return;
    }
    activeFeature = null;
  }
  if (activePage === "home") {
    renderHome();
    return;
  }

  const module = modules.find((item) => item.id === activePage);
  if (module) {
    renderModule(module);
  }
}

function showToast(message) {
  window.clearTimeout(toastTimeout);
  toast.textContent = message;
  toast.classList.add("visible");
  toastTimeout = window.setTimeout(() => toast.classList.remove("visible"), 3200);
}

function showDashboard() {
  loginScreen.hidden = true;
  appShell.hidden = false;
  activePage = "home";
  activeFeature = null;
  globalSearch.value = "";
  renderPage();
  pageContent.focus({ preventScroll: true });
}

function openDemoDashboard() {
  dashboardSummaryRequestId += 1;
  selectedDashboardPeriodId = "";
  dashboardPeriodLoading = false;
  dashboardData = {
    ...demoData,
    organizationName: demoData.organization,
    currentPeriodName: "November 2026",
    paidFamilies: 1,
    pendingPayments: 1
  };
  currentUser = {
    name: demoData.user,
    role: demoData.role,
    organizationName: demoData.organization,
    region: demoData.region
  };
  announcements = [
    {
      title: "Kerja bakti lingkungan",
      body: "Kerja bakti dilaksanakan Minggu, 15 November 2026 pukul 07.00 di area RW 05.",
      publishedAt: "2026-11-05 08:00:00"
    },
    {
      title: "Pengumuman iuran RT 01",
      body: "Iuran November jatuh tempo tanggal 10. Mohon dibayar melalui aplikasi.",
      publishedAt: "2026-11-02 08:00:00"
    }
  ];
  activities = [
    { title: "Pembayaran November telah diverifikasi", detail: "Tagihan TGH/2026/11/0001 · Rp 50.000", actor: "Dewi Lestari", createdAt: "2026-11-03 09:30:00" },
    { title: "Pengajuan surat pengantar diterima", detail: "Andi Wijaya · 7 November 2026", actor: "Hendra Gunawan", createdAt: "2026-11-07 09:00:00" },
    { title: "1 pembayaran menunggu verifikasi", detail: "Transfer · Rp 55.000", actor: "Agus Pratama", createdAt: "2026-11-07 21:10:00" }
  ];
  notifications = [
    { title: "Pembayaran perlu diverifikasi", message: "Ada 1 pembayaran menunggu verifikasi.", type: "pembayaran", readAt: null, createdAt: "2026-11-07 21:10:00" },
    { title: "Kerja bakti lingkungan", message: "Minggu, 15 November · Taman RW 05", type: "pengumuman", readAt: null, createdAt: "2026-11-05 08:00:00" }
  ];
  unreadNotificationCount = notifications.length;
  isConnectedToApi = false;
  window.clearTimeout(toastTimeout);
  toast.classList.remove("visible");
  toast.textContent = "";
  updateUserDisplay();
  renderNotifications();
  showDashboard();
}

async function openApiDashboard(user) {
  dashboardSummaryRequestId += 1;
  selectedDashboardPeriodId = "";
  dashboardPeriodLoading = false;
  cashFlowRows = [];
  cashFlowLoaded = false;
  cashFlowLoading = false;
  cashFlowError = "";
  const [summary, announcementResponse, notificationResponse] = await Promise.all([
    ["warga.read", "laporan_keuangan.read"].every((permission) =>
      userCanUsePermission(user, permission, true)
    )
      ? window.RtrwApi.request("/dashboard/summary")
      : Promise.resolve(null),
    userCanUsePermission(user, "pengumuman.read", true)
      ? window.RtrwApi.request("/announcements?limit=5")
      : Promise.resolve({ items: [] }),
    window.RtrwApi.request("/notifications?limit=5")
  ]);
  const organizationName = summary?.organization.name || user.organizationName || "Semua organisasi";
  const regionParts = [];
  if (summary?.organization.rtNumber) {
    regionParts.push(`RT ${summary.organization.rtNumber}`);
  }
  if (summary?.organization.rwNumber) {
    regionParts.push(`RW ${summary.organization.rwNumber}`);
  }
  const region = user.region || regionParts.join(" / ") || "Semua wilayah";

  currentUser = { ...user, organizationName, region };
  dashboardData = summary ? {
    organizationName,
    region,
    residents: summary.stats.residents,
    families: summary.stats.families,
    unpaidInvoices: summary.stats.unpaidInvoices,
    cashBalance: summary.stats.cashBalance,
    currentPeriodName: summary.period.name,
    periodId: summary.period.id,
    periods: summary.periods,
    collected: summary.period.collected,
    billed: summary.period.billed,
    paidFamilies: summary.period.paidFamilies,
    pendingPayments: summary.period.pendingPayments,
    summaryAvailable: true
  } : {
    organizationName,
    region,
    summaryAvailable: false
  };
  selectedDashboardPeriodId = summary?.period.id === null || summary?.period.id === undefined
    ? ""
    : String(summary.period.id);
  announcements = announcementResponse.items;
  activities = summary?.activities || [];
  notifications = notificationResponse.items;
  unreadNotificationCount = notificationResponse.unreadCount;
  isConnectedToApi = true;

  updateUserDisplay();
  renderNotifications();
  showDashboard();
}

async function logoutFromApp() {
  if (isConnectedToApi) {
    try {
      await window.RtrwApi.request("/auth/logout", { method: "POST" });
    } catch (error) {
      if (error instanceof window.RtrwApi.ApiError && error.status === 401) {
        if (isConnectedToApi) {
          appShell.hidden = true;
          loginScreen.hidden = false;
          document.querySelector("#login-form").reset();
          closeMobileMenu();
          isConnectedToApi = false;
          showToast("Sesi Anda sudah berakhir. Silakan masuk kembali.");
        }
        return;
      }
      showToast(error.message);
      return;
    }
  }

  appShell.hidden = true;
  loginScreen.hidden = false;
  document.querySelector("#login-form").reset();
  closeMobileMenu();
  isConnectedToApi = false;
}

async function restoreSession() {
  if (window.location.protocol === "file:") {
    return;
  }

  if (
    window.RtrwApi.isNativeApp()
    && (!window.RtrwApi.isConfigured() || !window.RtrwApi.hasSession())
  ) {
    return;
  }

  try {
    const response = await window.RtrwApi.request("/auth/me");
    await openApiDashboard(response.user);
  } catch (error) {
    if (error instanceof window.RtrwApi.ApiError && error.status === 401) {
      return;
    }
    showToast(error.message);
  }
}

function initializeMobileServerSettings() {
  if (!window.RtrwApi.isNativeApp()) {
    return;
  }

  const settings = document.querySelector("#mobile-server-settings");
  const form = document.querySelector("#mobile-server-form");
  const serverUrlInput = document.querySelector("#mobile-server-url");
  const status = document.querySelector("#mobile-server-status");
  const loginButton = document.querySelector("#login-form .login-submit");
  const savedServerUrl = window.RtrwApi.getApiServerUrl();
  settings.hidden = false;
  serverUrlInput.value = savedServerUrl;
  status.textContent = savedServerUrl
    ? `Server tersimpan: ${savedServerUrl}`
    : "Alamat server belum diatur. Atur server sebelum masuk.";
  loginButton.disabled = !window.RtrwApi.isConfigured();

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    try {
      const serverUrl = window.RtrwApi.setApiServerUrl(serverUrlInput.value.trim());
      serverUrlInput.value = serverUrl;
      status.textContent = `Alamat server tersimpan: ${serverUrl}`;
      loginButton.disabled = false;
    } catch (error) {
      status.textContent = error.message;
      loginButton.disabled = !window.RtrwApi.isConfigured();
    }
  });
}

function closeMobileMenu() {
  appShell.classList.remove("sidebar-open");
  document.querySelector("#mobile-menu-toggle").setAttribute("aria-expanded", "false");
}

function setTheme(theme) {
  document.body.dataset.theme = theme;
  document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
    const icon = button.querySelector(".theme-icon");
    const label = button.querySelector(".theme-label");
    const darkMode = theme === "dark";
    icon.textContent = darkMode ? "☀" : "☾";
    label.textContent = darkMode ? "Terang" : "Gelap";
    button.setAttribute("aria-label", `Aktifkan mode ${darkMode ? "terang" : "gelap"}`);
  });
  try {
    window.localStorage.setItem("rtrw-theme", theme);
  } catch (error) {
    showToast("Preferensi tema hanya disimpan selama halaman ini terbuka.");
  }
}

function initializeTheme() {
  let savedTheme = "light";
  try {
    savedTheme = window.localStorage.getItem("rtrw-theme") || "light";
  } catch (error) {
    savedTheme = "light";
  }
  setTheme(savedTheme === "dark" ? "dark" : "light");
}

function showAuthForm(mode) {
  const forms = {
    login: "#login-form",
    register: "#register-form",
    forgot: "#forgot-password-form",
    reset: "#reset-password-form"
  };
  Object.entries(forms).forEach(([formMode, selector]) => {
    document.querySelector(selector).hidden = formMode !== mode;
  });
  document.querySelector("#login-footnote").hidden = mode !== "login";
  document.querySelector(".demo-callout").hidden = mode !== "login";

  const copy = {
    login: ["Selamat datang kembali", "Masuk", "Gunakan email atau nomor telepon yang terdaftar."],
    register: ["Akses warga", "Buat akun", "Isi data akun menggunakan nomor telepon yang sudah terdaftar sebagai warga."],
    forgot: ["Pemulihan akun", "Lupa kata sandi", "Pilih email atau WhatsApp untuk menerima tautan penggantian kata sandi."],
    reset: ["Pemulihan akun", "Ganti kata sandi", "Buat kata sandi baru untuk akun Anda."]
  }[mode];
  document.querySelector("#login-eyebrow").textContent = copy[0];
  document.querySelector("#login-title").textContent = copy[1];
  document.querySelector("#login-intro").textContent = copy[2];
}

let passwordResetToken = null;
function openPasswordResetFromUrl() {
  const resetTokenFromUrl = new URLSearchParams(window.location.hash.slice(1)).get("reset-password");
  if (resetTokenFromUrl === null) {
    return;
  }
  passwordResetToken = resetTokenFromUrl;
  window.history.replaceState(null, "", window.location.pathname);
  showAuthForm("reset");
}
openPasswordResetFromUrl();
window.addEventListener("hashchange", openPasswordResetFromUrl);

document.addEventListener("click", async (event) => {
  const target = event.target;
  if (!(target instanceof Element)) {
    return;
  }

  const residentFilterApply = target.closest("[data-resident-filter-apply]");
  const residentFilterReset = target.closest("[data-resident-filter-reset]");
  if (residentFilterApply || residentFilterReset) {
    if (residentFilterReset) {
      document.querySelectorAll(".resident-filter-grid input, .resident-filter-grid select").forEach((input) => {
        input.value = "";
      });
      const search = document.querySelector("#resource-search");
      if (search) {
        search.value = "";
      }
    }

    const module = modules.find((item) => item.id === activeFeature?.moduleId);
    const feature = module?.features[activeFeature.featureIndex];
    const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
    if (module && feature && endpoint) {
      void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
    }
    return;
  }

  const pageButton = target.closest("[data-page]");
  if (pageButton) {
    const page = pageButton.dataset.page;
    if (page !== "home" && page !== "account" && !getAccessibleModules().some((module) => module.id === page)) {
      return;
    }
    if (page === "account" && !isConnectedToApi) {
      return;
    }
    activePage = page;
    activeFeature = null;
    featureRequestId += 1;
    globalSearch.value = "";
    renderPage();
    closeMobileMenu();
    return;
  }

  const featureButton = target.closest("[data-feature-module]");
  if (featureButton) {
    const moduleId = featureButton.dataset.featureModule;
    const featureIndex = Number(featureButton.dataset.featureIndex);
    if (!canAccessFeature(moduleId, featureIndex)) {
      return;
    }
    activeFeature = {
      moduleId,
      featureIndex
    };
    featureRows = [];
    featureLoading = false;
    featureError = "";
    renderPage();
    pageContent.focus({ preventScroll: true });
    return;
  }

  if (target.closest("[data-resource-refresh]") && activeFeature) {
    const module = modules.find((item) => item.id === activeFeature.moduleId);
    const feature = module?.features[activeFeature.featureIndex];
    const endpoint = resourcePath(activeFeature.moduleId, activeFeature.featureIndex);
    if (module && feature && endpoint) {
      void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
    }
    return;
  }

  const markAllNotificationsButton = target.closest("[data-mark-all-notifications]");
  if (markAllNotificationsButton) {
    markAllNotificationsButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/notifications/read-all", { method: "POST", body: {} });
      await reloadNotifications();
      refreshActiveFeatureData();
      showToast(result.message || "Semua notifikasi ditandai sudah dibaca.");
    } catch (error) {
      markAllNotificationsButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const markNotificationButton = target.closest("[data-mark-notification]");
  if (markNotificationButton) {
    markNotificationButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/notifications/${markNotificationButton.dataset.markNotification}/read`, {
        method: "POST",
        body: {}
      });
      await reloadNotifications();
      refreshActiveFeatureData();
      showToast(result.message || "Notifikasi ditandai sudah dibaca.");
    } catch (error) {
      markNotificationButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const residentEditButton = target.closest("[data-edit-resident]");
  if (residentEditButton) {
    const name = await showAppPrompt("Nama lengkap:", "Ubah Data Warga", residentEditButton.dataset.residentName || "", "Nama lengkap");
    if (name === null) {
      return;
    }
    const phone = await showAppPrompt("Nomor telepon:", "Ubah Data Warga", residentEditButton.dataset.residentPhone || "", "Nomor telepon");
    if (phone === null) {
      return;
    }
    residentEditButton.disabled = true;
    try {
      await window.RtrwApi.request(`/residents/${residentEditButton.dataset.editResident}`, {
        method: "PATCH",
        body: {
          name: name.trim(),
          phone: phone.trim(),
          organizationId: Number(residentEditButton.dataset.residentOrganization)
        }
      });
      showToast("Data warga berhasil diperbarui.");
      refreshActiveFeatureData();
    } catch (error) {
      residentEditButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const familyEditButton = target.closest("[data-edit-family]");
  if (familyEditButton) {
    const form = document.querySelector("#family-edit-form");
    form.elements.familyId.value = familyEditButton.dataset.editFamily;
    form.elements.organizationId.value = familyEditButton.dataset.familyOrganization;
    form.elements.address.value = familyEditButton.dataset.familyAddress || "";
    form.elements.houseNumber.value = familyEditButton.dataset.familyHouseNumber || "";
    form.elements.kelurahan.value = familyEditButton.dataset.familyKelurahan || "";
    form.elements.kecamatan.value = familyEditButton.dataset.familyKecamatan || "";
    form.elements.city.value = familyEditButton.dataset.familyCity || "";
    form.elements.postalCode.value = familyEditButton.dataset.familyPostalCode || "";
    form.elements.housingType.value = familyEditButton.dataset.familyHousingType || "milik_sendiri";
    await loadFamilyRegionSelectors("family-edit-rw", "family-edit-rt", familyEditButton.dataset.familyRt);
    document.querySelector("#family-edit-dialog").showModal();
    return;
  }

  if (target.closest("[data-close-family-edit]")) {
    document.querySelector("#family-edit-dialog").close();
    return;
  }

  const contentEditButton = target.closest("[data-edit-announcement], [data-edit-activity]");
  if (contentEditButton) {
    const isAnnouncement = contentEditButton.hasAttribute("data-edit-announcement");
    const currentTitle = isAnnouncement
      ? contentEditButton.dataset.announcementTitle
      : contentEditButton.dataset.activityTitle;
    const title = await showAppPrompt("Judul:", "Ubah Konten", currentTitle || "", "Judul");
    if (title === null) {
      return;
    }
    const currentBody = isAnnouncement
      ? contentEditButton.dataset.announcementBody
      : contentEditButton.dataset.activityDescription;
    const bodyText = await showAppPrompt(isAnnouncement ? "Isi pengumuman:" : "Deskripsi kegiatan:", "Ubah Konten", currentBody || "", "Konten");
    if (bodyText === null) {
      return;
    }
    contentEditButton.disabled = true;
    try {
      const requestBody = isAnnouncement
        ? {
          title: title.trim(),
          body: bodyText.trim(),
          organizationId: Number(contentEditButton.dataset.announcementOrganization),
          rtId: contentEditButton.dataset.announcementRt ? Number(contentEditButton.dataset.announcementRt) : null,
          publishAt: contentEditButton.dataset.announcementPublish || null,
          expiresAt: contentEditButton.dataset.announcementExpires || null
        }
        : {
          title: title.trim(),
          description: bodyText.trim(),
          organizationId: Number(contentEditButton.dataset.activityOrganization),
          rtId: contentEditButton.dataset.activityRt ? Number(contentEditButton.dataset.activityRt) : null,
          type: contentEditButton.dataset.activityType,
          startAt: contentEditButton.dataset.activityStart,
          endAt: contentEditButton.dataset.activityEnd || null,
          location: contentEditButton.dataset.activityLocation || ""
        };
      const endpoint = isAnnouncement
        ? `/announcements/${contentEditButton.dataset.editAnnouncement}`
        : `/activities/${contentEditButton.dataset.editActivity}`;
      await window.RtrwApi.request(endpoint, { method: "PATCH", body: requestBody });
      showToast(isAnnouncement ? "Pengumuman berhasil diperbarui." : "Kegiatan berhasil diperbarui.");
      refreshActiveFeatureData();
    } catch (error) {
      contentEditButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const deleteActionButton = target.closest("[data-delete-resident], [data-delete-family], [data-delete-announcement], [data-delete-activity]");
  if (deleteActionButton) {
    const residentId = deleteActionButton.dataset.deleteResident;
    const familyId = deleteActionButton.dataset.deleteFamily;
    const announcementId = deleteActionButton.dataset.deleteAnnouncement;
    const activityId = deleteActionButton.dataset.deleteActivity;
    const entityName = residentId ? "data warga" : familyId ? "keluarga" : announcementId ? "pengumuman" : "kegiatan";
    if (!(await showAppConfirm(`Apakah Anda yakin ingin mengarsipkan ${entityName} ini?`, "Arsipkan Data"))) {
      return;
    }
    const organizationId = Number(
      deleteActionButton.dataset.residentOrganization
      || deleteActionButton.dataset.familyOrganization
      || deleteActionButton.dataset.announcementOrganization
      || deleteActionButton.dataset.activityOrganization
    );
    const endpoint = residentId ? `/residents/${residentId}`
      : familyId ? `/families/${familyId}`
        : announcementId ? `/announcements/${announcementId}`
          : `/activities/${activityId}`;
    deleteActionButton.disabled = true;
    try {
      await window.RtrwApi.request(`${endpoint}?organizationId=${organizationId}`, { method: "DELETE" });
      showToast(`${entityName.charAt(0).toLocaleUpperCase("id-ID")}${entityName.slice(1)} berhasil diarsipkan.`);
      refreshActiveFeatureData();
    } catch (error) {
      deleteActionButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const cancelInvoiceButton = target.closest("[data-cancel-invoice]");
  if (cancelInvoiceButton) {
    if (!(await showAppConfirm("Batalkan tagihan ini? Riwayat yang sudah memiliki pembayaran tidak dapat dibatalkan.", "Batalkan Tagihan"))) {
      return;
    }
    cancelInvoiceButton.disabled = true;
    try {
      await window.RtrwApi.request(
        `/invoices/${cancelInvoiceButton.dataset.cancelInvoice}?organizationId=${Number(cancelInvoiceButton.dataset.invoiceOrganization)}`,
        { method: "DELETE" }
      );
      showToast("Tagihan berhasil dibatalkan.");
      refreshActiveFeatureData();
    } catch (error) {
      cancelInvoiceButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const feeCategoryEditButton = target.closest("[data-edit-fee-category]");
  if (feeCategoryEditButton) {
    const name = await showAppPrompt("Nama kategori:", "Ubah Kategori", feeCategoryEditButton.dataset.categoryName || "", "Nama");
    if (name === null) {
      return;
    }
    const type = await showAppPrompt(
      "Jenis iuran (wajib atau sukarela):",
      "Ubah Kategori",
      feeCategoryEditButton.dataset.categoryType || "wajib"
    );
    if (type === null) {
      return;
    }
    if (!["wajib", "sukarela"].includes(type)) {
      showToast("Jenis iuran tidak valid.");
      return;
    }
    const description = await showAppPrompt("Deskripsi:", "Ubah Kategori", feeCategoryEditButton.dataset.categoryDescription || "", "Deskripsi");
    if (description === null) {
      return;
    }
    feeCategoryEditButton.disabled = true;
    try {
      await window.RtrwApi.request(
        `/fee-categories/${feeCategoryEditButton.dataset.editFeeCategory}?organizationId=${Number(feeCategoryEditButton.dataset.categoryOrganization)}`,
        {
          method: "PATCH",
          body: { name: name.trim(), type, description: description.trim() }
        }
      );
      showToast("Kategori iuran berhasil diperbarui.");
      refreshActiveFeatureData();
    } catch (error) {
      feeCategoryEditButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const feeRuleEditButton = target.closest("[data-edit-fee-rule]");
  if (feeRuleEditButton) {
    const amount = await showAppPrompt("Nominal tarif (Rp):", "Ubah Tarif", feeRuleEditButton.dataset.feeRuleAmount || "", "Nominal");
    if (amount === null) {
      return;
    }
    if (!/^[0-9]+(?:\.[0-9]{1,2})?$/.test(amount.trim()) || Number(amount) <= 0) {
      showToast("Nominal tarif harus berupa angka positif (maksimal dua angka desimal).");
      return;
    }
    feeRuleEditButton.disabled = true;
    try {
      await window.RtrwApi.request(
        `/fee-rules/${feeRuleEditButton.dataset.editFeeRule}?organizationId=${Number(feeRuleEditButton.dataset.feeRuleOrganization)}`,
        { method: "PATCH", body: { amount: Number(amount) } }
      );
      showToast("Tarif iuran berhasil diperbarui.");
      refreshActiveFeatureData();
    } catch (error) {
      feeRuleEditButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const feeRuleButton = target.closest("[data-deactivate-fee-rule]");
  const feeCategoryButton = target.closest("[data-deactivate-category]");
  const feeEntityButton = feeRuleButton || feeCategoryButton;
  if (feeEntityButton) {
    const isRule = Boolean(feeRuleButton);
    const entityId = isRule
      ? feeRuleButton.dataset.deactivateFeeRule
      : feeCategoryButton.dataset.deactivateCategory;
    const organizationId = Number(
      isRule ? feeRuleButton.dataset.feeRuleOrganization : feeCategoryButton.dataset.categoryOrganization
    );
    const entityName = isRule ? "aturan tarif" : "kategori iuran";
    if (!(await showAppConfirm(`Nonaktifkan ${entityName} ini? Riwayat tagihan yang sudah dibuat tidak akan berubah.`, "Nonaktifkan"))) {
      return;
    }
    feeEntityButton.disabled = true;
    try {
      await window.RtrwApi.request(
        `/${isRule ? "fee-rules" : "fee-categories"}/${entityId}?organizationId=${organizationId}`,
        { method: "DELETE" }
      );
      showToast(`${entityName.charAt(0).toLocaleUpperCase("id-ID")}${entityName.slice(1)} berhasil dinonaktifkan.`);
      refreshActiveFeatureData();
    } catch (error) {
      feeEntityButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const exportButton = target.closest("[data-export-report]");
  if (exportButton) {
    void exportReports(exportButton.dataset.exportReport);
    return;
  }

  const resourceExportButton = target.closest("[data-export-resource]");
  if (resourceExportButton) {
    void exportResourceCsv(resourceExportButton);
    return;
  }

  if (target.closest("[data-refresh-backups]")) {
    void loadBackupWorkspace();
    return;
  }

  const createBackupButton = target.closest("[data-create-backup]");
  if (createBackupButton) {
    if (!(await showAppConfirm("Buat backup terenkripsi untuk seluruh database sekarang?", "Buat Backup"))) {
      return;
    }
    createBackupButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/backups", {
        method: "POST",
        body: {},
        timeoutMs: 300000
      });
      showToast(`Backup berhasil dibuat (${formatFileSize(result.backup.size)}).`);
      await loadBackupWorkspace();
    } catch (error) {
      showToast(error.message);
    } finally {
      createBackupButton.disabled = false;
    }
    return;
  }

  const downloadBackupButton = target.closest("[data-download-backup]");
  if (downloadBackupButton) {
    downloadBackupButton.disabled = true;
    try {
      const backupId = Number(downloadBackupButton.dataset.downloadBackup);
      const blob = await window.RtrwApi.download(`/backups/${backupId}/download`);
      saveBlob(blob, `rtrw-backup-${backupId}.json.enc`);
      showToast("Backup terenkripsi berhasil diunduh.");
    } catch (error) {
      showToast(error.message);
    } finally {
      downloadBackupButton.disabled = false;
    }
    return;
  }

  const restoreBackupButton = target.closest("[data-restore-backup]");
  if (restoreBackupButton) {
    const backupId = Number(restoreBackupButton.dataset.restoreBackup);
    if (!(await showAppConfirm(`Pemulihan dari backup #${backupId} akan mengganti seluruh data aktif dalam database. Backup pengaman akan dibuat terlebih dahulu. Lanjutkan?`, "Pulihkan Database"))) {
      return;
    }
    restoreBackupButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/backups/${backupId}/restore`, {
        method: "POST",
        body: { confirmation: "PULIHKAN DATABASE" },
        timeoutMs: 300000
      });
      showToast(result.message || "Database berhasil dipulihkan.");
      window.setTimeout(() => window.location.reload(), 1500);
    } catch (error) {
      showToast(error.message);
    } finally {
      restoreBackupButton.disabled = false;
    }
    return;
  }

  const approvalButton = target.closest("[data-approve-registration]");
  if (approvalButton) {
    if (!(await showAppConfirm("Setujui pendaftaran ini sebagai akun Warga?", "Setujui Pendaftaran"))) {
      return;
    }
    approvalButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/registrations/${approvalButton.dataset.approveRegistration}/approve`, {
        method: "POST",
        body: {}
      });
      showToast(result.message || "Pendaftaran disetujui.");
      const module = modules.find((item) => item.id === activeFeature?.moduleId);
      const feature = module?.features[activeFeature?.featureIndex];
      const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
      if (module && feature && endpoint) {
        void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
      }
    } catch (error) {
      approvalButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const rejectRegistrationButton = target.closest("[data-reject-registration]");
  if (rejectRegistrationButton) {
    if (!(await showAppConfirm("Tolak pendaftaran ini? Akun akan dinonaktifkan dan tidak dapat masuk.", "Tolak Pendaftaran"))) {
      return;
    }
    rejectRegistrationButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/registrations/${rejectRegistrationButton.dataset.rejectRegistration}/reject`, {
        method: "POST",
        body: {}
      });
      showToast(result.message || "Pendaftaran ditolak.");
      refreshActiveFeatureData();
    } catch (error) {
      rejectRegistrationButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const revokeSessionButton = target.closest("[data-revoke-session]");
  if (revokeSessionButton) {
    if (!(await showAppConfirm("Cabut sesi perangkat ini? Perangkat tersebut harus masuk kembali.", "Cabut Sesi"))) {
      return;
    }
    revokeSessionButton.disabled = true;
    try {
      const sessionId = Number(revokeSessionButton.dataset.revokeSession);
      const result = await window.RtrwApi.request(`/sessions/${sessionId}/revoke`, {
        method: "POST",
        body: {}
      });
      showToast(result.message || "Sesi perangkat berhasil dicabut.");
      refreshActiveFeatureData();
    } catch (error) {
      revokeSessionButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const complaintStatusButton = target.closest("[data-complaint-status]");
  if (complaintStatusButton) {
    const approvalDecision = ["setuju", "tolak"].includes(complaintStatusButton.dataset.complaintStatus);
    const response = await showAppPrompt(
      approvalDecision ? "Catatan keputusan untuk pelapor (opsional):" : "Tanggapan untuk pelapor (opsional):",
      approvalDecision ? "Persetujuan Pengaduan" : "Tanggapan Pengaduan",
      "",
      "Tanggapan"
    );
    if (response === null) {
      return;
    }
    complaintStatusButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/complaints/${complaintStatusButton.dataset.complaintId}/decision`, {
        method: "POST",
        body: {
          status: complaintStatusButton.dataset.complaintStatus,
          organizationId: Number(complaintStatusButton.dataset.complaintOrganization),
          response: response.trim()
        }
      });
      showToast(result.message || (approvalDecision ? "Keputusan pengaduan berhasil disimpan." : "Tindak lanjut pengaduan berhasil disimpan."));
      refreshActiveFeatureData();
    } catch (error) {
      complaintStatusButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const mutationDecisionButton = target.closest("[data-mutation-decision]");
  if (mutationDecisionButton) {
    const decision = mutationDecisionButton.dataset.mutationDecision;
    const note = await showAppPrompt(
      "Catatan keputusan (opsional):",
      "Persetujuan Mutasi",
      "",
      "Catatan"
    );
    if (note === null) {
      return;
    }
    mutationDecisionButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/mutations/${mutationDecisionButton.dataset.mutationId}/decision`, {
        method: "POST",
        body: {
          keputusan: decision,
          catatan: note.trim(),
          organizationId: Number(mutationDecisionButton.dataset.mutationOrganization)
        }
      });
      showToast(result.message || "Keputusan mutasi berhasil disimpan.");
      refreshActiveFeatureData();
    } catch (error) {
      mutationDecisionButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const activityAttendanceButton = target.closest("[data-activity-attendance]");
  if (activityAttendanceButton) {
    activityAttendanceButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/activities/${activityAttendanceButton.dataset.activityId}/attendance`, {
        method: "POST",
        body: {
          status: activityAttendanceButton.dataset.activityAttendance,
          organizationId: Number(activityAttendanceButton.dataset.activityOrganization)
        }
      });
      showToast(result.message || "Konfirmasi kehadiran berhasil disimpan.");
      refreshActiveFeatureData();
    } catch (error) {
      activityAttendanceButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const surveyAnswerButton = target.closest("[data-survey-answer]");
  if (surveyAnswerButton) {
    const ratingInput = await showAppPrompt("Berikan penilaian dari 1 sampai 5:", "Survei Kepuasan", "5", "Penilaian");
    if (ratingInput === null) {
      return;
    }
    const rating = Number(ratingInput);
    if (!Number.isInteger(rating) || rating < 1 || rating > 5) {
      showToast("Penilaian harus berupa angka 1 sampai 5.");
      return;
    }
    const comment = await showAppPrompt("Komentar (opsional):", "Survei Kepuasan", "", "Komentar");
    if (comment === null) {
      return;
    }
    surveyAnswerButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/surveys/${surveyAnswerButton.dataset.surveyAnswer}/responses`, {
        method: "POST",
        body: {
          rating,
          comment: comment.trim(),
          organizationId: Number(surveyAnswerButton.dataset.surveyOrganization)
        }
      });
      showToast(result.message || "Jawaban survei berhasil disimpan.");
      refreshActiveFeatureData();
    } catch (error) {
      surveyAnswerButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const paymentDecisionButton = target.closest("[data-payment-decision]");
  if (paymentDecisionButton) {
    const decision = paymentDecisionButton.dataset.paymentDecision;
    const action = decision === "setuju" ? "memverifikasi" : "menolak";
    if (!(await showAppConfirm(`Apakah Anda yakin ${action} pembayaran ini?`, "Keputusan Pembayaran"))) {
      return;
    }
    paymentDecisionButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/payments/${paymentDecisionButton.dataset.paymentId}/decision`, {
        method: "POST",
        body: { keputusan: decision, catatan: "" }
      });
      showToast(result.message || "Keputusan pembayaran berhasil disimpan.");
      refreshActiveFeatureData();
    } catch (error) {
      paymentDecisionButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  const paymentReceiptButton = target.closest("[data-payment-receipt]");
  if (paymentReceiptButton) {
    paymentReceiptButton.disabled = true;
    try {
      const receipt = await window.RtrwApi.request(
        `/payments/${paymentReceiptButton.dataset.paymentReceipt}/receipt?organizationId=${Number(paymentReceiptButton.dataset.paymentOrganization)}`
      );
      const receiptHtml = `<!doctype html><html lang="id"><meta charset="utf-8"><title>Kuitansi ${escapeHtml(receipt.number)}</title><body><main><h1>Kuitansi Pembayaran</h1><p>Nomor: ${escapeHtml(receipt.number)}</p><p>Nama: ${escapeHtml(receipt.residentName)}</p><p>Tagihan: ${escapeHtml(receipt.invoiceNumber)}</p><p>Nominal: ${escapeHtml(formatRupiah(receipt.amount))}</p><p>Metode: ${escapeHtml(receipt.method)}</p><p>Dibayar: ${escapeHtml(receipt.paidAt)}</p><p>Diterbitkan: ${escapeHtml(receipt.issuedAt)}</p></main></body></html>`;
      saveBlob(new Blob([receiptHtml], { type: "text/html;charset=utf-8" }), `kuitansi-${receipt.number}.html`);
      showToast("Kuitansi berhasil diunduh.");
    } catch (error) {
      showToast(error.message);
    } finally {
      paymentReceiptButton.disabled = false;
    }
    return;
  }

  const letterDecisionButton = target.closest("[data-letter-decision]");
  if (letterDecisionButton) {
    const decision = letterDecisionButton.dataset.letterDecision;
    const label = decision === "setuju" ? "menyetujui" : "menolak";
    if (!(await showAppConfirm(`Apakah Anda yakin ${label} pengajuan surat ini?`, "Keputusan Surat"))) {
      return;
    }
    letterDecisionButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(`/letters/${letterDecisionButton.dataset.letterId}/decision`, {
        method: "POST",
        body: { keputusan: decision }
      });
      showToast(result.message || "Keputusan surat berhasil disimpan.");
      if (result.letterId) {
        try {
          const pdfBlob = await window.RtrwApi.download(`/letters/${letterDecisionButton.dataset.letterId}/pdf`);
          saveBlob(pdfBlob, `surat-${result.letterNumber || letterDecisionButton.dataset.letterId}.pdf`);
          showToast(`Surat disetujui, bernomor ${result.letterNumber || "-"}, dan PDF telah diunduh.`);
        } catch (downloadError) {
          showToast(downloadError.message);
        }
      }
      const module = modules.find((item) => item.id === activeFeature?.moduleId);
      const feature = module?.features[activeFeature?.featureIndex];
      const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
      if (module && feature && endpoint) {
        void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
      }
    } catch (error) {
      letterDecisionButton.disabled = false;
      showToast(error.message);
    }
    return;
  }

  if (target.closest("#show-register")) {
    showAuthForm("register");
    return;
  }

  if (target.closest("#show-login")) {
    showAuthForm("login");
    return;
  }

  if (target.closest("#forgot-password")) {
    showAuthForm("forgot");
    return;
  }

  if (target.closest("#back-to-login-from-forgot, #back-to-login-from-reset")) {
    showAuthForm("login");
    return;
  }

  if (target.closest("[data-theme-toggle]")) {
    setTheme(document.body.dataset.theme === "dark" ? "light" : "dark");
    return;
  }

  if (target.closest("#notification-toggle")) {
    const popover = document.querySelector("#notification-popover");
    const isOpen = !popover.hidden;
    popover.hidden = isOpen;
    document.querySelector("#notification-toggle").setAttribute("aria-expanded", String(!isOpen));
    return;
  }

  if (target.closest("#mobile-menu-toggle")) {
    const isOpen = appShell.classList.toggle("sidebar-open");
    document.querySelector("#mobile-menu-toggle").setAttribute("aria-expanded", String(isOpen));
    return;
  }

  if (target.closest("#sidebar-backdrop")) {
    closeMobileMenu();
    return;
  }

  if (target.closest("#logout-button")) {
    void logoutFromApp();
    return;
  }

  if (!target.closest(".notification-wrap")) {
    const popover = document.querySelector("#notification-popover");
    popover.hidden = true;
    document.querySelector("#notification-toggle").setAttribute("aria-expanded", "false");
  }
});

document.querySelector("#login-form").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const submitButton = form.querySelector(".login-submit");
  const identity = form.elements.identity.value.trim();
  const password = form.elements.password.value;

  submitButton.disabled = true;
  submitButton.textContent = "Memeriksa...";
  try {
    const response = await window.RtrwApi.request("/auth/login", {
      method: "POST",
      body: { identity, password }
    });
    await openApiDashboard(response.user);
  } catch (error) {
    showToast(error.message);
  } finally {
    submitButton.disabled = window.RtrwApi.isNativeApp() && !window.RtrwApi.isConfigured();
    submitButton.textContent = "Masuk";
  }
});

document.querySelector("#family-edit-form").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const submitButton = form.querySelector('button[type="submit"]');
  submitButton.disabled = true;
  try {
    await window.RtrwApi.request(`/families/${Number(form.elements.familyId.value)}`, {
      method: "PATCH",
      body: {
        organizationId: Number(form.elements.organizationId.value),
        rtId: Number(form.elements.rtId.value),
        address: form.elements.address.value.trim(),
        houseNumber: form.elements.houseNumber.value.trim(),
        kelurahan: form.elements.kelurahan.value.trim(),
        kecamatan: form.elements.kecamatan.value.trim(),
        city: form.elements.city.value.trim(),
        postalCode: form.elements.postalCode.value.trim(),
        housingType: form.elements.housingType.value
      }
    });
    document.querySelector("#family-edit-dialog").close();
    showToast("Data keluarga berhasil diperbarui.");
    refreshActiveFeatureData();
  } catch (error) {
    showToast(error.message);
  } finally {
    submitButton.disabled = false;
  }
});

document.querySelector("#register-form").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const password = form.elements.password;
  const passwordConfirm = form.elements.passwordConfirm;
  passwordConfirm.setCustomValidity(password.value === passwordConfirm.value ? "" : "Konfirmasi kata sandi tidak sama.");
  if (!form.reportValidity()) {
    return;
  }
  const submitButton = form.querySelector("button[type=submit]");
  submitButton.disabled = true;
  submitButton.textContent = "Mengirim...";
  try {
    const result = await window.RtrwApi.request("/auth/register", {
      method: "POST",
      body: {
        name: form.elements.name.value.trim(),
        email: form.elements.email.value.trim(),
        phone: form.elements.phone.value.trim(),
        password: password.value
      }
    });
    form.reset();
    document.querySelector("#show-login").click();
    showToast(result.message || "Pendaftaran terkirim dan menunggu persetujuan.");
  } catch (error) {
    showToast(error.message);
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = "Daftar akun";
  }
});

document.querySelector("#register-form").addEventListener("input", (event) => {
  if (event.target.name === "password" || event.target.name === "passwordConfirm") {
    const form = event.currentTarget;
    const passwordConfirm = form.elements.passwordConfirm;
    passwordConfirm.setCustomValidity(
      passwordConfirm.value === "" || form.elements.password.value === passwordConfirm.value
        ? ""
        : "Konfirmasi kata sandi tidak sama."
    );
  }
});

const resetChannel = document.querySelector("#reset-channel");
const resetIdentity = document.querySelector("#reset-identity");
function updateResetIdentityInput() {
  const isEmail = resetChannel.value === "email";
  resetIdentity.type = isEmail ? "email" : "tel";
  resetIdentity.autocomplete = isEmail ? "email" : "tel";
  resetIdentity.placeholder = isEmail ? "nama@email.com" : "08xxxxxxxxxx";
}
resetChannel.addEventListener("change", updateResetIdentityInput);
updateResetIdentityInput();

document.querySelector("#forgot-password-form").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const submitButton = form.querySelector("button[type=submit]");
  submitButton.disabled = true;
  submitButton.textContent = "Mengirim...";
  try {
    const result = await window.RtrwApi.request("/auth/password-reset/request", {
      method: "POST",
      body: {
        identity: form.elements.identity.value.trim(),
        channel: form.elements.channel.value
      }
    });
    showToast(result.message || "Jika kontak cocok dengan akun aktif, tautan akan dikirim.");
    showAuthForm("login");
  } catch (error) {
    showToast(error.message);
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = "Kirim tautan";
  }
});

document.querySelector("#reset-password-form").addEventListener("input", (event) => {
  if (event.target.name === "newPassword" || event.target.name === "passwordConfirm") {
    const form = event.currentTarget;
    const passwordConfirm = form.elements.passwordConfirm;
    passwordConfirm.setCustomValidity(
      passwordConfirm.value === "" || form.elements.newPassword.value === passwordConfirm.value
        ? ""
        : "Konfirmasi kata sandi tidak sama."
    );
  }
});

document.querySelector("#reset-password-form").addEventListener("submit", async (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const password = form.elements.newPassword;
  const passwordConfirm = form.elements.passwordConfirm;
  passwordConfirm.setCustomValidity(password.value === passwordConfirm.value ? "" : "Konfirmasi kata sandi tidak sama.");
  if (!form.reportValidity()) {
    return;
  }

  const submitButton = form.querySelector("button[type=submit]");
  submitButton.disabled = true;
  submitButton.textContent = "Menyimpan...";
  try {
    const result = await window.RtrwApi.request("/auth/password-reset/complete", {
      method: "POST",
      body: { token: passwordResetToken, newPassword: password.value }
    });
    passwordResetToken = null;
    form.reset();
    showAuthForm("login");
    showToast(result.message || "Kata sandi berhasil diganti. Silakan masuk kembali.");
  } catch (error) {
    showToast(error.message);
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = "Ganti kata sandi";
  }
});

document.querySelector("#demo-login").addEventListener("click", openDemoDashboard);

document.querySelector("#toggle-password").addEventListener("click", (event) => {
  const passwordInput = document.querySelector("#login-password");
  const showPassword = passwordInput.type === "password";
  passwordInput.type = showPassword ? "text" : "password";
  event.currentTarget.textContent = showPassword ? "Sembunyikan" : "Tampilkan";
  event.currentTarget.setAttribute("aria-label", `${showPassword ? "Sembunyikan" : "Tampilkan"} kata sandi`);
});

document.querySelector("#toggle-register-password").addEventListener("click", (event) => {
  const passwordInputs = [
    document.querySelector("#register-password"),
    document.querySelector("#register-password-confirm")
  ];
  const showPassword = passwordInputs[0].type === "password";
  passwordInputs.forEach((input) => {
    input.type = showPassword ? "text" : "password";
  });
  event.currentTarget.textContent = showPassword ? "Sembunyikan" : "Tampilkan";
  event.currentTarget.setAttribute("aria-label", `${showPassword ? "Sembunyikan" : "Tampilkan"} kata sandi`);
});

document.querySelector("#toggle-reset-password").addEventListener("click", (event) => {
  const passwordInputs = [
    document.querySelector("#reset-new-password"),
    document.querySelector("#reset-password-confirm")
  ];
  const showPassword = passwordInputs[0].type === "password";
  passwordInputs.forEach((input) => {
    input.type = showPassword ? "text" : "password";
  });
  event.currentTarget.textContent = showPassword ? "Sembunyikan" : "Tampilkan";
  event.currentTarget.setAttribute("aria-label", `${showPassword ? "Sembunyikan" : "Tampilkan"} kata sandi baru`);
});

globalSearch.addEventListener("input", () => {
  if (!appShell.hidden) {
    renderPage();
  }
});

pageContent.addEventListener("input", (event) => {
  if (event.target instanceof HTMLInputElement && event.target.id === "resource-search") {
    const container = document.querySelector("#resource-data");
    const module = modules.find((item) => item.id === activeFeature?.moduleId);
    const feature = module?.features[activeFeature.featureIndex];
    const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
    if (container && module && feature && endpoint) {
      container.innerHTML = renderWorkspaceData(module, feature, endpoint);
    }
  }
});

pageContent.addEventListener("change", (event) => {
  if (!(event.target instanceof HTMLSelectElement)) {
    return;
  }
  if (event.target.hasAttribute("data-dashboard-period-filter")) {
    void changeDashboardPeriod(event.target.value);
    return;
  }
  if (event.target.id === "payment-method") {
    const reference = document.querySelector("#payment-reference");
    reference.required = event.target.value === "transfer";
    return;
  }
  if (event.target.id === "cash-transaction-type") {
    const categoryField = document.querySelector("#cash-category-field");
    const category = document.querySelector("#cash-transaction-category");
    const isExpense = event.target.value === "keluar";
    categoryField.hidden = !isExpense;
    category.required = isExpense;
    category.disabled = isExpense && category.options.length <= 1;
    return;
  }
  if (event.target.id === "assignment-role") {
    const roleCode = event.target.selectedOptions[0]?.dataset.roleCode;
    const region = document.querySelector("#assignment-region");
    const regionLabel = document.querySelector("#assignment-region-label");
    const needsOrganization = roleCode !== "super_admin";
    region.required = needsOrganization;
    region.disabled = needsOrganization && region.options.length <= 1;
    regionLabel.textContent = roleCode === "ketua_rt"
      ? "Pilih organisasi dan RT"
      : roleCode === "ketua_rw"
        ? "Pilih organisasi dan RW"
        : "Pilih organisasi";
    return;
  }
  if (event.target.id === "invoice-family") {
    const organizationId = event.target.selectedOptions[0]?.dataset.organizationId;
    ["invoice-period", "invoice-category"].forEach((selectId) => {
      const select = document.querySelector(`#${selectId}`);
      if (!select) {
        return;
      }
      Array.from(select.options).forEach((option, index) => {
        option.hidden = index > 0 && organizationId
          && option.dataset.organizationId !== organizationId;
      });
      if (select.selectedOptions[0]?.hidden) {
        select.value = "";
      }
    });
    return;
  }
  if (event.target.id === "fee-rule-category") {
    const organizationId = event.target.selectedOptions[0]?.dataset.organizationId;
    const region = document.querySelector("#fee-rule-rt");
    if (!region) {
      return;
    }
    Array.from(region.options).forEach((option, index) => {
      option.hidden = index > 0 && organizationId
        && option.dataset.organizationId !== organizationId;
    });
    if (region.selectedOptions[0]?.hidden) {
      region.value = "";
    }
  }
});

pageContent.addEventListener("submit", async (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) {
    return;
  }
  event.preventDefault();

  if (form.id === "backup-schedule-form") {
    const submitButton = form.querySelector("button[type=submit]");
    submitButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/backups/schedule", {
        method: "PUT",
        body: {
          enabled: form.elements.enabled.checked,
          frequency: form.elements.frequency.value,
          weekday: Number(form.elements.weekday.value),
          time: form.elements.time.value
        }
      });
      document.querySelector("#backup-schedule-status").textContent = "Jadwal backup berhasil disimpan.";
      showToast(result.message || "Jadwal backup berhasil disimpan.");
    } catch (error) {
      document.querySelector("#backup-schedule-status").textContent = error.message;
      showToast(error.message);
    } finally {
      submitButton.disabled = false;
    }
    return;
  }

  if (form.id === "letter-request-form") {
    const submitButton = form.querySelector("button[type=submit]");
    submitButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/letters", {
        method: "POST",
        body: {
          jenisSuratId: Number(form.elements.jenisSuratId.value),
          keperluan: form.elements.keperluan.value.trim()
        }
      });
      showToast(result.message || "Pengajuan surat berhasil dikirim.");
      form.reset();
      const module = modules.find((item) => item.id === activeFeature?.moduleId);
      const feature = module?.features[activeFeature?.featureIndex];
      const endpoint = activeFeature ? resourcePath(activeFeature.moduleId, activeFeature.featureIndex) : null;
      if (module && feature && endpoint) {
        void loadFeatureData(module, feature, activeFeature.featureIndex, endpoint);
      }
    } catch (error) {
      showToast(error.message);
    } finally {
      submitButton.disabled = false;
    }
    return;
  }

  const workspaceFormConfig = {
    "survey-create-form": {
      endpoint: "/surveys",
      permission: "warga.read",
      body: () => ({
        organizationId: operationOrganizationId(form, "survey-organization"),
        title: form.elements.title.value.trim(),
        description: form.elements.description.value.trim(),
        startsAt: form.elements.startsAt.value,
        endsAt: form.elements.endsAt.value,
        anonymous: form.elements.anonymous.checked
      }),
      success: "Survei kepuasan warga berhasil diterbitkan."
    },
    "resident-create-form": {
      endpoint: "/residents",
      permission: "warga.create",
      body: () => ({
        familyNumber: form.elements.familyNumber.value.trim(),
        organizationId: operationOrganizationId(form, "organizationId"),
        nik: form.elements.nik.value.trim(),
        name: form.elements.name.value.trim(),
        sex: form.elements.sex.value,
        relationship: form.elements.relationship.value,
        birthPlace: form.elements.birthPlace.value.trim(),
        birthDate: form.elements.birthDate.value,
        occupation: form.elements.occupation.value.trim(),
        phone: form.elements.phone.value.trim()
      }),
      success: "Data warga berhasil ditambahkan."
    },
    "family-create-form": {
      endpoint: "/families",
      permission: "keluarga.create",
      body: () => ({
        rtId: Number(form.elements.rtId.value),
        organizationId: operationOrganizationId(form, "rtId"),
        familyNumber: form.elements.familyNumber.value.trim(),
        address: form.elements.address.value.trim(),
        houseNumber: form.elements.houseNumber.value.trim(),
        kelurahan: form.elements.kelurahan.value.trim(),
        kecamatan: form.elements.kecamatan.value.trim(),
        city: form.elements.city.value.trim(),
        postalCode: form.elements.postalCode.value.trim(),
        housingType: form.elements.housingType.value
      }),
      success: "Data keluarga berhasil ditambahkan."
    },
    "rw-create-form": {
      endpoint: "/regions/rw",
      permission: "wilayah.create",
      body: () => ({
        organizationId: operationOrganizationId(form, "rw-organization"),
        number: form.elements.number.value.trim(),
        chairName: form.elements.chairName.value.trim()
      }),
      success: "Data RW berhasil ditambahkan."
    },
    "rt-create-form": {
      endpoint: "/regions/rt",
      permission: "wilayah.create",
      body: () => ({
        organizationId: operationOrganizationId(form, "rt-rw"),
        rwId: Number(form.elements.rwId.value),
        number: form.elements.number.value.trim(),
        chairName: form.elements.chairName.value.trim()
      }),
      success: "Data RT berhasil ditambahkan."
    },
    "resident-mutation-form": {
      endpoint: "/mutations",
      permission: "mutasi_warga.create",
      body: () => ({
        residentId: Number(form.elements.residentId.value),
        organizationId: operationOrganizationId(form, "residentId"),
        type: form.elements.type.value,
        effectiveDate: form.elements.effectiveDate.value,
        originDestination: form.elements.originDestination.value.trim(),
        note: form.elements.note.value.trim()
      }),
      success: "Mutasi warga berhasil dicatat."
    },
    "invoice-create-form": {
      endpoint: "/invoices",
      permission: "tagihan.create",
      body: () => ({
        familyId: Number(form.elements.familyId.value),
        organizationId: operationOrganizationId(form, "familyId"),
        periodId: Number(form.elements.periodId.value),
        categoryId: Number(form.elements.categoryId.value),
        amount: Number(form.elements.amount.value),
        dueDate: form.elements.dueDate.value,
        description: form.elements.description.value.trim()
      }),
      success: "Tagihan berhasil dibuat."
    },
    "billing-period-form": {
      endpoint: "/billing-periods",
      permission: "tagihan.create",
      body: () => ({
        organizationId: operationOrganizationId(form, "organizationId"),
        name: form.elements.name.value.trim(),
        startDate: form.elements.startDate.value,
        endDate: form.elements.endDate.value
      }),
      success: "Periode tagihan berhasil diterbitkan."
    },
    "invoice-generation-form": {
      endpoint: "/invoices/generate",
      permission: "tagihan.create",
      body: () => ({
        periodId: Number(form.elements.periodId.value),
        organizationId: operationOrganizationId(form, "periodId"),
        dueDate: form.elements.dueDate.value
      }),
      success: (result) => `Tagihan otomatis selesai: ${result.created} dibuat, ${result.skipped} dilewati.`
    },
    "fee-category-form": {
      endpoint: "/fee-categories",
      permission: "kategori_iuran.create",
      body: () => ({
        organizationId: operationOrganizationId(form, "organizationId"),
        name: form.elements.name.value.trim(),
        type: form.elements.type.value,
        description: form.elements.description.value.trim()
      }),
      success: "Kategori iuran berhasil dibuat."
    },
    "fee-rule-form": {
      endpoint: "/fee-rules",
      permission: "kategori_iuran.create",
      body: () => ({
        organizationId: operationOrganizationId(form, "categoryId"),
        categoryId: Number(form.elements.categoryId.value),
        rtId: form.elements.rtId.value ? Number(form.elements.rtId.value) : null,
        housingType: form.elements.housingType.value || null,
        amount: Number(form.elements.amount.value),
        cycle: form.elements.cycle.value,
        dueDay: Number(form.elements.dueDay.value),
        installments: form.elements.installments.checked,
        startsAt: form.elements.startsAt.value,
        endsAt: form.elements.endsAt.value || null
      }),
      success: "Aturan tarif iuran berhasil dibuat."
    },
    "payment-create-form": {
      endpoint: "/payments",
      permission: "pembayaran.create",
      body: () => ({
        invoiceId: Number(form.elements.invoiceId.value),
        organizationId: operationOrganizationId(form, "invoiceId"),
        method: form.elements.method.value,
        amount: Number(form.elements.amount.value),
        reference: form.elements.reference.value.trim()
      }),
      success: "Pembayaran berhasil dicatat."
    },
    "cash-transaction-form": {
      endpoint: "/cash-transactions",
      permission: "laporan_keuangan.create",
      body: () => ({
        type: form.elements.type.value,
        organizationId: operationOrganizationId(form, "categoryId"),
        categoryId: form.elements.type.value === "keluar" ? Number(form.elements.categoryId.value) : null,
        amount: Number(form.elements.amount.value),
        date: form.elements.date.value,
        description: form.elements.description.value.trim()
      }),
      success: "Transaksi kas berhasil dicatat."
    },
    "user-assignment-form": {
      endpoint: () => `/users/${Number(form.elements.userId.value)}/assignment`,
      method: "PATCH",
      permission: "pengguna.update",
      body: () => {
        const roleCode = form.elements.roleId.selectedOptions[0]?.dataset.roleCode;
        const [organizationId, rwId, rtId] = form.elements.region.value
          ? form.elements.region.value.split(":").map(Number)
          : [];
        return {
          roleId: Number(form.elements.roleId.value),
          organizationId: roleCode === "super_admin" ? null : organizationId,
          rwId: roleCode === "ketua_rw" || roleCode === "warga" ? rwId : null,
          rtId: roleCode === "ketua_rt" || roleCode === "warga" ? rtId : null
        };
      },
      success: "Peran dan penugasan wilayah berhasil diperbarui."
    },
    "announcement-create-form": {
      endpoint: "/announcements",
      permission: "pengumuman.create",
      body: () => ({
        title: form.elements.title.value.trim(),
        body: form.elements.body.value.trim(),
        organizationId: operationOrganizationId(form, "rtId"),
        publishAt: form.elements.publishAt.value.replace("T", " ") || null,
        expiresAt: form.elements.expiresAt.value.replace("T", " ") || null,
        rtId: currentUser.restrictedPermissions?.includes("pengumuman.create")
          ? currentUser.rtId
          : null
      }),
      success: "Pengumuman berhasil diterbitkan."
    },
    "activity-create-form": {
      endpoint: "/activities",
      permission: "kegiatan.create",
      body: () => ({
        title: form.elements.title.value.trim(),
        organizationId: operationOrganizationId(form, "rtId"),
        type: form.elements.type.value,
        startAt: form.elements.startAt.value.replace("T", " "),
        endAt: form.elements.endAt.value.replace("T", " ") || null,
        location: form.elements.location.value.trim(),
        description: form.elements.description.value.trim(),
        rtId: currentUser.restrictedPermissions?.includes("kegiatan.create")
          ? currentUser.rtId
          : null
      }),
      success: "Kegiatan berhasil disimpan."
    },
    "complaint-create-form": {
      endpoint: "/complaints",
      permission: "pengaduan.create",
      body: () => ({
        category: form.elements.category.value,
        title: form.elements.title.value.trim(),
        description: form.elements.description.value.trim(),
        private: form.elements.private.checked
      }),
      success: "Pengaduan berhasil dikirim."
    }
  }[form.id];

  if (workspaceFormConfig) {
    const submitButton = form.querySelector("button[type=submit]");
    if (!userHasPermission(currentUser, workspaceFormConfig.permission)) {
      showToast("Akun Anda tidak memiliki izin untuk melakukan tindakan ini.");
      return;
    }
    if (form.id === "family-create-form" && !form.elements.rtId?.value) {
      showToast("Pilih wilayah RT sebelum menyimpan data keluarga.");
      return;
    }
    if (form.id === "announcement-create-form" && currentUser.restrictedPermissions?.includes("pengumuman.create") && !currentUser.rtId
      || form.id === "activity-create-form" && currentUser.restrictedPermissions?.includes("kegiatan.create") && !currentUser.rtId) {
      showToast("Penugasan RT akun belum tersedia.");
      return;
    }
    submitButton.disabled = true;
    try {
      const result = await window.RtrwApi.request(
        typeof workspaceFormConfig.endpoint === "function"
          ? workspaceFormConfig.endpoint()
          : workspaceFormConfig.endpoint,
        {
        method: workspaceFormConfig.method || "POST",
        body: workspaceFormConfig.body()
      });
      form.reset();
      showToast(typeof workspaceFormConfig.success === "function"
        ? workspaceFormConfig.success(result)
        : workspaceFormConfig.success);
      if (form.id === "billing-period-form") {
        await Promise.all([
          loadFormResourceOptions("periode-tagihan", "invoice-period", (row) => row.nama, (row) => row.status === "terbit"),
          loadFormResourceOptions("periode-tagihan", "invoice-generation-period", (row) => row.nama, (row) => row.status === "terbit")
        ]);
      }
      if (form.id === "rw-create-form") {
        await loadRwSelectorOptions("rt-rw");
      }
      refreshActiveFeatureData();
    } catch (error) {
      showToast(error.message);
    } finally {
      submitButton.disabled = false;
    }
    return;
  }

  if (form.id === "profile-form") {
    const submitButton = form.querySelector("button[type=submit]");
    submitButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/auth/profile", {
        method: "PATCH",
        body: {
          name: form.elements.name.value.trim(),
          email: form.elements.email.value.trim(),
          phone: form.elements.phone.value.trim()
        }
      });
      currentUser = { ...currentUser, ...result.user };
      updateUserDisplay();
      showToast("Profil berhasil diperbarui.");
      renderAccountSettings();
    } catch (error) {
      showToast(error.message);
    } finally {
      submitButton.disabled = false;
    }
    return;
  }

  if (form.id === "password-form") {
    const submitButton = form.querySelector("button[type=submit]");
    if (form.elements.newPassword.value !== form.elements.confirmPassword.value) {
      showToast("Konfirmasi kata sandi baru tidak sama.");
      return;
    }
    submitButton.disabled = true;
    try {
      const result = await window.RtrwApi.request("/auth/password", {
        method: "POST",
        body: {
          currentPassword: form.elements.currentPassword.value,
          newPassword: form.elements.newPassword.value
        }
      });
      form.reset();
      showToast(result.message || "Kata sandi berhasil diperbarui.");
    } catch (error) {
      showToast(error.message);
    } finally {
      submitButton.disabled = false;
    }
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "/" && !appShell.hidden && !(event.target instanceof HTMLInputElement)) {
    event.preventDefault();
    globalSearch.focus();
  }

  if (event.key === "Escape") {
    closeMobileMenu();
    const popover = document.querySelector("#notification-popover");
    popover.hidden = true;
    document.querySelector("#notification-toggle").setAttribute("aria-expanded", "false");
  }
});

window.addEventListener("rtrw:session-expired", () => {
  if (!isConnectedToApi) {
    return;
  }
  appShell.hidden = true;
  loginScreen.hidden = false;
  document.querySelector("#login-form").reset();
  closeMobileMenu();
  isConnectedToApi = false;
  showToast("Sesi Mobile berakhir. Silakan masuk kembali.");
});

initializeTheme();
initializeMobileServerSettings();
void restoreSession();
