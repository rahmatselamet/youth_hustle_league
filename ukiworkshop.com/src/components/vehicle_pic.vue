<template>
  <div class="wo-vehicle-pic vehicle-pic">

    <!-- ============================================================
         STAGE : ruang tonjolan gambar (60% tinggi gambar DI ATAS tepi
         kartu). Berada DI DALAM root component -> TIDAK menggeser /
         menimpa konten lain (wo-row-up, info, engine, status-row).
    ============================================================ -->
    <div class="veh-stage">
      <div class="wo-pic-imgbox">
        <img
          v-if="vd.model_detail && vd.model_detail.image"
          :src="vd.model_detail.image"
          class="wo-pic-img"
          alt="Vehicle Picture"
        />
        <div v-else class="wo-pic-noimage">
          <i class="fa fa-car"></i>
          <p>Vehicle Picture</p>
        </div>
      </div>
    </div>

    <!-- KARTU putih : isi mengikuti flux di bawah -->
    <div class="area-box area-vehicle-pic">
      <div class="wo-pic-flow">

        <!-- 1. PLAT NOMOR + STNK (center) -->
        <div class="wo-pic-plate" v-if="hasPlate">
          <p class="wo-plate-nopol">{{ vd.vehicle_number }}</p>
          <span class="wo-plate-line"></span>
          <p class="wo-plate-stnk">{{ vd.stnk_date | formatDate }}</p>
        </div>

        <!-- 2. ODOMETER : default = icon + nilai (view);
             FORM override lewat slot "odo" (input + validasi) -->
        <div class="wo-pic-odo" v-if="hasOdo || $slots.odo">
          <slot name="odo">
            <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
            <span class="wo-odo-val">{{ models.odometer_in | currency }}</span>
          </slot>
        </div>

        <!-- 3. GARIS JALAN : jajar genjang, lampu BERURUT kiri -> kanan
             Jumlah segmen : ubah angka 10 di v-for DAN pembagi 10 di :style -->
        <div class="wo-road">
          <span class="wo-road-dot"></span>
          <span class="wo-road-track">
            <span
              v-for="n in 10"
              :key="'vhrd' + n"
              class="wo-road-seg"
              :style="{ animationDelay: 'calc(var(--veh-road-speed, 1.5s) * ' + ((n - 1) / 10) + ')' }"
            ></span>
          </span>
          <span class="wo-road-dot"></span>
        </div>

        <!-- 4. BRAND + TYPE + MODEL | TAHUN (1 baris sejajar) ..... icon warna + WARNA (kanan) -->
        <div class="wo-pic-spec">
          <div class="wo-pc-line1">
            <span class="wo-pc-name">
              <span class="wo-pc-brand" v-if="vd.brand_detail">{{ vd.brand_detail.name }}</span>
              <span class="wo-pc-type" v-if="vd.type_detail">{{ vd.type_detail.name }}</span>
              <span class="wo-pc-model" v-if="vd.model_detail">
                {{ vd.model_detail.model }} | {{ vd.year_production }}
              </span>
            </span>
            <span class="wo-pc-color" v-if="vd.model_detail">
              <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png" alt="Color" />
              {{ vd.color_detail ? vd.color_detail.name : 'N/A' }}
            </span>
          </div>
        </div>

        <!-- 5. VIN (icon membentang 2 baris) + aksi di KANAN :
             [slot form: Change Vehicle] [tombol History]
             Baris tetap tampil walau VIN kosong ASALKAN ada slot aksi
             (halaman VIEW tidak pakai slot -> perilaku TIDAK berubah). -->
        <div class="wo-pic-vin" v-if="hasVin || $slots.actions">
          <template v-if="hasVin">
            <img class="wo-pc-ic-img" src="/img/icon/chassis.png" alt="VIN" />
            <div class="wo-vin-info">
              <span class="wo-pc-label">VIN</span>
              <span class="wo-pc-val">{{ vd.chassis_number }}</span>
            </div>
          </template>
          <div class="wo-pic-actions">
            <!-- SLOT : tombol aksi form (Change Vehicle) di KIRI tombol History -->
            <slot name="actions"></slot>
            <button
              type="button"
              class="wo-odo-history"
              title="Vehicle History"
              @click="$emit('open-history')"
            >
              <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'VehiclePic',
  props: {
    models: { type: Object, required: true },
  },
  computed: {
    // vehicle_detail bisa masih kosong saat data belum load -> amankan di 1 tempat
    vd() {
      return (this.models && this.models.vehicle_detail) ? this.models.vehicle_detail : {};
    },
    // pengaman sebelum data load (plat / VIN / odometer disembunyikan dulu)
    hasPlate() { return !!this.vd.vehicle_number; },
    hasVin()   { return !!this.vd.chassis_number; },
    hasOdo() {
      const v = this.models ? this.models.odometer_in : '';
      return v !== '' && v !== undefined && v !== null;
    },
  },
}
</script>

