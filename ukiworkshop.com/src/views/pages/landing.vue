<template>
  <div class="landing-root">
    <!-- Lang Selector di pojok kanan atas -->
      <div class="lang-floating">
        <span class="lang-btn active">ID</span>
        <span class="text-dark"> | </span>
        <span class="lang-btn">EN</span>
      </div>
    <header class="landing-header">
      <!-- Kiri: Logo + Search Bar -->
      <div class="header-left">
        <div class="header-logo">
          <img src="/img/logo-symbol.png" alt="Logo" class="logo-img" />
        </div>
        <div class="header-search">
          <div class="input-group group-transparent" style="width:400px;">
            <input type="text" placeholder="Search. . ." class="form-control form-control-sm" />
            <div class="input-group-text">
              <i class="fa fa-search text-dark"></i>
            </div>
          </div>
        </div>
      </div>
      <!-- Kanan: Navigation Menu + Sign In -->
      <div class="header-right">
        <nav class="header-nav">
          <ul>
            <li>
              <a href="#">
                <i class="fa fa-home header-nav"></i>
                Beranda
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fa fa-wrench header-nav"></i>
                Layanan
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fa fa-gear header-nav"></i>
                Suku Cadang
              </a>
            </li>
            <li>
              <a href="#">
                <i class="fa fa-users header-nav"></i>
                Tentang Kami
              </a>
            </li>
          </ul>
        </nav>
        <div class="header-signin">
          <router-link to="/login">
            <a href="#" class="signin-btn" title="Sign In">
              <i class="fa fa-sign-in"></i>
            </a>
          </router-link>
        </div>
      </div>
    </header>
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-inner">
        <div class="hero-left">
          <!-- Baris 1 -->
          <div class="hero-row hero-row-1">
            <div class="hero-col hero-col-1">
              <div class="hero-title">
                <span class="hero-title-main">PERAWATAN & PERBAIKAN</span><br>
                <span class="hero-title-sub">KENDARAAN</span><br>
                <span class="hero-title-roda">RODA 4</span>
              </div>
              <div class="hero-col1-bottom">
                <transition name="slide-up">
                  <div
                    :key="activeIndex"
                    class="hero-anim-text hero-anim-text-wrapper"
                    v-html="currentText.replace(/\n/g, '<br>')"
                  >
                    {{ currentText }}
                  </div>
                </transition>
              </div>
            </div>
            <div class="hero-col hero-col-2">
              <!-- Baris 1: Komponen baru -->
              <div class="hero-col2-top">
                <!-- Nanti kamu isi komponen baru di sini -->
              </div>
              <div class="hero-title-op">
                <div class="hero-op-flex">
                  <!-- Kolom 1 -->
                  <div class="hero-op-col hero-op-col1">
                    <div class="hero-op-label">Jam<br>Operasional</div>
                    <div class="hero-op-phone">
                      <i class="fa fa-phone text-success"></i>
                         08158882153
                    </div>
                  </div>
                  <!-- Garis pemisah -->
                  <div class="hero-op-divider"></div>
                  <!-- Kolom 2 -->
                  <div class="hero-op-col hero-op-col2">
                    <div>
                      <span class="hero-op-day">Senin - Sabtu</span><br>
                      <span class="hero-op-time">08:00 - 16:30</span>
                    </div>
                    <div class="hero-op-sunday">
                      <span class="hero-op-day text-muted">Minggu</span><br>
                      <span class="hero-op-close">Tutup</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Baris 2 -->
          <div class="hero-row hero-row-2">
            <!-- <div class="hero-since">SINCE 1991</div> -->
            <div class="hero-bar-container">
              <div class="hero-bar-anim"></div>
            </div>
          </div>
        </div>
        <div class="hero-spacer"></div>
        <div class="hero-right">
          <!-- Konten sisi kanan -->
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: "LandingPage",
  data() {
    return {
      animTexts: [
        `1991\nBerangkat dari kebutuhan hidup\ndan keberanian mengambil langkah pertama,\n\nUKI Motor dimulai sebagai bengkel kecil ganti oli.`,
        `1995\nPada 5 Juli 1995,\nUKI Motor resmi menjadi bengkel binaan\n\nPT. Astra International Tbk. dalam program UKM jasa.`,
        `1998\nSeiring berjalannya waktu,\nusaha ini dibina oleh\n\nYayasan Dharma Bhakti Astra pada tahun 1998.`,
        `2000\nBekerja sama dengan bengkel yang ada di\nkota bandung, Viersa Motor.\n\nNama bengkel berubah menjadi UKI Viersa Motor.`,
        `2002\nHanya berjalan 2 tahun,\nUKI Viersa Motor berakhir.\n\nPemilik mengalami kerugian baik secara finansial dan non finansial`,
        `2003\nPemilik membuka usaha lagi. Masih dengan nama\n\nUKI Motor.\nDan semua kembali dari “nol”`,
        `2005\nUKI Motor diberikan kewenangan dari\nPT. Astra Daihatsu Motor serta dijembatani oleh YDBA sebagai\n\n“Autorizhed Workshop Service Daihatsu” di wilayah Cianjur`,
        `2006\nUntuk pertama kalinya,\n\nDSO - Sales Operation satu lokasi dengan UKI Motor.`,
        `2013\nMengikuti perkembangan teknologi,\nUKI Motor memperbarui logo\n\nsebagai simbol adaptasi dan berkelanjutan.`,
        `2015\nSeiring pesatnya perkembangan teknologi dan meningkatnya penjualan unit,\nPT. Astra International memutuskan pemisahan lokasi\ndivisi penjualan dan layanan UKI Motor\nkarena keterbatasan kapasitas area.`,
        `2024\n26 Agustus 2024\nPemilik dan pihak manajemen melakukan transformasi\nsebagai upaya keberlanjutan usaha di masa akan datang. UKI Motor menjadi.....\n\n"UKI Workshop"`,
      ],
      activeIndex: 0,
      intervalId: null,
      animDelay: 4000 // ms, bisa di-adjust
    };
  },
  computed: {
    currentText() {
      return this.animTexts[this.activeIndex];
    }
  },
  mounted() {
    this.intervalId = setInterval(() => {
      this.activeIndex =
        (this.activeIndex + 1) % this.animTexts.length;
    }, this.animDelay);
  },
  beforeDestroy() {
    clearInterval(this.intervalId);
  }
};
</script>

