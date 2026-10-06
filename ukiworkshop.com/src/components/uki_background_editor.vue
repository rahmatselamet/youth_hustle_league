<template>
  <div class="uki-bg-editor">
    <!-- Pilihan sumber background -->
    <div class="uki-bg-options">
      <!-- Opsi Branch (hanya muncul jika allowBranch = true di change_profile) -->
      <div
        v-if="allowBranch"
        class="uki-bg-option"
        :class="{ active: mode === 'branch' }"
        @click="setMode('branch')"
        :title="branchLabel ? 'Follow ' + branchLabel + ' background' : 'Follow Branch Background'"
      >
        <i class="fa fa-sitemap uki-bg-opt-icon"></i>
        <span class="uki-bg-opt-name">Branch</span>
      </div>

      <!-- Opsi No Background -->
      <div
        class="uki-bg-option"
        :class="{ active: mode === 'none' }"
        @click="setMode('none')"
        title="Tanpa background (Putih Bersih)"
      >
        <i class="fa fa-ban uki-bg-opt-icon text-muted"></i>
        <span class="uki-bg-opt-name">No Background</span>
      </div>

      <!-- Opsi Default Sistem (abs_2.jpeg) -->
      <div
        class="uki-bg-option"
        :class="{ active: mode === 'default' }"
        @click="setMode('default')"
        title="Default Background Sistem (Texture)"
      >
        <i class="fa fa-desktop uki-bg-opt-icon"></i>
        <span class="uki-bg-opt-name">Default</span>
      </div>

      <!-- Opsi Color -->
      <div
        class="uki-bg-option"
        :class="{ active: mode === 'color' }"
        @click="setMode('color')"
        title="Pilih warna sendiri"
      >
        <i class="fa fa-paint-brush uki-bg-opt-icon"></i>
        <span class="uki-bg-opt-name">Color</span>
      </div>

      <!-- Opsi Image Upload -->
      <div
        class="uki-bg-option"
        :class="{ active: mode === 'image' }"
        @click="setMode('image')"
        title="Upload gambar sendiri"
      >
        <i class="fa fa-picture-o uki-bg-opt-icon"></i>
        <span class="uki-bg-opt-name">Image</span>
      </div>
    </div>

    <p v-if="mode === 'branch' && branchLabel" class="uki-bg-note mt-2">
      Following the branch background <strong>{{ branchLabel }}</strong>.
    </p>

    <!-- Picker warna (mode color) -->
    <div v-if="mode === 'color'" class="mt-2">
      <UkiColorPicker
        v-model="colorModel"
        :default-hex="'#111827'"
        :default-alpha="1"
        @change="onColorChange"
      />
    </div>

    <!-- Upload gambar (mode image) -->
    <div v-if="mode === 'image'" class="mt-2">
      <div class="uki-bg-preview">
        <img v-if="previewUrl" :src="previewUrl" alt="Background Preview" />
        <div v-else class="uki-bg-preview-empty">No Image Yet</div>
      </div>
      <input
        type="file"
        class="form-control mt-2"
        accept="image/jpeg,image/jpg,image/png,image/webp"
        @change="onFileChange"
      />
      <small class="text-muted d-block mt-1">
        Maximum 3 MB · JPG / PNG / WEBP · file saved as-is without compression.
      </small>
      <div v-if="fileError" class="text-danger size12">{{ fileError }}</div>
      <button
        v-if="hasImage"
        type="button"
        class="btn btn-sm btn-light mt-2"
        @click="removeBackground"
      >
        <i class="fa fa-trash"></i> Remove Background
      </button>
    </div>

    <!-- Overlay & Blur (Muncul pada mode image, color, dan default) -->
    <div v-if="mode === 'color' || mode === 'image' || mode === 'default'" class="uki-bg-sliders mt-2">
      <label class="uki-bg-label">
        Dark Overlay: <strong>{{ Math.round(overlay * 100) }}%</strong>
      </label>
      <input
        type="range"
        class="uki-bg-range"
        min="0"
        max="0.7"
        step="0.05"
        :value="overlay"
        @input="onOverlay"
      />

      <label class="uki-bg-toggle mt-2">
        <input type="checkbox" :checked="blur" @change="onBlur" />
        <span>Blur Background</span>
      </label>
    </div>
  </div>
</template>

<script>
import UkiColorPicker from '@/components/uki_color_picker';
import { parseHex } from '@/utils/theme.js';

