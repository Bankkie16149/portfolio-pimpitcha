<script setup>
import { ref } from 'vue';
import { uploadMediaFile } from '../../services/api';

const props = defineProps({
  modelValue: {
    type: Array,
    default: () => [],
  },
  folder: {
    type: String,
    default: 'activities',
  },
  label: {
    type: String,
    default: 'Photos',
  },
  maxImages: {
    type: Number,
    default: 10,
  },
});

const emit = defineEmits(['update:modelValue']);

const uploading = ref(false);
const uploadProgressText = ref('');
const uploadError = ref('');
const manualUrl = ref('');

async function handleFilesChange(event) {
  const files = Array.from(event.target.files || []);
  if (!files.length) return;

  const remainingSlots = props.maxImages - props.modelValue.length;
  if (remainingSlots <= 0) {
    uploadError.value = `Maximum ${props.maxImages} images allowed.`;
    event.target.value = '';
    return;
  }

  const selected = files.slice(0, remainingSlots);
  const oversized = selected.find((f) => f.size > 10 * 1024 * 1024);
  if (oversized) {
    uploadError.value = `"${oversized.name}" exceeds the 10 MB limit.`;
    event.target.value = '';
    return;
  }

  uploadError.value = '';
  uploading.value = true;

  const updated = [...props.modelValue];
  try {
    for (let i = 0; i < selected.length; i++) {
      uploadProgressText.value = `Uploading ${i + 1} / ${selected.length}…`;
      const url = await uploadMediaFile(selected[i], props.folder);
      updated.push(url);
      emit('update:modelValue', [...updated]);
    }
  } catch (error) {
    uploadError.value = error.message || 'Upload failed.';
  } finally {
    uploading.value = false;
    uploadProgressText.value = '';
    event.target.value = '';
  }
}

function addManualUrl() {
  const trimmed = manualUrl.value.trim();
  if (!trimmed) return;
  if (props.modelValue.length >= props.maxImages) {
    uploadError.value = `Maximum ${props.maxImages} images allowed.`;
    return;
  }
  uploadError.value = '';
  emit('update:modelValue', [...props.modelValue, trimmed]);
  manualUrl.value = '';
}

function removeImage(index) {
  const next = props.modelValue.filter((_, i) => i !== index);
  emit('update:modelValue', next);
}

function moveImage(index, direction) {
  const target = index + direction;
  if (target < 0 || target >= props.modelValue.length) return;
  const next = [...props.modelValue];
  [next[index], next[target]] = [next[target], next[index]];
  emit('update:modelValue', next);
}
</script>

<template>
  <div class="flex flex-col gap-gutter-sm">
    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
      <label class="font-label text-label-md uppercase text-on-surface">
        {{ label }} ({{ modelValue.length }}/{{ maxImages }})
      </label>
      <label
        class="inline-flex items-center gap-gutter-xs rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-1.5 font-label text-label-md hover:bg-secondary transition-colors"
        :class="uploading || modelValue.length >= maxImages ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'"
      >
        <span
          v-if="uploading"
          class="w-3.5 h-3.5 rounded-full border-2 border-on-secondary-container/30 border-t-on-secondary-container animate-spin"
          aria-hidden="true"
        />
        <span v-else class="material-symbols-outlined text-body-md" aria-hidden="true">add_photo_alternate</span>
        <span>{{ uploading ? uploadProgressText : 'Upload Photos' }}</span>
        <input
          type="file"
          multiple
          accept="image/jpeg,image/png,image/webp"
          class="hidden"
          :disabled="uploading || modelValue.length >= maxImages"
          @change="handleFilesChange"
        />
      </label>
    </div>

    <!-- Optional direct URL input -->
    <div class="flex flex-col sm:flex-row gap-gutter-xs">
      <input
        v-model="manualUrl"
        type="url"
        placeholder="Or paste image URL and click Add…"
        class="flex-1 rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
        @keydown.enter.prevent="addManualUrl"
      />
      <button
        type="button"
        :disabled="!manualUrl.trim() || modelValue.length >= maxImages"
        class="rounded-full border border-outline-variant px-gutter-md py-2 font-label text-label-md text-on-surface hover:border-primary hover:text-primary-deep transition-colors disabled:opacity-40"
        @click="addManualUrl"
      >
        Add URL
      </button>
    </div>

    <!-- Upload progress bar -->
    <div
      v-if="uploading"
      class="w-full h-1 rounded-full bg-outline-variant/60 overflow-hidden"
      role="status"
      aria-live="polite"
    >
      <div class="h-full w-1/2 rounded-full bg-primary animate-loader-bar" />
    </div>

    <p class="font-body text-xs text-on-surface-variant">
      JPG, PNG, WebP · Max 10 MB per photo · First photo is used as the cover.
    </p>
    <p v-if="uploadError" class="font-body text-sm text-primary-deep">{{ uploadError }}</p>

    <!-- Uploaded Gallery Grid -->
    <div
      v-if="modelValue.length > 0"
      class="pt-gutter-xs grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-gutter-sm"
    >
      <div
        v-for="(url, idx) in modelValue"
        :key="`${url}-${idx}`"
        class="relative group rounded-md overflow-hidden border border-outline-variant bg-surface"
      >
        <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container-low">
          <img :src="url" :alt="`Photo ${idx + 1}`" class="w-full h-full object-cover" />
        </div>

        <!-- Cover badge on first photo -->
        <span
          v-if="idx === 0"
          class="absolute top-1.5 left-1.5 rounded-full bg-on-surface/80 text-surface px-2 py-0.5 font-label text-[10px] uppercase"
        >
          Cover
        </span>

        <!-- Reorder & Delete Controls -->
        <div class="p-1.5 flex items-center justify-between gap-1 bg-surface border-t border-outline-variant/60">
          <div class="flex items-center gap-1">
            <button
              type="button"
              :disabled="idx === 0"
              aria-label="Move photo left"
              class="w-6 h-6 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low disabled:opacity-30"
              @click="moveImage(idx, -1)"
            >
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chevron_left</span>
            </button>
            <button
              type="button"
              :disabled="idx === modelValue.length - 1"
              aria-label="Move photo right"
              class="w-6 h-6 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low disabled:opacity-30"
              @click="moveImage(idx, 1)"
            >
              <span class="material-symbols-outlined text-[15px]" aria-hidden="true">chevron_right</span>
            </button>
          </div>
          <button
            type="button"
            aria-label="Remove photo"
            class="w-6 h-6 rounded-full inline-flex items-center justify-center text-primary-deep hover:bg-primary-container/40"
            @click="removeImage(idx)"
          >
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">close</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