<style scoped>
/* =============================================================
   COMPONENT VehiclePic — desain wo-vehicle-pic versi HP
   Dipakai : estimation (mobile/desktop/tablet) + work order (view)
             dan ke depan juga mode form.
   Struktur: [veh-stage 60% tinggi gambar] + [kartu area-box].
   Tonjolan gambar berada DI DALAM root -> tidak berdampak ke
   konten lain di file induk.

   UKURAN & TAMPILAN : SEMUA lewat CSS VARIABLE di bawah.
   Default di sini = desain versi mobile yang sudah jalan sekarang.
   JANGAN ubah default (bisa mengubah tampilan halaman lain).
   ADJUST PER HALAMAN -> tulis override di <style scoped> file induk :
       .est2-mobile       .vehicle-pic { --veh-img-h: 150px; }  // HP
       .est2-tablet       .vehicle-pic { --veh-img-h: 180px; }  // tablet
       .view-estimation-2 .vehicle-pic { --veh-img-h: 200px; }  // desktop
       .view-wo-2         .vehicle-pic { --veh-img-h: 200px; }  // WO
   (di <style scoped>, selector di-compile menjadi
    "... .vehicle-pic[data-v-xxx]" = spesifisitas 0-3-0 -> MENANG atas
    style scoped component ".vehicle-pic[data-v-yyy]" = 0-2-0,
    jadi tidak tergantung urutan CSS bundle)
   ============================================================= */
