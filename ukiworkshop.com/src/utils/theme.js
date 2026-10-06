/* ============================================================================
 * UKI THEME ENGINE
 * ----------------------------------------------------------------------------
 * Konsep:
 *  - 3 bagian warna yang bisa diatur user: Theme (brand), Text, Table
 *  - Setiap bagian disimpan sebagai string di DB (users.theme / text_color / table_color)
 *      * mode AUTO  : 'default' (theme), 'brand' (text), 'theme' (table)
 *      * mode CUSTOM: '+' + hex, contoh '+#7c3aed' atau '+#7c3aede6' (ada alpha)
 *  - Nilai TAK DIKENAL (string apa pun) otomatis jatuh ke mode AUTO -> tidak pernah error
 *  - Semua turunan warna dihitung dengan HSL (hanya L yang digeser) lalu ditulis
 *    sebagai inline CSS variable ke <html>, sehingga menang atas [data-theme] di SCSS
 * ==========================================================================*/

// ============================================================================
// BACKGROUND
// nilai di DB memakai konvensi token yang sama: '+' + hex untuk custom color
// ============================================================================
export const BACKGROUND_BLUR_PX = 3;
export const BACKGROUND_DEFAULT_HEX = '#111827';

export function isBackgroundPathOkay(p) {
  return typeof p === 'string' && p.indexOf('background/') === 0;
}

export function backgroundApiBase() {
  try {
    const url = process.env.VUE_APP_API || '';
    return url.replace(/\/api\/v1\/?$/, '');
  } catch (e) {
    return '';
  }
}

