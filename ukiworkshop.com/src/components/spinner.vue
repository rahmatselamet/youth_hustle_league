<template>
  <transition name="fade">
    <div class="loader" v-show="$store.state.spinner">
      <div class="spinner-glow"></div>
      <div class="loading-text">Processing . . .</div>
    </div>
  </transition>
</template>

<script>
export default {
  name: 'Spinner',
};
</script>

<style scoped lang="scss">
.loader {
  position: fixed;
  top: 0; bottom: 0; left: 0; right: 0;
  background: rgba(255,255,255,0.85);
  display: flex; flex-direction: column;
  justify-content: center; align-items: center;
  z-index: 99999;
}

.spinner-glow {
  width: 64px;
  height: 64px;
  border: 6px solid var(--uki-brand-weak, rgba(185,77,31,0.18));
  border-top: 6px solid var(--uki-brand, rgba(185, 77, 31, 0.8));
  border-radius: 50%;
  animation: spinnerGlow 1s linear infinite;
}

@keyframes spinnerGlow {
  0% { transform: rotate(0deg);}
  100% { transform: rotate(360deg);}
}

.loading-text {
  margin-top: 18px;
  font-size: 18px;
  font-weight: bold;
  color: var(--uki-text-secondary, rgba(185, 77, 31, 0.8));
  text-shadow: 0 1px 2px #fff8;
  letter-spacing: 1px;
}
</style>