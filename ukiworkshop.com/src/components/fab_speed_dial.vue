<template>
  <div class="fab-wrap" :class="{ 'is-open': open }">
    <!-- BACKDROP : klik area gelap untuk menutup -->
    <div v-if="open" class="fab-backdrop" @click="close"></div>

    <!-- BACK : pojok KIRI layar, sejajar tombol utama.
         Hanya muncul saat FAB terbuka. -->
    <button
      v-if="showBack"
      type="button"
      class="fab-side"
      title="Back"
      @click="onBack"
    >
      <i class="fa fa-arrow-left"></i>
    </button>

    <!-- AREA KANAN : pusat bunga = tombol utama -->
    <div class="fab-anchor">
      <!-- SUBMENU : untuk item yang punya children (mis. Print -> PDF/Image) -->
      <div v-if="subItems" class="fab-sub">
        <button
          v-for="(child, ci) in subItems"
          :key="'fabsub' + ci"
          type="button"
          class="fab-subitem"
          @click="onChildClick(child)"
        >
          {{ child.label }}
        </button>
      </div>

      <!-- KELOPAK : icon-only melingkar.
           Sudut & jeda mekar dihitung otomatis dari urutan items :
           item pertama = paling BAWAH (-90deg), terakhir = paling ATAS (0deg) -->
      <div class="fab-menu">
        <div
          v-for="(item, i) in items"
          :key="'fabitem' + i"
          class="fab-slot"
          :style="slotStyle(i)"
        >
          <button
            type="button"
            class="fab-item"
            :class="[item.class, { 'is-sub-open': item.children && subIndex === i }]"
            :title="item.title"
            @click="onItemClick(item, i)"
          >
            <i :class="item.icon"></i>
          </button>
        </div>
      </div>

      <!-- TOMBOL UTAMA (pusat bunga) -->
      <button
        type="button"
        class="fab-main"
        :title="open ? 'Close' : 'More actions'"
        @click="toggle"
      >
        <i class="fa" :class="open ? 'fa-times' : 'fa-ellipsis-h'"></i>
      </button>
    </div>
  </div>
</template>

<script>
/* =============================================================
   FAB SPEED-DIAL "BUNGA MATAHARI" — component bersama
   Dipakai : estimation (mobile) + WO + menu lain nanti.

   CARA PAKAI di halaman pemakai:
     <fab-speed-dial v-if="isMobileView" :items="fabItems" />

   Bentuk 1 item:
     {
       icon:     'fa fa-trash',            // class icon (Font Awesome)
       title:    'Delete',                 // tooltip
       class:    'is-danger',              // opsional : is-danger / is-primary
       click:    () => this.destroy(),     // aksi saat diklik
       children: [                         // opsional : submenu (mis. Print)
         { label: 'Work Order (PDF)', click: () => this.printWorkOrder() },
       ],
     }

   Urutan items = dari BAWAH ke ATAS (item pertama paling dekat bawah).
   Hak akses (permission) & kondisi status TIDAK ditangani di sini —
   halaman pemakai yang memutuskan item mana yang dimasukkan ke array.
   ============================================================= */
export default {
  name: 'FabSpeedDial',
  props: {
    items: { type: Array, default: () => [] },
    showBack: { type: Boolean, default: true },
    // fungsi kustom untuk Back; kalau tidak diisi -> $router.go(-1)
    backAction: { type: Function, default: null },
  },
  data() {
    return {
      open: false,     // FAB terbuka / tertutup
      subIndex: -1,    // index item yang submenu-nya terbuka (-1 = tertutup)
    };
  },
  computed: {
    subItems() {
      if (this.subIndex < 0) return null;
      const item = this.items[this.subIndex];
      return item && item.children ? item.children : null;
    },
  },
  methods: {
    // posisi kelopak : sudut sebar -90deg (kiri/bawah) s/d 0deg (atas)
    // SUPAYA RAPI untuk item sedikit : step DIBATASI maks 30deg,
    // jadi 2-3 item tampil rapat berdampingan (bukan berjauhan di
    // ujung busur). Item >= 4 kembali ke sebaran penuh 90/(n-1)
    // (layout 4 item = SAMA PERSIS dengan perilaku lama).
    slotStyle(i) {
      const MAX_STEP = 30;                       // <<< jarak maks antar kelopak (derajat)
      const n = this.items.length || 1;
      const step = n > 1 ? Math.min(MAX_STEP, 90 / (n - 1)) : 0;
      return {
        '--fab-angle': (-90 + i * step) + 'deg',
        '--fab-delay': (i * 0.05) + 's',
      };
    },
    toggle() {
      this.open = !this.open;
      if (!this.open) this.subIndex = -1;
    },
    close() {
      this.open = false;
      this.subIndex = -1;
    },
    onItemClick(item, i) {
      if (item.children) {
        // item ber-submenu : buka / tutup submenu (FAB tetap terbuka)
        this.subIndex = this.subIndex === i ? -1 : i;
        return;
      }
      this.close();
      if (typeof item.click === 'function') item.click();
    },
    onChildClick(child) {
      this.close();
      if (typeof child.click === 'function') child.click();
    },
    onBack() {
      this.close();
      if (typeof this.backAction === 'function') this.backAction();
      else if (this.$router) this.$router.go(-1);
    },
  },
}
</script>

<style scoped>
/* =============================================================
   STYLE FAB — hasil pindahan dari <style scoped> estimation/view2.vue
   (nama class est2-fab-* -> fab-*, variabel --est2-fab-* -> --fab-*)

   Ukuran bisa di-override PER HALAMAN lewat variabel CSS yang
   di-inherit dari root halaman, mis. di <style scoped> halaman:
       .form-horizontal { --fab-radius: 110px; }
   (karena semua var di bawah memakai fallback, tidak dideklarasikan
    di .fab-wrap -> nilai dari ancestor tetap berlaku)
   ============================================================= */