.vehicle-pic {
  /* ============ 1. GAMBAR & STAGE ============ */
  --veh-img-h: 180px;          /* tinggi gambar */
  --veh-img-out: 0.6;          /* fraksi gambar DI ATAS tepi kartu (0.6 = 60%) */
  --veh-img-maxw: 88%;         /* lebar maks gambar terhadap stage */
  --veh-noicon-size: 22px;     /* icon fa-car saat gambar kosong */
  --veh-noicon-font: 12px;     /* teks "Vehicle Picture" */

  /* ============ 2. ISI KARTU (flow) ============ */
  --veh-flow-gap: 5px;        /* jarak antar blok isi kartu */
  --veh-flow-pad-under: 0px;  /* jarak ekstra tepat di bawah gambar */
  --veh-flow-pad-x: 12px;      /* padding kiri-kanan kartu */
  --veh-flow-pad-bottom: 12px; /* padding bawah kartu */

   /* ============ TINGGI KARTU (area-vehicle-pic) ============ */
  --veh-card-h: auto;          /* auto = kartu ikut tinggi root (stretch baris)
                                  px   = kartu DIPATOK maksimal setinggi itu
                                  (mis. 320px) -> kartu dipendekkan */

  /* ============ 3. PLAT NOMOR + STNK ============ */
  --veh-plate-min-w: 65%;         /* lebar minimum plat */
  --veh-plate-pad: 4px 14px;      /* padding dalam plat */
  --veh-plate-mt: 2px;            /* jarak plat ke elemen di atasnya */
  --veh-plate-bg: rgb(85, 85, 85);/* latar plat (nilai = global lama) */
  --veh-plate-radius: 6px;        /* sudut plat (nilai = global lama) */
  --veh-plate-shadow: 0 2px 10px 0 rgba(0, 0, 0, 0.35);
  --veh-plate-color: #ffffff;     /* teks nopol & stnk */
  --veh-nopol-size: 16px;
  --veh-nopol-space: 3px;         /* letter-spacing nopol */
  --veh-plate-line-h: 2px;        /* garis pemisah nopol/stnk */
  --veh-plate-line-bg: #ffffff;
  --veh-plate-line-margin: 3px 0;
  --veh-stnk-size: 11px;
  --veh-stnk-space: 2px;

  /* ============ 4. ODOMETER ============ */
  --veh-odo-gap: 6px;    /* jarak icon ke nilai */
  --veh-odo-icon: 22px;  /* ukuran icon odo.png */
  --veh-odo-size: 16px;  /* ukuran angka odometer */

  /* ============ 5. GARIS JALAN (animasi) ============ */
  --veh-road-speed: 1.5s;      /* durasi 1 putaran lampu jalan */
  --veh-road-thick: 10px;      /* tinggi tiap jajar genjang */
  --veh-road-tilt: -40deg;     /* kemiringan jajar genjang */
  --veh-road-radius: 4px;      /* border radius segmen */
  --veh-road-gap: 6px;         /* jarak antar segmen */
  --veh-road-pad: 4px;         /* padding blok road */
  --veh-road-end-gap: 8px;     /* jarak titik ujung (o) ke track */
  --veh-road-dot-size: 10px;   /* diameter titik ujung */
  --veh-road-dot-border: 2px;  /* tebal garis titik ujung */
  --veh-road-dot-color: var(--uki-focus, rgba(185, 77, 31, 0.55));
  --veh-road-dot-bg: #ffffff;
  --veh-road-idle: rgba(185, 77, 31, 0.14);  /* segmen saat redup */
  --veh-road-lit: linear-gradient(
    90deg,
    var(--uki-brand-deep, #b94d1f) 0%,
    var(--uki-brand-solid, #bb3e08) 100%
  );                         /* lampu saat menyala (warna brand) */

  /* ============ 6. BRAND / TYPE / WARNA / MODEL ============ */
  --veh-spec-gap: 2px;    /* jarak blok spec ke blok sebelumnya */
  --veh-line1-gap: 8px;   /* jarak kolom nama (kiri) ke warna (kanan) */
  --veh-name-gap: 4px;    /* jarak type di bawah brand */
  --veh-brand-size: 17px;
  --veh-type-size: 14px;
  --veh-color-size: 11px;
  --veh-color-icon: 13px; /* icon color_wheel.png */
  --veh-color-gap: 4px;
  --veh-model-size: 12px;
  --veh-model-color: #666666;

  /* ============ 7. VIN + TOMBOL HISTORY ============ */
  --veh-vin-icon: 22px;       /* lebar icon VIN (tinggi ikut 2 baris) */
  --veh-vin-gap: 8px;         /* jarak icon ke teks VIN */
  --veh-vin-info-gap: 2px;    /* jarak label VIN ke nilainya */
  --veh-vin-label-size: 11px;
  --veh-vin-label-color: #888888;
  --veh-vin-val-size: 12px;
  --veh-hist-pad: 5px 8px;    /* padding tombol history */
  --veh-hist-icon: 20px;      /* ukuran icon history.png */
  --veh-hist-bg: rgba(255, 255, 255, 0.55);
  --veh-hist-radius: 8px;
  --veh-hist-hover-bg: rgba(192, 192, 192, 0.55);

  /* root : kolom -> [stage] + [kartu] */
  display: flex;
  flex-direction: column;
  box-sizing: border-box;
}

/* --- STAGE : tinggi = 60% tinggi gambar (ruang tonjolan di dalam root) --- */
.veh-stage {
  position: relative;
  height: calc(var(--veh-img-h) * var(--veh-img-out));
}

/* --- GAMBAR : absolute dari atas stage -> 60% di atas tepi kartu,
     40% masuk ke kartu. Polos : TANPA background/border/shadow --- */
.wo-pic-imgbox {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: var(--veh-img-h, 160px);
  display: flex;
  justify-content: center;
  align-items: center;
  min-width: 0;
  z-index: 3;                   /* layer atas background kartu */
}
.wo-pic-imgbox .wo-pic-img {
  height: 100%;
  width: auto;
  max-width: var(--veh-img-maxw, 88%);
  object-fit: contain;
  background: none;
  border: none;
  box-shadow: none;
}
.wo-pic-imgbox .wo-pic-noimage .fa {
  font-size: var(--veh-noicon-size, 22px);
}
.wo-pic-imgbox .wo-pic-noimage p {
  margin: 4px 0 0 0;
  font-size: var(--veh-noicon-font, 12px);
}

/* --- KARTU : isi sisa tinggi root (di layar lebar root ikut tinggi baris) ---
     height: auto dibutuhkan untuk membatalkan aturan global
     .area-box { height: 100% } supaya kartu TIDAK meluber melewati stage.
     max-height = KNOB tinggi kartu per halaman (--veh-card-h),
     default auto -> TIDAK ada batas -> perilaku 100% sama dengan sebelumnya. */
.area-box.area-vehicle-pic {
  height: auto;
  max-height: var(--veh-card-h, auto);   /* <<< KNOB tinggi kartu */
  flex: 1 1 auto;
  min-height: 0;
  overflow: hidden;                      /* isi tidak meluber keluar kotak
                                            kalau kartu dipatok lebih pendek
                                            dari isi */
}

/* --- KONTAINER ISI KARTU --- */
.wo-pic-flow {
  flex: 1 1 auto;
  min-height: 0;
  display: flex;
  flex-direction: column;
  gap: var(--veh-flow-gap, 10px);           /* jarak antar blok */
  /* padding atas = bagian gambar yang MASUK kartu (40%) + jarak */
  padding:
    calc(var(--veh-img-h) * (1 - var(--veh-img-out)) + var(--veh-flow-pad-under, 10px))
    var(--veh-flow-pad-x, 12px)
    var(--veh-flow-pad-bottom, 12px);
  box-sizing: border-box;
}

/* --- 1. PLAT NOMOR + STNK : center, di bawah gambar ---
     background/radius/shadow dideklarasikan ulang di sini (nilai DEFAULT
     = aturan global _wo-layout.scss, hasil identik) supaya bisa di-override
     per halaman lewat variabel --veh-plate-* --- */
.wo-pic-plate {
  position: static;              /* global : absolute pojok kanan atas */
  top: auto;
  right: auto;
  align-self: center;            /* center horizontal */
  min-width: var(--veh-plate-min-w, 65%);   /* global : 183px */
  min-height: 0;                             /* global : 70px */
  padding: var(--veh-plate-pad, 4px 14px);   /* global : 6px 16px */
  margin-top: var(--veh-plate-mt, 2px);
  background: var(--veh-plate-bg, rgb(85, 85, 85));
  border-radius: var(--veh-plate-radius, 6px);
  box-shadow: var(--veh-plate-shadow, 0 2px 10px 0 rgba(0, 0, 0, 0.35));
}
.wo-plate-nopol {
  margin: 0;
  font-size: var(--veh-nopol-size, 16px);        /* global : 20px */
  letter-spacing: var(--veh-nopol-space, 3px);   /* global : 2px */
  color: var(--veh-plate-color, #ffffff);
}
.wo-plate-line {
  display: block;
  height: var(--veh-plate-line-h, 2px);
  background: var(--veh-plate-line-bg, #ffffff);
  margin: var(--veh-plate-line-margin, 3px 0);
}
.wo-plate-stnk {
  margin: 0;
  font-size: var(--veh-stnk-size, 11px);       /* global : 14px */
  letter-spacing: var(--veh-stnk-space, 2px);
  color: var(--veh-plate-color, #ffffff);
}

/* --- 2. ODOMETER : icon + nilai (center, tanpa label) --- */
.wo-pic-odo {
  position: static;              /* global : absolute pojok kanan bawah */
  bottom: auto;
  right: auto;
  display: flex;
  flex-direction: row;
  justify-content: center;
  align-items: center;
  gap: var(--veh-odo-gap, 6px);
}
.wo-pic-odo .wo-odo-img {                            /* global : 28px */
  width: var(--veh-odo-icon, 22px);
  height: var(--veh-odo-icon, 22px);
}
.wo-pic-odo .wo-odo-val {
  font-size: var(--veh-odo-size, 16px);
  font-weight: 700;
}

/* --- 3. GARIS JALAN : deretan JAJAR GENGGANG rounded (o / / / o)
     animasi = lampu brand menyala BERURUT kiri -> kanan lalu berulang
               (hanya opacity -> GPU composited, ringan)
     delay   = per segmen dikirim dari template (inline) lewat
               "animation-delay: inherit" di ::after --- */
.wo-road {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: var(--veh-road-end-gap, 8px);
  width: 100%;
  padding: var(--veh-road-pad, 4px);
  box-sizing: border-box;
}
.wo-road-dot {                   /* titik ujung : o ....... o */
  width: var(--veh-road-dot-size, 10px);
  height: var(--veh-road-dot-size, 10px);
  box-sizing: border-box;
  border-radius: 50%;
  border: var(--veh-road-dot-border, 2px) solid
          var(--veh-road-dot-color, rgba(185, 77, 31, 0.55));
  background: var(--veh-road-dot-bg, #ffffff);
  flex: 0 0 auto;
}
.wo-road-track {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: var(--veh-road-gap, 6px);
  flex: 1 1 auto;
  min-width: 0;
  height: var(--veh-road-thick, 10px);
}
/* 1 SEGMENT : kotak dimiringkan + sudut membulat = jajar genjang */
.wo-road-seg {
  position: relative;
  flex: 1 1 0;                   /* semua segmen sama lebar -> penuh s.d. akhir */
  min-width: 0;
  height: 100%;
  border-radius: var(--veh-road-radius, 4px);
  transform: skewX(var(--veh-road-tilt, -40deg));
  background: var(--veh-road-idle, rgba(185, 77, 31, 0.14));  /* idle (redup) */
}
/* lapisan CAHAYA brand di atas segmen — yang dianimasikan hanya opacity */
.wo-road-seg::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: inherit;        /* sudut mengikuti segmen (ikut miring) */
  background: var(
    --veh-road-lit,
    linear-gradient(
      90deg,
      var(--uki-brand-deep, #b94d1f) 0%,
      var(--uki-brand-solid, #bb3e08) 100%
    )
  );
  opacity: 0;
  animation-name: veh-seg-chase;
  animation-duration: var(--veh-road-speed, 1.5s);
  animation-timing-function: linear;
  animation-iteration-count: infinite;
  animation-delay: inherit;      /* <<< jeda per segmen dari inline style
                                    elemen induk (di <template>) */
}
/* lampu : nyala cepat -> hold -> padam -> menunggu giliran siklus berikutnya.
   Karena delay tiap segmen berurut, lampu berjalan kiri -> kanan -> ulang */
@keyframes veh-seg-chase {
  0%   { opacity: 0; }
  3%   { opacity: 1; }
  15%  { opacity: 1; }
  21%  { opacity: 1; }
  100% { opacity: 0; }
}

/* --- 4. BRAND + TYPE .......... icon warna + WARNA / MODEL | TAHUN --- */
.wo-pic-spec {
  display: flex;
  flex-direction: column;
  gap: var(--veh-spec-gap, 2px);
  min-width: 0;
}
.wo-pc-line1 {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: baseline;
  gap: var(--veh-line1-gap, 8px);
  min-width: 0;
}
.wo-pc-name {
  display: flex;
  flex-direction: row;       /* <<< SEJAJAR : BRAND TYPE MODEL | TAHUN */
  flex-wrap: wrap;           /* nama panjang -> turun baris dengan rapi,
                                TIDAK menabrak warna di kanan */
  align-items: baseline;     /* huruf sebaris rata pada garis dasar */
  gap: var(--veh-name-gap, 4px);
  min-width: 0;
  flex: 1 1 auto;            /* kolom kiri mengisi sisa ruang -> warna tetap
                                nempel kanan (justify-content: space-between) */
}
.wo-pic-spec .wo-pc-brand {
  margin: 0;
  font-size: var(--veh-brand-size, 17px);   /* global : 32px */
  font-weight: 700;
  line-height: 1.2;
}
.wo-pic-spec .wo-pc-type {
  margin: 0;
  font-size: var(--veh-type-size, 14px);
  font-weight: 600;
  overflow-wrap: break-word;
}
.wo-pc-color {
  display: inline-flex;
  align-items: center;
  gap: var(--veh-color-gap, 4px);
  flex: 0 0 auto;
  font-size: var(--veh-color-size, 11px);
  font-weight: 600;
  white-space: nowrap;
}
.wo-pic-spec .wo-pc-ic-img-small {            /* global : 18px */
  width: var(--veh-color-icon, 13px);
  height: var(--veh-color-icon, 13px);
}
.wo-pic-spec .wo-pc-model {
  margin: 0;
  font-size: var(--veh-model-size, 12px);     /* global : 13px */
  font-weight: 600;
  color: var(--veh-model-color, #666666);
  white-space: nowrap;         /* "MODEL | TAHUN" tidak terpotong di tengah */
}

/* --- 5. VIN : icon membentang MENCAKUP 2 baris (label + nilai),
     tombol History di sebelah KANAN --- */
.wo-pic-vin {
  display: flex;
  flex-direction: row;
  align-items: stretch;          /* icon ikut membentang 2 baris */
  gap: var(--veh-vin-gap, 8px);
  min-width: 0;
}
.wo-pic-vin .wo-pc-ic-img {
  width: var(--veh-vin-icon, 22px);  /* lebar icon — tinggi ikut 2 baris */
  height: auto;
  align-self: stretch;
  object-fit: contain;
  flex: 0 0 auto;
}
.wo-vin-info {
  display: flex;
  flex-direction: column;
  gap: var(--veh-vin-info-gap, 2px);
  min-width: 0;
}
.wo-pic-vin .wo-pc-label {
  font-size: var(--veh-vin-label-size, 11px);  /* global : 14px */
  font-weight: 500;
  color: var(--veh-vin-label-color, #888888);
  line-height: 1.2;
}
.wo-pic-vin .wo-pc-val {
  font-size: var(--veh-vin-val-size, 12px);    /* global : 16px */
  font-weight: 700;
  line-height: 1.2;
  white-space: normal;
  overflow-wrap: break-word;
  word-break: break-all;         /* VIN panjang -> aman walau sempit */
}

/* tombol history : sebelah kanan, center vertikal terhadap 2 baris VIN.
   bg/radius dideklarasikan ulang (nilai DEFAULT = global) supaya bisa
   di-override per halaman lewat --veh-hist-* */
.wo-pic-actions {
  display: flex;
  align-items: center;
  gap: 6px;            /* jarak antar tombol aksi (Change | History) */
  margin-left: auto;
  align-self: center;
  flex: 0 0 auto;
}
.wo-pic-actions .wo-odo-history {
  padding: var(--veh-hist-pad, 5px 8px);
  background: var(--veh-hist-bg, rgba(255, 255, 255, 0.55));
  border-radius: var(--veh-hist-radius, 8px);
}
.wo-pic-actions .wo-odo-history:hover {
  background: var(--veh-hist-hover-bg, rgba(192, 192, 192, 0.55));
}
.wo-pic-actions .wo-odo-img {
  width: var(--veh-hist-icon, 20px);
  height: var(--veh-hist-icon, 20px);
}
</style>