<style scoped>
.landing-root {
  position: relative;
  min-height: 660px;
  padding-top: 18px;
  /* background: url('/img/background/big-sur.jpg') center center/cover no-repeat; */
  /* background: #ad480e; */
  /* border-radius: 18px; */
}
.landing-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 32px;
  height: 65px;
  background: rgba(255, 255, 255, 0.85);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.18);
  border-radius: 18px;
  margin: 20px;
}
.header-left {
  display: flex;
  align-items: center;
  gap: 28px; /* jarak logo dan search bar */
}
.header-logo {
  display: flex;
  align-items: center;
}
.logo-img {
  height: 38px;
  width: auto;
}
.header-search {
  max-width: 260px;
}
.form-control {
  background: rgba(255,255,255,0.18);
  border: 1px solid rgba(255,255,255,0.25);
  color: var(--uki-header-text, #502814);
  box-shadow: 0 2px 8px 0 rgba(31,38,135,0.2);
  border-radius: 8px;
  font-size: 14px;
  padding: 8px 12px;
}
.header-right {
  display: flex;
  align-items: center;
  gap: 28px; /* jarak nav menu dan sign in */
}
.header-nav ul {
  display: flex;
  gap: 28px;
  list-style: none;
  margin: 0;
  padding: 0;
}
.header-nav li a {
  text-decoration: none;
  color: var(--uki-text-body, #272727);
  font-weight: 400;
  font-size: 14px;
  transition: color 0.2s;
  /* background: rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 8px 0 rgba(31, 38, 135, 0.20);
  padding: 4px 8px;
  border-radius: 6px; */
}
.header-nav li a:hover {
  color: var(--uki-text-link-hover, var(--uki-brand, rgba(185, 77, 31, 0.8)));
}
.header-signin {
  /* margin-left: 0px; */
}
.signin-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  /* background: rgba(255,255,255,0.18); */
  /* border: 1px solid rgba(255,255,255,0.25); */
  border-radius: 8px;
  /* color: #272727; */
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  font-size: 28px;
  padding: 8px 8px;
  transition: background 0.2s, color 0.2s;
}
.signin-btn:hover {
  /* background: var(--uki-brand, rgba(185, 77, 31, 0.8)); */
  /* border: 1px solid rgba(255,255,255,0.25);
  border-radius: 8px; */
  font-size: 36px;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  transition: background 0.2s, color 0.2s, font-size 0.2s;
  transform: translateY(-3px);
}
.lang-floating {
  position: absolute;
  top: 0px;
  right: 0px;
  z-index: 1001;
  display: flex;
  align-items: center;
  padding: 0 52px;
  border-radius: 8px;
  min-width: 60px;
  height: 38px;
  gap: 8px;
  /* background: rgba(255,255,255,0.18);
  border: 1px solid rgba(255,255,255,0.25);
  box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10); */
  font-weight: 600;
}
.lang-btn {
  cursor: pointer;
  font-size: 13px;
  font-weight: 600;
  color: #272727;
  padding: 2px 8px;
  border-radius: 6px;
  transition: background 0.2s, color 0.2s;
}
.lang-btn.active,
.lang-btn:hover {
  /* background: rgba(185, 77, 31, 0.08); */
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
}
/* Hero Section */
.hero-section {
  /* width: 100%; */
  min-height: 540px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 20px;
  /* background: url('/img/uki-workshop-straight.png') center center/contain no-repeat; */
  /* background: url('/img/background/big-sur.jpg') center center/cover no-repeat; */
  background: rgba(255, 255, 255, 0.75);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.18);
  border-radius: 28px;
  position: relative;
  overflow: hidden;
}
.hero-inner {
  display: flex;
  flex-direction: row;
  width: 100%;
  max-width: 97%;
  padding: 20px 20px;
  /* gap: 20px; jarak antara sisi kiri dan kanan */
  min-height: 480px;
  /* background: url('/img/background/big-sur.jpg') center center/cover no-repeat; */
  /* background: rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 8px 0 rgba(31, 38, 135, 0.20);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px); */
  border-radius: 8px;
}
.hero-right {
  flex: 0 0 34%;
  max-width: 34%;
  min-width: 220px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  /* background: url('/img/background/bg-blue.jpg') center center/cover no-repeat; */
  background: rgba(255, 255, 255, 0.8);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.18);
  border-radius: 18px;
}
.hero-spacer {
  flex: 0 0 20px; /* ubah sesuai kebutuhan, misal 2% atau 20px */
  max-width: 20px;
  min-width: 20px;
}
.hero-left {
  flex: 0 0 65%;
  max-width: 65%;
  min-width: 320px;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  position: relative;
  /* background: url('/img/background/bg-blue.jpg') center center/cover no-repeat; */
  background: rgba(255, 255, 255, 0.85);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.18);
  border-radius: 18px;
  padding: 32px 24px;
  box-sizing: border-box;
}
.hero-row {
  display: flex;
  width: 100%;
  align-items: center;
  margin-bottom: 18px;
}
.hero-row-1 {
  display: flex;
  flex-direction: row;
  height: 80%;
  width: 100%;
  gap: 0;
}
.hero-col {
  flex: 1 1 0;
  display: flex;
  align-items: flex-start;
}
.hero-col-1 {
  flex: 3 1 0;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: flex-start;
  height: 100%;
}
.hero-title {
  font-size: 3rem;
  font-weight: 800;
  color: #272727;
  line-height: 1;
  letter-spacing: 1px;
  text-align: left;
  height: 60%
}
.hero-title-main {
  font-size: 42px;
  font-weight: 800;
  color: #272727;
  letter-spacing: 1px;
}
.hero-title-sub {
  font-size: 42px;
  font-weight: 600;
  color: #272727;
  letter-spacing: 4px;
}
.hero-title-roda {
  font-size: 42px;
  font-weight:400;
  color: #272727;
  letter-spacing: 6px;
}
.hero-title-op {
  display: flex;
  align-items: flex-end;
  justify-content: flex-end;
  height: 40%;
  width: 100%;
  text-align: left;
  font-size: 16px;
  line-height: 1;
  font-weight: 500;
  color: #272727;
  margin-top: auto;
}
.hero-col1-bottom {
  width: 90%;
  height: 40%;
  align-self: stretch;
  /* background: rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 8px 0 rgba(31, 38, 135, 0.20);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-radius: 8px; */
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  min-height: 54px;
}
.hero-anim-text-wrapper {
  width: 100%;
  height: 100%;
  position: relative;
  display: flex;
  align-items: center; /* tengah vertikal */
  justify-content: flex-start; /* tengah horizontal */
}
.hero-anim-text {
  font-size: 12px;
  font-weight: 500;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  letter-spacing: 1px;
  padding: 8px 0 8px 8px;
  min-height: 38px;
  white-space: nowrap;
  /* Optional: glass effect */
  /* background: rgba(255,255,255,0.18); border-radius: 8px; */
}

