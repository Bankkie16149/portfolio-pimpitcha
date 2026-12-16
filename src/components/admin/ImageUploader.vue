<script setup>
import { ref } from 'vue';
import { uploadMediaFile } from '../../services/api';

const props = defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  folder: {
    type: String,
    default: 'general',
  },
  label: {
    type: String,
    default: 'Image',
  },
});

const emit = defineEmits(['update:modelValue', 'uploaded']);
const uploading = ref(false);
const uploadError = ref('');

async function handleFileChange(event) {
  const file = event.target.files?.[0];
  if (!file) return;

  if (file.size > 10 * 1024 * 1024) {
    uploadError.value = 'File is too large. Maximum allowed size is 10 MB.';
    event.target.value = '';
    return;
  }

  uploadError.value = '';
  uploading.value = true;
  try {
    const url = await uploadMediaFile(file, props.folder);
    emit('update:modelValue', url);
    emit('uploaded', url);
  } catch (error) {
    uploadError.value = error.message || 'Upload failed.';
  } finally {
    uploading.value = false;
    event.target.value = '';
  }
}
</script>

<template>
  <div class="flex flex-col gap-gutter-xs">
    <label class="font-label text-label-md uppercase text-on-surface">{{ label }}</label>
    <div class="flex flex-col sm:flex-row gap-gutter-sm items-start sm:items-center">
      <input
        :value="modelValue"
        type="text"
        :disabled="uploading"
        placeholder="https://... or upload from device"
        class="flex-1 w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary disabled:opacity-60"
        @input="emit('update:modelValue', $event.target.value)"
      />
      <label
        class="shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-gutter-sm font-label text-label-md hover:bg-secondary transition-colors"
        :class="uploading ? 'opacity-80 cursor-wait' : 'cursor-pointer'"
      >
        <span
          v-if="uploading"
          class="w-3.5 h-3.5 rounded-full border-2 border-on-secondary-container/30 border-t-on-secondary-container animate-spin"
          aria-hidden="true"
        />
        <span v-else class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
        <span>{{ uploading ? 'Uploading…' : 'Upload' }}</span>
        <input
          type="file"
          accept="image/jpeg,image/png,image/webp"
          class="hidden"
          :disabled="uploading"
          @change="handleFileChange"
        />
      </label>
    </div>

    <!-- Indeterminate upload progress bar -->
    <div
      v-if="uploading"
      class="w-full h-1 rounded-full bg-outline-variant/60 overflow-hidden"
      role="status"
      aria-live="polite"
    >
      <div class="h-full w-1/2 rounded-full bg-primary animate-loader-bar" />
    </div>

    <p class="font-body text-xs text-on-surface-variant">JPG, PNG, WebP · Max 10 MB</p>
    <p v-if="uploadError" class="font-body text-sm text-primary-deep">{{ uploadError }}</p>
    <div
      v-if="modelValue"
      class="mt-gutter-xs relative w-44 aspect-[4/3] rounded-md overflow-hidden border border-outline-variant bg-surface-container-low"
    >
      <img
        :src="modelValue"
        alt="Preview"
        class="w-full h-full object-cover transition-opacity duration-state-change"
        :class="{ 'opacity-40': uploading }"
      />
      <div
        v-if="uploading"
        class="absolute inset-0 flex items-center justify-center bg-surface/40 backdrop-blur-[1px]"
      >
        <span class="w-5 h-5 rounded-full border-2 border-primary-deep/30 border-t-primary-deep animate-spin" />
      </div>
    </div>
  </div>
</template>
