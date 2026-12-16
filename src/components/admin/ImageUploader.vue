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
        placeholder="https://... or upload from device"
        class="flex-1 w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
        @input="emit('update:modelValue', $event.target.value)"
      />
      <label
        class="shrink-0 cursor-pointer inline-flex items-center gap-gutter-xs rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-gutter-sm font-label text-label-md hover:bg-secondary transition-colors"
      >
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">upload</span>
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
    <p class="font-body text-xs text-on-surface-variant">JPG, PNG, WebP · Max 10 MB</p>
    <p v-if="uploadError" class="font-body text-sm text-primary-deep">{{ uploadError }}</p>
    <div
      v-if="modelValue"
      class="mt-gutter-xs w-44 aspect-[4/3] rounded-md overflow-hidden border border-outline-variant bg-surface-container-low"
    >
      <img :src="modelValue" alt="Preview" class="w-full h-full object-cover" />
    </div>
  </div>
</template>
