<template>
  <div class="uki-picker">
    <!-- Preview + HEX + alpha -->
    <div class="uki-picker-head">
      <span class="uki-preview" :style="{ background: toHex8(color, alpha) }"></span>
      <input
        type="text"
        class="uki-hex-input form-control form-control-sm"
        :value="toHex8(color, alpha)"
        maxlength="9"
        spellcheck="false"
        @change="onHexInput"
        @keyup.enter="onHexInput"
      />
      <button
        type="button"
        class="btn btn-sm btn-light uki-reset"
        title="Reset ke warna default"
        @click="resetColor"
      >
        <i class="fa fa-refresh"></i>
      </button>
    </div>

    <!-- Area Saturasi (kiri-kanan) x Lightness (atas-bawah) -->
    <div
      ref="area"
      class="uki-picker-area"
      :style="{ background: 'hsl(' + Math.round(h) + ', 100%, 50%)' }"
      @mousedown="startArea"
    >
      <div class="uki-area-white"></div>
      <div class="uki-area-black"></div>
      <span class="uki-dot" :style="dotStyle"></span>
    </div>

    <!-- Hue -->
    <div ref="hue" class="uki-picker-bar uki-hue" @mousedown="startHue">
      <span class="uki-thumb" :style="{ left: hueLeft }"></span>
    </div>

    <!-- Lightness -->
    <div
      ref="light"
      class="uki-picker-bar uki-light"
      :style="{ background: 'linear-gradient(to right, #000, hsl(' + Math.round(h) + ', 100%, 50%), #fff)' }"
      @mousedown="startLight"
    >
      <span class="uki-thumb" :style="{ left: lightLeft }"></span>
    </div>

    <!-- Alpha -->
    <div ref="alphaBar" class="uki-picker-bar uki-alpha" @mousedown="startAlpha">
      <div class="uki-alpha-layer" :style="alphaLayerStyle"></div>
      <span class="uki-thumb" :style="{ left: alphaLeft }"></span>
    </div>
  </div>
</template>

<script>
import { hexToHsl, hslToHex, parseHex, toHex8, DEFAULT_THEME_HEX } from '@/utils/theme.js';