/* Animasi transisi dari bawah ke atas */
.slide-up-enter-active,
.slide-up-leave-active {
  transition: opacity 2s cubic-bezier(.55,0,.1,1), transform 2s cubic-bezier(.55,0,.1,1);
  position: absolute;
  left: 0;
  right: 0;
}
.slide-up-enter {
  opacity: 0;
  transform: translateY(30%);
}
.slide-up-enter-to {
  opacity: 1;
  transform: translateY(0);
}
.slide-up-leave {
  opacity: 1;
  transform: translateY(0);
}
.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-30%);
}
.hero-col-2 {
  flex: 1 1 0;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: flex-end;
  height: 100%;
  position: relative;
}
.hero-col2-top {
  width:100%;
  height: 50%;
  align-self: stretch;
  background: rgba(255, 255, 255, 0.8);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.18);
  border-radius: 8px;
}
.hero-op-flex {
  display: flex;
  align-items: stretch;
  background: none;
  border-radius: 8px;
  box-shadow: none;
  min-width: 330px;
  gap: 0;
}
.hero-op-col {
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 10px 18px;
}
.hero-op-col1 {
  align-items: flex-end;
  justify-content: space-between;
  text-align: right;
  min-width: 120px;
  padding-right: 0px;
}
.hero-op-label {
  font-size: 18px;
  font-weight: 600;
  color: #272727;
  /* margin-bottom: 18px; */
  letter-spacing: 1px;
}
.hero-op-phone {
  font-size: 16px;
  font-weight: 400;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  margin-top: 32px;
  letter-spacing: 1px;
}
.hero-op-divider {
  width: 3px;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  margin: 0 12px;
  border-radius: 2px;
}
.hero-op-col2 {
  align-items: flex-start;
  justify-content: center;
  min-width: 140px;
  padding-left: 0px;
}
.hero-op-day {
  font-size: 14px;
  font-weight: 400;
  color: #272727;
  letter-spacing: 1px;
}
.hero-op-time {
  font-size: 18px;
  font-weight: 600;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  letter-spacing: 1px;
}
.hero-op-sunday {
  margin-top: 32px;
}
.hero-op-close {
  font-size: 18px;
  font-weight: 400;
  color: #eb5045;
  letter-spacing: 2px;
}
.hero-row-2 {
  display: flex;
  flex-direction: row;
  align-items: flex-end;
  height: 10%;
  width: 100%;
  margin-top: auto;
  gap: 18px;
}
.hero-bar-container {
  flex: 1 1 0;
  height: 18px;
  background: var(--uki-brand-tint, rgba(185, 77, 31, 0.12));
  border-radius: 8px;
  overflow: hidden;
  position: relative;
}
.hero-bar-anim {
  height: 100%;
  width: 100%;
  background: linear-gradient(90deg, var(--uki-brand-solid, #bb3e08) 0%, var(--uki-brand-mid, #fbbf77) 100%);
  border-radius: 8px;
  transform-origin: left;
  transform: scaleX(0);
  animation: heroBarFill 45s linear infinite;
}
@keyframes heroBarFill {
  0% { transform: scaleX(0); }
  90% { transform: scaleX(1); }
  100% { transform: scaleX(0); }
}
</style>