.fab-wrap {
  position: fixed;
  left: 0;
  right: 0;
  bottom: calc(40px + env(safe-area-inset-bottom, 0px));  /* aman utk iPhone */
  z-index: 1030;                 /* di bawah modal bootstrap (1050) */
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px;
  pointer-events: none;          /* hanya tombol yang bisa diklik —
                                    konten halaman di belakang tetap jalan */
}

/* BACKDROP gelap di seluruh layar (hanya saat terbuka) */
.fab-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.35);
  pointer-events: auto;
  z-index: 0;
}

/* ---------- BACK : pojok KIRI, sejajar dgn tombol utama ----------
   HANYA muncul saat FAB terbuka (lihat aturan
   ".fab-wrap:not(.is-open) .fab-side" di bawah) */
.fab-side {
  position: relative;
  z-index: 2;                    /* di atas backdrop : Back tetap bisa diklik */
  pointer-events: auto;
  width: var(--fab-size, 42px);
  height: var(--fab-size, 42px);
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgb(190, 190, 190);
  color: #888;
  font-size: 16px;
  cursor: pointer;
  /* animasi : meluncur masuk dari kiri saat FAB dibuka */
  opacity: 1;
  transform: translateX(0);
  transition: opacity 0.18s ease, transform 0.22s ease;
}
.fab-side:active { transform: scale(0.93); }

/* kondisi TERTUTUP : Back disembunyikan + tidak bisa diklik */
.fab-wrap:not(.is-open) .fab-side {
  opacity: 0;
  visibility: hidden;
  transform: translateX(-16px);  /* meluncur keluar ke kiri */
  pointer-events: none;
  transition: opacity 0.15s ease, transform 0.18s ease, visibility 0.18s;
}

/* ---------- AREA KANAN : pusat bunga = tombol utama ---------- */
.fab-anchor {
  position: relative;
  z-index: 1;
  width: var(--fab-size, 42px);
  height: var(--fab-size, 42px);
  pointer-events: auto;
}

/* ---------- KELOPAK : panel lingkar icon ---------- */
.fab-menu {
  position: absolute;
  left: 50%;
  top: 50%;                      /* pusat = tengah tombol utama */
  width: 0;
  height: 0;
  z-index: 1;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.18s ease, visibility 0.18s;
}
.fab-wrap.is-open .fab-menu {
  opacity: 1;
  visibility: visible;
}

/* 1 slot = 1 kelopak : diputar ke sudut lalu digeser sejauh radius,
   lalu diputar BALIK supaya icon selalu tegak (tidak ikut miring) */
.fab-slot {
  position: absolute;
  left: 0;
  top: 0;
  width: 0;
  height: 0;
  transform:
    rotate(var(--fab-angle, 0deg))
    translateY(calc(-1 * var(--fab-radius, 90px)))
    rotate(calc(-1 * var(--fab-angle, 0deg)));
}

/* kelopak : lingkaran ICON SAJA (tanpa label) */
.fab-item {
  position: absolute;
  left: 0;
  top: 0;
  width: var(--fab-item-size, 42px);
  height: var(--fab-item-size, 42px);
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #ffffff;
  color: #444444;
  font-size: 16px;
  text-decoration: none;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
  /* animasi : kuncup -> mekar */
  opacity: 0;
  transform: translate(-50%, -50%) scale(0.3);
  transition: opacity 0.18s ease, transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
              background 0.15s, color 0.15s, box-shadow 0.15s;
}
.fab-wrap.is-open .fab-item {
  opacity: 1;
  transform: translate(-50%, -50%) scale(1);
  /* mekar BERURUTAN dari bawah ke atas */
  transition-delay: var(--fab-delay, 0s);
}
.fab-item:active { transform: translate(-50%, -50%) scale(0.92); }

/* warna per aksi (nuansa tombol footer lama) */
.fab-item.is-danger { color: #dc3545; }
.fab-item.is-primary {
  background: linear-gradient(135deg, var(--uki-brand-solid, #bb3e08), var(--uki-brand-deep, #b94d1f));
  color: #ffffff;
}
/* item ber-submenu saat terbuka : ditandai glow brand */
.fab-item.is-sub-open {
  color: var(--uki-brand, #bb3e08);
  box-shadow: 0 4px 14px rgba(185, 77, 31, 0.45);
}

/* ---------- SUBMENU : panel di ATAS bunga ---------- */
.fab-sub {
  position: absolute;
  right: 0;
  bottom: calc(100% + var(--fab-radius, 90px) + var(--fab-item-size, 42px) / 2 + 6px);
  z-index: 2;
  display: flex;
  gap: 6px;
  padding: 6px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
  animation: fab-pop 0.18s ease;
}
.fab-subitem {
  border: none;
  background: transparent;
  padding: 8px 12px;
  border-radius: 10px;
  font-size: 12px;
  font-weight: 600;
  color: #444444;
  white-space: nowrap;
  cursor: pointer;
}
.fab-subitem:active { background: rgba(185, 77, 31, 0.12); }
@keyframes fab-pop {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: none; }
}

/* ---------- TOMBOL UTAMA (pusat bunga) ---------- */
.fab-main {
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.4);
  color: #888;
  font-size: 16px;
  cursor: pointer;
  box-shadow: 0 0 12px var(--uki-brand, rgba(187, 62, 8, 0.4));
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.fab-main:active { transform: scale(0.93); }
.fab-main .fa { transition: transform 0.2s ease; }
.fab-wrap.is-open .fab-main .fa { transform: rotate(90deg); }
</style>