// path relatif (background/4/x.jpg) -> URL absolut untuk dipakai di CSS url()
export function backgroundImageUrl(path) {
  if (!path) return null;
  if (/^https?:\/\//i.test(path)) return path;
  return backgroundApiBase() + '/storage/' + path;
}

// cari config background di branch saat ini
export function resolveBranchBackground(branch) {
  if (!branch || !branch.background_type) return null;
  return {
    type: branch.background_type,
    value: branch.background_value || '',
    image: branch.background_image || '',
    blur: !!branch.background_blur,
    overlay: Number(branch.background_overlay) || 0
  };
}

/**
 * Tentukan background final.
 * user    : object user (background_inherit, background_type, background_value, background_image, ...)
 * branch  : object branch (background_type, background_value, background_image, ...) - dari relasi user.branch
 * themeVal: isi kolom users.theme (untuk opsi 'theme')
 *
 * return { type, value, image, blur, overlay }
 *   'default' : pakai abs_2.jpeg bawaan aplikasi
 *   'theme'   : warni warna Color Theme
 *   'color'   : '+#hex[aa]'
 *   'image'   : path relatif file
 */
export function resolveBackground(user, branch, themeVal) {
  const u = user || {};
  let cfg = null;

  if (u.background_inherit) {
    cfg = resolveBranchBackground(branch);
  } else if (u.background_type) {
    cfg = {
      type: u.background_type,
      value: u.background_value || '',
      image: u.background_image || '',
      blur: !!u.background_blur,
      overlay: Number(u.background_overlay) || 0
    };
  }

  if (!cfg) {
    return { type: 'none', value: '', image: '', blur: false, overlay: 0 };
  }
  return {
    type: cfg.type,
    value: cfg.value,
    image: cfg.image,
    blur: !!cfg.blur,
    overlay: Number(cfg.overlay) || 0
  };
}

// gambar background bawaan aplikasi (root-relative -> diresolve terhadap dokumen)
export const BACKGROUND_DEFAULT_IMAGE = '/img/background/front_ukiworkshop.jpeg';

// id <style> yang di-inject untuk mengatur html::before
const BACKGROUND_STYLE_ID = 'uki-bg-style';

/**
 * Tulis rule background ke <style id="uki-bg-style"> yang mengatur `html::before`.
 *
 * KENAPA BUKAN KE <html> LANGSUNG:
 *  - filter: blur() pada elemen <html> ikut memblur SELURUH isi halaman
 *    (sidebar, header, kartu, teks), karena elemen root tidak bisa di-blur
 *    terpisah dari turunannya.
 *  - html::before yang position:fixed + z-index:-1 hanya menjadi layer
 *    background, sehingga blur hanya mengenai gambar background.
 *  - Ditulis lewat <style> (bukan inline style) supaya url() di-resolve
 *    terhadap DOKUMEN, bukan terhadap lokasi file CSS.
 *
 * opts: { color, url, blur, overlay, size }
 */
function updateBackgroundCss(opts) {
  if (typeof document === 'undefined') return;
  const o = opts || {};
  let el = document.getElementById(BACKGROUND_STYLE_ID);
  if (!el) {
    el = document.createElement('style');
    el.id = BACKGROUND_STYLE_ID;
    document.head.appendChild(el);
  }
  const color = o.color || 'transparent';
  const url = o.url || null;
  const size = o.size || 'cover';
  const blur = o.blur || 'none';
  const ov = o.overlay || 'rgba(0, 0, 0, 0)';

  el.textContent =
    'html::before{' +
      'content:"";' +
      'position:fixed;' +
      'top:0;right:0;bottom:0;left:0;' +
      'z-index:-1;' +
      'pointer-events:none;' +
      'background-color:' + color + ';' +
      'background-image:linear-gradient(' + ov + ', ' + ov + '),' + (url ? "url('" + url + "')" : 'none') + ';' +
      'background-repeat:no-repeat;' +
      'background-position:center center;' +
      'background-size:' + size + ',' + size + ';' +
      'filter:' + blur + ';' +
    '}';
}

/**
 * Terapkan background sesuai pilihan user / branch.
 * - type 'default' : abs_2.jpeg bawaan aplikasi
 * - type 'theme'   : warna brand dari Color Theme (alpha 0.45)
 * - type 'color'   : warna dari nilai '+' + hex
 * - type 'image'   : file upload user
 * Blur hanya dikenakan pada layer background (html::before), bukan konten.
 */
export function applyBackground(user, branch, themeVal) {
  const cfg = resolveBackground(user, branch, themeVal);
  const root = document.documentElement;

  // bersihkan sisa inline style dari versi sebelumnya (kalau ada)
  root.style.removeProperty('background-image');
  root.style.removeProperty('background-color');
  root.style.removeProperty('background-size');
  root.style.removeProperty('background-position');
  root.style.removeProperty('background-repeat');
  root.style.removeProperty('background-attachment');
  root.style.removeProperty('filter');
  root.style.removeProperty('--uki-bg-overlay');
  root.removeAttribute('data-bg');

  const ov = Math.max(0, Math.min(0.7, cfg.overlay || 0));
  const ovColor = 'rgba(0, 0, 0, ' + ov.toFixed(2) + ')';
  const blurPx = cfg.blur ? 'blur(' + BACKGROUND_BLUR_PX + 'px)' : 'none';

  if (cfg.type === 'image' && cfg.image && isBackgroundPathOkay(cfg.image)) {
    updateBackgroundCss({
      color: '#000000',
      url: backgroundImageUrl(cfg.image),
      blur: blurPx,
      overlay: ovColor
    });
    root.setAttribute('data-bg', 'image');
    return cfg;
  }

  if (cfg.type === 'color' && cfg.value) {
    const p = parseHex(String(cfg.value).slice(1), BACKGROUND_DEFAULT_HEX);
    updateBackgroundCss({
      color: rgbaStr(p.hex, p.a),
      url: null,
      blur: blurPx,
      overlay: ovColor
    });
    root.setAttribute('data-bg', 'color');
    return cfg;
  }

  if (cfg.type === 'theme') {
    // warna brand diambil dari engine tema (bisa custom / default)
    const px = isCustomValue(themeVal)
      ? parseHex(String(themeVal).slice(1), DEFAULT_THEME_HEX)
      : { hex: DEFAULT_THEME_HEX, a: 1 };
    const pal = buildThemePalette(px.hex, 1);
    updateBackgroundCss({
      color: rgbaStr(pal.hex, 0.45),
      url: null,
      blur: blurPx,
      overlay: ovColor
    });
    root.setAttribute('data-bg', 'color');
    return cfg;
  }

  // Opsi "Default": menggunakan gambar bawaan aplikasi (abs_2.jpeg)
  if (cfg.type === 'default') {
    updateBackgroundCss({
      color: 'transparent',
      url: BACKGROUND_DEFAULT_IMAGE,
      blur: blurPx,
      overlay: ovColor
    });
    root.setAttribute('data-bg', 'default');
    return cfg;
  }

  // Opsi "No Background" (type: null / none): bersih polos tanpa gambar sama sekali
  updateBackgroundCss({
    color: '#ffffff',
    url: null,
    blur: blurPx,
    overlay: ovColor
  });
  root.setAttribute('data-bg', 'none');
  return cfg;
}

/**
 * applyBackground + dukungan preview lokal (data URL dari FileReader) untuk change_profile.
 * previewUrl dipakai saat user baru memilih file, sebelum di-upload ke server.
 */
export function refreshBackground(user, branch, themeVal, previewUrl) {
  const result = applyBackground(user, branch, themeVal);
  if (previewUrl && user && user.background_type === 'image') {
    const ov = Math.max(0, Math.min(0.7, Number(user.background_overlay) || 0));
    updateBackgroundCss({
      color: '#000000',
      url: previewUrl,
      blur: user.background_blur ? 'blur(' + BACKGROUND_BLUR_PX + 'px)' : 'none',
      overlay: 'rgba(0, 0, 0, ' + ov.toFixed(2) + ')'
    });
    document.documentElement.setAttribute('data-bg', 'image');
  }
  return result;
}

export function cacheBackground(user, branch) {
  if (typeof localStorage === 'undefined') return;
  const u = user || null;
  const b = branch || null;
  try {
    localStorage.setItem('uki_bg', JSON.stringify({
      user: u ? {
        background_inherit: u.background_inherit,
        background_type: u.background_type,
        background_value: u.background_value,
        background_image: u.background_image,
        background_blur: u.background_blur,
        background_overlay: u.background_overlay
      } : {},
      branch: b ? {
        background_type: b.background_type,
        background_value: b.background_value,
        background_image: b.background_image,
        background_blur: b.background_blur,
        background_overlay: b.background_overlay
      } : {}
    }));
  } catch (e) {}
}

// ============================================================================
// HALAMAN PUBLIK (landing & login)
// ----------------------------------------------------------------------------
// Halaman publik TIDAK boleh ikut Color Theme / Text Color / Table Color /
// Background milik user. Tampilannya dikunci ke gaya bawaan aplikasi.
// ============================================================================
export const PUBLIC_PATHS = ['/', '/login', '/404', '/403', '/500'];

// 'default' = gambar bawaan abs_2.jpeg | 'none' = putih polos
export const PUBLIC_BACKGROUND_TYPE = 'default';

// normalisasi path: buang query dan trailing slash
export function normalizePath(p) {
  let s = String(p === undefined || p === null ? '' : p);
  const q = s.indexOf('?');
  if (q >= 0) s = s.slice(0, q);
  s = s.replace(/\/+$/, '');
  return s === '' ? '/' : s;
}

// apakah path termasuk halaman publik (landing / login)?
export function isPublicPath(p) {
  return PUBLIC_PATHS.indexOf(normalizePath(p)) !== -1;
}

// versi untuk main.js (dipanggil sebelum router siap) -> baca hash browser
export function isPublicUrl() {
  if (typeof window === 'undefined') return false;
  const hash = String(window.location.hash || '').replace(/^#/, '');
  return isPublicPath(hash || '/');
}

/**
 * Kunci tampilan ke gaya bawaan aplikasi:
 *  1. hapus semua CSS variable inline hasil mode custom (applyTheme)
 *  2. kembalikan data-theme/data-text/data-table ke nilai default,
 *     sehingga :root di _themes.scss dipakai (orange bawaan UKI)
 *  3. background memakai gambar bawaan aplikasi (abs_2.jpeg)
 */
export function applyPublicTheme() {
  if (typeof document === 'undefined') return;
  const root = document.documentElement;

  THEME_TOKENS.forEach(function (t) { root.style.removeProperty(t); });
  TEXT_TOKENS.forEach(function (t) { root.style.removeProperty(t); });
  TABLE_TOKENS.forEach(function (t) { root.style.removeProperty(t); });
  root.style.removeProperty('--uki-text-auto');

  root.setAttribute('data-theme', 'default');
  root.setAttribute('data-text', 'brand');
  root.setAttribute('data-table', 'theme');

  applyBackground(
    { background_inherit: false, background_type: PUBLIC_BACKGROUND_TYPE },
    null,
    'default'
  );
}

/**
 * Terapkan tema + background milik user yang sedang login.
 * Dipakai router supaya tampilan kembali normal setelah keluar halaman publik.
 */
export function applyUserTheme(user) {
  const u = user || {};
  applyTheme(u.theme, u.text_color, u.table_color);
  refreshBackground(u, u.branch, u.theme);
}

export const DEFAULT_THEME_HEX = '#b94d1f';

export const TEXT_OPTIONS = [
  { key: 'brand', name: 'Theme', icon: '/img/icon/color_wheel.png', hex: '#b94d1f', textAuto: 'BEBAS_TEMA' },
  { key: 'dark',  name: 'Black', hex: '#111827' },
  { key: 'gray',  name: 'Gray',  hex: '#4b5563' },
  { key: 'navy',  name: 'Navy',  hex: '#1e3a5f' }
];

export const TABLE_OPTIONS = [
  { key: 'theme', name: 'Theme', icon: '/img/icon/color_wheel.png', hex: '#b94d1f' },
  { key: 'dark',  name: 'Black', hex: '#1f2937' },
  { key: 'gray',  name: 'Gray',  hex: '#6b7280' },
  { key: 'navy',  name: 'Navy',  hex: '#1e3a5f' }
];

// ---- daftar nama token CSS per bagian (dipakai applyTheme) -----------------
const THEME_TOKENS = [
  '--uki-brand', '--uki-brand-deep', '--uki-brand-solid', '--uki-brand-darkest',
  '--uki-link', '--uki-link-hover', '--uki-header-text',
  '--uki-focus', '--uki-focus-ring', '--uki-focus-strong', '--uki-shadow',
  '--uki-border-soft', '--uki-border-table',
  '--uki-brand-text', '--uki-brand-strong', '--uki-brand-weak', '--uki-brand-tint',
  '--uki-brand-hairline', '--uki-brand-glass', '--uki-on-brand', '--uki-brand-mid',
  '--uki-table-head', '--uki-table-border', '--uki-table-head-strong', '--uki-table-border-strong'
];

const TEXT_TOKENS = [
  '--uki-text-body', '--uki-text-secondary', '--uki-text-accent',
  '--uki-text-strong', '--uki-text-header'
];

const TABLE_TOKENS = [
  '--uki-table-head', '--uki-table-border',
  '--uki-table-head-strong', '--uki-table-border-strong'
];

// ---- helper matematika warna -----------------------------------------------

function pad2(n) {
  const h = Math.round(n).toString(16);
  return h.length === 1 ? '0' + h : h;
}

export function parseHex(str, fallback) {
  const fb = fallback || DEFAULT_THEME_HEX;
  if (typeof str !== 'string') return { hex: fb, a: 1 };
  let s = str.trim().replace(/^#/, '');
  if (/^[0-9a-fA-F]{3}$/.test(s)) {
    s = s.charAt(0) + s.charAt(0) + s.charAt(1) + s.charAt(1) + s.charAt(2) + s.charAt(2);
  }
  if (!/^[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/.test(s)) return { hex: fb, a: 1 };
  let a = 1;
  if (s.length === 8) {
    a = parseInt(s.slice(6, 8), 16) / 255;
    a = Math.round(a * 100) / 100;
    s = s.slice(0, 6);
  }
  return { hex: '#' + s.toLowerCase(), a: a };
}

export function toHex8(hex, a) {
  const p = parseHex(hex, DEFAULT_THEME_HEX);
  const al = (a === undefined || a === null) ? p.a : a;
  const v = Math.round(Math.max(0, Math.min(1, al)) * 255);
  return p.hex + pad2(v);
}

export function hexToRgb(hex) {
  const p = parseHex(hex, DEFAULT_THEME_HEX);
  const n = parseInt(p.hex.slice(1), 16);
  return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
}

export function rgbStr(hex) {
  const c = hexToRgb(hex);
  return 'rgb(' + c.r + ', ' + c.g + ', ' + c.b + ')';
}

export function rgbaStr(hex, a) {
  const c = hexToRgb(hex);
  const al = Math.round(Math.max(0, Math.min(1, a)) * 1000) / 1000;
  return 'rgba(' + c.r + ', ' + c.g + ', ' + c.b + ', ' + al + ')';
}

export function rgbToHsl(r, g, b) {
  r /= 255; g /= 255; b /= 255;
  const max = Math.max(r, g, b);
  const min = Math.min(r, g, b);
  const d = max - min;
  const l = (max + min) / 2;
  let h = 0;
  let s = 0;
  if (d !== 0) {
    s = d / (1 - Math.abs(2 * l - 1));
    if (max === r) h = ((g - b) / d) % 6;
    else if (max === g) h = (b - r) / d + 2;
    else h = (r - g) / d + 4;
    h *= 60;
    if (h < 0) h += 360;
  }
  return { h: h, s: s * 100, l: l * 100 };
}

export function hslToRgb(h, s, l) {
  h = ((h % 360) + 360) % 360;
  s = Math.max(0, Math.min(100, s)) / 100;
  l = Math.max(0, Math.min(100, l)) / 100;
  const c = (1 - Math.abs(2 * l - 1)) * s;
  const x = c * (1 - Math.abs((h / 60) % 2 - 1));
  const m = l - c / 2;
  let r = 0, g = 0, b = 0;
  if (h < 60)       { r = c; g = x; }
  else if (h < 120) { r = x; g = c; }
  else if (h < 180) { g = c; b = x; }
  else if (h < 240) { g = x; b = c; }
  else if (h < 300) { r = x; b = c; }
  else              { r = c; b = x; }
  return {
    r: Math.round((r + m) * 255),
    g: Math.round((g + m) * 255),
    b: Math.round((b + m) * 255)
  };
}

export function hexToHsl(hex) {
  const c = hexToRgb(hex);
  return rgbToHsl(c.r, c.g, c.b);
}

export function hslToHex(h, s, l) {
  const c = hslToRgb(h, s, l);
  return '#' + pad2(c.r) + pad2(c.g) + pad2(c.b);
}

// geser lightness (clamp 0..100)
export function shiftL(hex, delta) {
  const c = hexToHsl(hex);
  return hslToHex(c.h, c.s, Math.max(0, Math.min(100, c.l + delta)));
}

// relatif luminance (WCAG)
export function relLum(hex) {
  const c = hexToRgb(hex);
  const f = function (v) {
    v = v / 255;
    return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
  };
  return 0.2126 * f(c.r) + 0.7152 * f(c.g) + 0.0722 * f(c.b);
}

export function contrast(hexA, hexB) {
  const l1 = relLum(hexA);
  const l2 = relLum(hexB);
  const hi = Math.max(l1, l2);
  const lo = Math.min(l1, l2);
  return (hi + 0.05) / (lo + 0.05);
}

// pilih warna teks paling kontras di atas background
export function pickOnBrand(bg) {
  return contrast(bg, '#ffffff') >= 4.5 ? '#ffffff' : '#111827';
}

// gelapkan bertahap sampai kontras >= 4.5 terhadap putih (untuk teks di area putih)
export function safeTextOnWhite(hex) {
  let l = hexToHsl(hex).l;
  let out = hex;
  let step = 0;
  while (contrast(out, '#ffffff') < 4.5 && l > 6 && step < 20) {
    l -= 4;
    out = shiftL(hex, l - hexToHsl(hex).l);
    step++;
  }
  return out;
}

// turunan gelap yang tetap "kelihatan beda" walau warna awal sudah gelap/hitam
function darker(hex, delta) {
  const c = hexToHsl(hex);
  const nl = Math.max(0, c.l + delta);
  // kalau lightness mentok, naikkan saturasi biar masih ada beda visual
  const ns = nl === 0 ? Math.min(100, Math.max(c.s, 40)) : c.s;
  return hslToHex(c.h, ns, nl);
}

// ---- generator palette ------------------------------------------------------

// palette THEME dari 1 warna + alpha
export function buildThemePalette(baseHex, alpha) {
  const p = parseHex(baseHex, DEFAULT_THEME_HEX);
  const hex = p.hex;
  const a = (alpha === undefined || alpha === null) ? 0.8 : alpha;
  const brand = rgbaStr(hex, a);
  const strong = shiftL(hex, -10);
  const deep = darker(hex, -18);
  const darkest = darker(hex, -36);
  const mid = shiftL(hex, 32);
  return {
    hex: hex,
    alpha: a,
    brand: brand,
    solid: hex,
    deep: deep,
    darkest: darkest,
    strong: strong,
    text: rgbStr(hex),
    weak: rgbaStr(hex, 0.18),
    tint: rgbaStr(hex, 0.12),
    hairline: rgbaStr(hex, 0.3),
    glass: rgbaStr(hex, 0.85),
    onBrand: pickOnBrand(hex),
    mid: mid
  };
}

// palette TEXT dari 1 warna (teks di atas background putih/glass)
export function buildTextPalette(baseHex) {
  const hex = parseHex(baseHex, '#4b5563').hex;
  return {
    body: hex,
    strong: hex,
    secondary: shiftL(hex, -10),
    accent: shiftL(hex, -14),
    header: shiftL(hex, -16)
  };
}

// palette TABLE dari 1 warna
export function buildTablePalette(baseHex) {
  const hex = parseHex(baseHex, DEFAULT_THEME_HEX).hex;
  const deep = darker(hex, -18);
  return {
    head: hex,
    headStrong: deep,
    border: rgbaStr(deep, 0.35),
    borderStrong: deep
  };
}

// ---- parser nilai dari DB ---------------------------------------------------

export function isCustomValue(val) {
  return typeof val === 'string' && val.charAt(0) === '+';
}

// -> { mode, hex, raw }  ; mode: 'custom' | 'keyword'
export function parseThemeValue(val, fallbackHex) {
  const fb = parseHex(fallbackHex || DEFAULT_THEME_HEX, DEFAULT_THEME_HEX).hex;
  if (val === undefined || val === null || val === '') {
    return { mode: 'keyword', hex: fb, raw: '' };
  }
  if (isCustomValue(val)) {
    return { mode: 'custom', hex: parseHex(val.slice(1), fb).hex, raw: val };
  }
  return { mode: 'keyword', hex: fb, raw: val };
}

// ---- API utama (kompatibel dengan pemanggil lama) --------------------------

/**
 * applyTheme(themeValue, textValue, tableValue)
 *  themeValue : isi kolom users.theme        ('default' | '+#hex' | '+#hexAA')
 *  textValue  : isi kolom users.text_color   ('brand' | '+#hex' ...)
 *  tableValue : isi kolom users.table_color  ('theme' | '+#hex' ...)
 * return: { theme, text, table } objek palette hasil generate (dipakai chart)
 */
export function applyTheme(themeValue, textValue, tableValue) {
  const theme = parseThemeValue(themeValue, DEFAULT_THEME_HEX);
  const text = parseThemeValue(textValue, '#4b5563');
  const table = parseThemeValue(tableValue, DEFAULT_THEME_HEX);
  const root = document.documentElement;

  // ---- THEME (custom atau default bawaan SCSS) ----
  // selalu dikosongkan dulu supaya tidak ada sisa dari sesi sebelumnya,
  // kalau mode custom baru di-set ulang di bawah
  THEME_TOKENS.forEach(function (t) { root.style.removeProperty(t); });

  const themePal = buildThemePalette(theme.mode === 'custom' ? theme.hex : DEFAULT_THEME_HEX, theme.mode === 'custom' ? parseHex(themeValue.slice(1)).a : 0.8);

  if (theme.mode === 'custom') {
    const deep = themePal.deep;
    const set = function (name, val) { root.style.setProperty(name, val); };
    set('--uki-brand', themePal.brand);
    set('--uki-brand-deep', themePal.deep);
    set('--uki-brand-solid', themePal.solid);
    set('--uki-brand-darkest', themePal.darkest);
    set('--uki-link', shiftL(themePal.hex, -8));
    set('--uki-link-hover', shiftL(themePal.hex, -30));
    set('--uki-header-text', safeTextOnWhite(deep));
    set('--uki-focus', rgbaStr(themePal.hex, 0.7));
    set('--uki-focus-ring', rgbaStr(themePal.hex, 0.15));
    set('--uki-focus-strong', rgbaStr(themePal.hex, 0.8));
    set('--uki-shadow', rgbaStr(deep, 0.1));
    set('--uki-border-soft', rgbaStr(deep, 0.25));
    set('--uki-border-table', rgbaStr(deep, 0.35));
    set('--uki-brand-text', themePal.text);
    set('--uki-brand-strong', themePal.strong);
    set('--uki-brand-weak', themePal.weak);
    set('--uki-brand-tint', themePal.tint);
    set('--uki-brand-hairline', themePal.hairline);
    set('--uki-brand-glass', themePal.glass);
    set('--uki-on-brand', themePal.onBrand);
    set('--uki-brand-mid', themePal.mid);
    set('--uki-table-head', themePal.brand);
    set('--uki-table-border', rgbaStr(deep, 0.35));
    set('--uki-table-head-strong', deep);
    set('--uki-table-border-strong', deep);
  }
  root.setAttribute('data-theme', theme.mode === 'custom' ? 'custom' : 'default');

  // ---- TEXT ----
  TEXT_TOKENS.forEach(function (t) { root.style.removeProperty(t); });
  let textPal = null;
  if (text.mode === 'custom') {
    textPal = buildTextPalette(text.hex);
    root.style.setProperty('--uki-text-body', textPal.body);
    root.style.setProperty('--uki-text-secondary', textPal.secondary);
    root.style.setProperty('--uki-text-accent', textPal.accent);
    root.style.setProperty('--uki-text-strong', textPal.strong);
    root.style.setProperty('--uki-text-header', textPal.header);
  }
  const textRaw = text.raw || 'brand';
  root.setAttribute('data-text', text.mode === 'custom' ? 'custom' : (TEXT_OPTIONS.some(function (o) { return o.key === textRaw; }) ? textRaw : 'brand'));

  // ---- TABLE ----
  TABLE_TOKENS.forEach(function (t) { root.style.removeProperty(t); });
  let tablePal = null;
  if (table.mode === 'custom') {
    tablePal = buildTablePalette(table.hex);
    root.style.setProperty('--uki-table-head', tablePal.head);
    root.style.setProperty('--uki-table-border', tablePal.border);
    root.style.setProperty('--uki-table-head-strong', tablePal.headStrong);
    root.style.setProperty('--uki-table-border-strong', tablePal.borderStrong);
  }
  const tableRaw = table.raw || 'theme';
  root.setAttribute('data-table', table.mode === 'custom' ? 'custom' : (TABLE_OPTIONS.some(function (o) { return o.key === tableRaw; }) ? tableRaw : 'theme'));

  // ---- simpan ke localStorage supaya tidak kedip saat reload ----
  try {
    localStorage.setItem('uki_theme', (themeValue === undefined || themeValue === null) ? '' : String(themeValue));
    localStorage.setItem('uki_text', (textValue === undefined || textValue === null) ? '' : String(textValue));
    localStorage.setItem('uki_table', (tableValue === undefined || tableValue === null) ? '' : String(tableValue));
  } catch (e) {}

  // set token teks otomatis (untuk halaman yang background-nya bisa gelap, cth. signature)
  const tOpt = TEXT_OPTIONS.find(function (o) { return o.key === (text.raw || 'brand'); });
  root.style.setProperty('--uki-text-auto', (tOpt && tOpt.textAuto) ? tOpt.textAuto : 'BEBAS_TEMA');

  return { theme: themePal, text: textPal, table: tablePal };
}

// ---- dipakai chart (dashboard.vue) ------------------------------------------

export function getTheme(value) {
  const v = String(value === undefined || value === null ? '' : value);
  if (v === '' || v === 'default') return THEME_PALETTES_FALLBACK;
  if (isCustomValue(v)) {
    const p = parseHex(v.slice(1), DEFAULT_THEME_HEX);
    return buildThemePalette(p.hex, p.a);
  }
  return THEME_PALETTES_FALLBACK;
}

export function getTextPalette(value) {
  const sel = TEXT_OPTIONS.find(function (o) { return o.key === value; });
  if (sel) return buildTextPalette(sel.hex);
  return buildTextPalette('#b94d1f'); // 'brand' / tak dikenal -> ikut warna tema orange bawaan
}

export function getTablePalette(value) {
  const sel = TABLE_OPTIONS.find(function (o) { return o.key === value; });
  if (sel) return buildTablePalette(sel.hex);
  return buildTablePalette(DEFAULT_THEME_HEX);
}

// baseline orange (harus sama dengan :root di _themes.scss)
const THEME_PALETTES_FALLBACK = buildThemePalette(DEFAULT_THEME_HEX, 0.8);