export default {
  name: 'UkiColorPicker',
  props: {
    // nilai dari parent, format: '+#rrggbb' atau '+#rrggbbaa'
    value: { type: String, default: '' },
    defaultHex: { type: String, default: DEFAULT_THEME_HEX },
    defaultAlpha: { type: Number, default: 0.8 }
  },
  data() {
    const seed = this.resolveSeed();
    const hsl = hexToHsl(seed.hex);
    return {
      h: hsl.h,
      s: hsl.s,
      l: hsl.l,
      alpha: seed.a
    };
  },
  watch: {
    value() {
      const seed = this.resolveSeed();
      const hsl = hexToHsl(seed.hex);
      this.h = hsl.h;
      this.s = hsl.s;
      this.l = hsl.l;
      this.alpha = seed.a;
    }
  },
  computed: {
    color() {
      return hslToHex(this.h, this.s, this.l);
    },
    dotStyle() {
      return {
        left: this.s + '%',
        top: (100 - this.l) + '%',
        background: this.color
      };
    },
    hueLeft() { return (this.h / 360 * 100) + '%'; },
    lightLeft() { return this.l + '%'; },
    alphaLeft() { return (this.alpha * 100) + '%'; },
    alphaLayerStyle() {
      return {
        background: 'linear-gradient(to right, rgba(0,0,0,0), ' + this.color + ')'
      };
    }
  },
  methods: {
    toHex8(hex, a) { return toHex8(hex, a); },
    resolveSeed() {
      const raw = String(this.value || '');
      if (raw.charAt(0) === '+') {
        return parseHex(raw.slice(1), this.defaultHex);
      }
      const c = Object.assign({ a: this.defaultAlpha }, parseHex(this.defaultHex, this.defaultHex));
      c.a = this.defaultAlpha;
      return c;
    },
    emit() {
      this.$emit('input', '+' + toHex8(this.color, this.alpha));
      this.$emit('change');
    },
    posIn(el, e, axis) {
      const r = el.getBoundingClientRect();
      let v = axis === 'x' ? (e.clientX - r.left) / r.width : (e.clientY - r.top) / r.height;
      return Math.max(0, Math.min(1, v));
    },
    setFromArea(e) {
      const el = this.$refs.area;
      if (!el) return;
      this.s = this.posIn(el, e, 'x') * 100;
      this.l = (1 - this.posIn(el, e, 'y')) * 100;
      this.emit();
    },
    setFromHue(e) {
      const el = this.$refs.hue;
      if (!el) return;
      this.h = this.posIn(el, e, 'x') * 360;
      this.emit();
    },
    setFromLight(e) {
      const el = this.$refs.light;
      if (!el) return;
      this.l = this.posIn(el, e, 'x') * 100;
      this.emit();
    },
    setFromAlpha(e) {
      const el = this.$refs.alphaBar;
      if (!el) return;
      this.alpha = Math.round(this.posIn(el, e, 'x') * 100) / 100;
      this.emit();
    },
    bindDrag(onMove) {
      const move = (ev) => onMove(ev);
      const up = () => {
        window.removeEventListener('mousemove', move);
        window.removeEventListener('mouseup', up);
      };
      window.addEventListener('mousemove', move);
      window.addEventListener('mouseup', up);
    },
    startArea(e) {
      e.preventDefault();
      this.setFromArea(e);
      this.bindDrag((ev) => this.setFromArea(ev));
    },
    startHue(e) {
      e.preventDefault();
      this.setFromHue(e);
      this.bindDrag((ev) => this.setFromHue(ev));
    },
    startLight(e) {
      e.preventDefault();
      this.setFromLight(e);
      this.bindDrag((ev) => this.setFromLight(ev));
    },
    startAlpha(e) {
      e.preventDefault();
      this.setFromAlpha(e);
      this.bindDrag((ev) => this.setFromAlpha(ev));
    },
    onHexInput(e) {
      const raw = String(e.target.value || '').trim().replace(/^#/, '');
      if (!/^[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/.test(raw)) {
        e.target.value = toHex8(this.color, this.alpha);
        return;
      }
      const p = parseHex(raw, this.color);
      const hsl = hexToHsl(p.hex);
      this.h = hsl.h;
      this.s = hsl.s;
      this.l = hsl.l;
      this.alpha = p.a;
      this.emit();
      e.target.value = toHex8(this.color, this.alpha);
    },
    resetColor() {
      const p = parseHex(this.defaultHex, DEFAULT_THEME_HEX);
      const hsl = hexToHsl(p.hex);
      this.h = hsl.h;
      this.s = hsl.s;
      this.l = hsl.l;
      this.alpha = this.defaultAlpha;
      this.emit();
    }
  }
};
</script>

<style scoped>
.uki-picker {
  width: 260px;
  max-width: 100%;
  box-sizing: border-box;
}
.uki-picker-head {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
}
.uki-preview {
  width: 26px;
  height: 26px;
  border-radius: 6px;
  border: 1px solid rgba(0, 0, 0, 0.15);
  margin-right: 8px;
  flex: 0 0 auto;
}
.uki-hex-input {
  width: 96px !important;
  height: 30px !important;
  font-family: monospace;
  font-size: 12px !important;
  padding: 2px 6px !important;
  margin-right: 6px;
}
.uki-reset {
  flex: 0 0 auto;
}
.uki-picker-area {
  position: relative;
  height: 110px;
  border-radius: 6px;
  cursor: crosshair;
  overflow: hidden;
  margin-bottom: 8px;
  touch-action: none;
}
.uki-area-white {
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, #fff, rgba(255, 255, 255, 0));
}
.uki-area-black {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, #000, rgba(0, 0, 0, 0));
}
.uki-dot {
  position: absolute;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  border: 2px solid #fff;
  box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.6);
  transform: translate(-50%, -50%);
  pointer-events: none;
}
.uki-picker-bar {
  position: relative;
  height: 14px;
  border-radius: 7px;
  cursor: pointer;
  margin-bottom: 8px;
  touch-action: none;
  box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.1);
}
.uki-hue {
  background: linear-gradient(to right,
    #f00 0%, #ff0 17%, #0f0 33%, #0ff 50%, #00f 67%, #f0f 83%, #f00 100%);
}
.uki-alpha {
  background-color: #fff;
  background-image:
    linear-gradient(45deg, #ccc 25%, transparent 25%),
    linear-gradient(-45deg, #ccc 25%, transparent 25%),
    linear-gradient(45deg, transparent 75%, #ccc 75%),
    linear-gradient(-45deg, transparent 75%, #ccc 75%);
  background-size: 10px 10px;
  background-position: 0 0, 0 5px, 5px -5px, -5px 0px;
  overflow: hidden;
}
.uki-alpha-layer {
  position: absolute;
  inset: 0;
}
.uki-thumb {
  position: absolute;
  top: 50%;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  background: #fff;
  border: 1px solid rgba(0, 0, 0, 0.35);
  transform: translate(-50%, -50%);
  pointer-events: none;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}
</style>