export default {
  name: 'UkiBackgroundEditor',
  components: { UkiColorPicker },
  props: {
    // null | 'default' | 'color' | 'image' (null = no background)
    type: { type: String, default: null },
    // '+#hex[aa]' untuk mode color
    value: { type: String, default: '' },
    // path relatif file yang sudah tersimpan di server
    imagePath: { type: String, default: '' },
    blur: { type: Boolean, default: false },
    overlay: { type: Number, default: 0 },
    // aktifkan opsi "ikut branch" (dipakai di change_profile)
    allowBranch: { type: Boolean, default: false },
    // nama cabang, misal 'Honda Karawang'
    branchLabel: { type: String, default: '' },
    // true = user sedang mode inherit branch
    inherit: { type: Boolean, default: false },
    // URL background branch (untuk preview saat mode branch)
    branchImageUrl: { type: String, default: '' },
    // warna background branch (untuk preview saat mode branch)
    branchColor: { type: String, default: '' }
  },
  data() {
    return {
      mode: 'none',
      colorModel: '',
      file: null,
      filePreview: null,
      fileError: ''
    };
  },
  computed: {
    hasImage() {
      return !!(this.imagePath || this.file);
    },
    previewUrl() {
      if (this.filePreview) return this.filePreview;
      if (this.branchImageUrl) return this.branchImageUrl;
      return '';
    }
  },
  watch: {
    type() { this.syncMode(); },
    value() {
      if (this.mode === 'color') {
        this.colorModel = this.value || '';
      }
    },
    inherit() {
      this.syncMode();
      this.colorModel = this.value || '';
    }
  },
  created() {
    this.syncMode();
    this.colorModel = this.value || '';
  },
  methods: {
    syncMode() {
      if (this.inherit) {
        this.mode = 'branch';
      } else if (this.type === 'default') {
        this.mode = 'default';
      } else if (this.type === 'color') {
        this.mode = 'color';
        this.colorModel = this.value || '';
      } else if (this.type === 'image') {
        this.mode = 'image';
      } else {
        this.mode = 'none';
      }
    },
    setMode(mode) {
      this.mode = mode;
      this.file = null;
      this.filePreview = null;
      this.fileError = '';

      if (mode === 'branch') {
        this.emitAll(null, '', false, 0, false);
        return;
      }
      if (mode === 'none') {
        this.emitAll(null, '', false, 0, false);
        return;
      }
      if (mode === 'default') {
        this.emitAll('default', '', this.blur, this.overlay, false);
        return;
      }
      if (mode === 'color') {
        if (!this.colorModel) {
          this.colorModel = '+' + parseHex('#111827').hex + 'ff';
        }
        this.emitAll('color', this.colorModel, this.blur, this.overlay, false);
        return;
      }
      // mode image: tetap pertahankan setting gambar lama jika ada
      this.emitAll('image', '', this.blur, this.overlay, false);
    },
    onColorChange() {
      this.emitAll('color', this.colorModel, this.blur, this.overlay, false);
    },
    onFileChange(e) {
      const _ = this;
      _.fileError = '';
      const file = e.target.files[0];
      if (!file) return;

      if (file.size > 3 * 1024 * 1024) {
        _.fileError = 'File size exceeds 3 MB.';
        e.target.value = '';
        return;
      }
      const allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
      if (allowed.indexOf(file.type) === -1) {
        _.fileError = 'The format must be JPG, PNG, or WEBP.';
        e.target.value = '';
        return;
      }

      _.file = file;
      _.filePreview = URL.createObjectURL(file);
      _.emitAll('image', '', this.blur, this.overlay, false, file);
    },
    onOverlay(e) {
      const val = (e.target.value === '' ? this.overlay : parseFloat(e.target.value)) || 0;
      this.emitAll(this.mode === 'none' ? null : this.mode, this.colorModel, this.blur, val, false, this.file);
    },
    onBlur(e) {
      this.emitAll(this.mode === 'none' ? null : this.mode, this.colorModel, e.target.checked, this.overlay, false, this.file);
    },
    removeBackground() {
      this.file = null;
      this.filePreview = null;
      this.fileError = '';
      this.colorModel = '';
      this.mode = 'none';
      this.emitAll(null, '', false, 0, true);
    },
    emitAll(type, value, blur, overlay, removed, file) {
      const isBranch = this.mode === 'branch';
      this.$emit('change', {
        type: type,
        value: value || '',
        blur: blur,
        overlay: overlay,
        removed: !!removed,
        file: file || null,
        inherit: isBranch
      });
    }
  }
};
</script>

<style scoped>
.uki-bg-editor { width: 100%; max-width: 360px; }
.uki-bg-options { display: flex; flex-wrap: wrap; gap: 8px; }
.uki-bg-option {
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  width: 82px; height: 56px; border-radius: 8px; cursor: pointer;
  border: 2px solid #e8e8e8; background: #ffffff;
  transition: border 0.2s, transform 0.2s; user-select: none;
}
.uki-bg-option.active {
  border: 3px solid var(--uki-brand-solid, #bb3e08);
  transform: translateY(-3px);
  box-shadow: 0 4px 12px 0 rgba(31,38,135,0.15);
}
.uki-bg-opt-icon { font-size: 15px; margin-bottom: 3px; }
.uki-bg-opt-name { font-size: 10px; font-weight: 500; text-align: center; line-height: 1.1; }

.uki-bg-note { font-size: 12px; color: #6b7280; }
.uki-bg-preview {
  width: 100%; height: 120px; border-radius: 8px; overflow: hidden;
  border: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: center;
  background: #f9fafb;
}
.uki-bg-preview img { width: 100%; height: 100%; object-fit: cover; }
.uki-bg-preview-empty { font-size: 12px; color: #9ca3af; }

.uki-bg-sliders { border-top: 1px solid #f3f4f6; padding-top: 10px; }
.uki-bg-label { font-size: 12px; margin-bottom: 4px; display: block; }
.uki-bg-range { width: 100%; }
.uki-bg-toggle { display: flex; align-items: center; gap: 8px; font-size: 12px; cursor: pointer; }
</style>