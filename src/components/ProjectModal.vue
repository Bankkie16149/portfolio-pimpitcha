<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  project: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['close']);
const dialogRef = ref(null);
const currentIndex = ref(0);
let pressedOutside = false;

const galleryImages = computed(() => {
  if (!props.project) return [];
  if (Array.isArray(props.project.images) && props.project.images.length > 0) {
    return props.project.images;
  }
  return props.project.imageUrl ? [props.project.imageUrl] : [];
});

const activeImageUrl = computed(
  () => galleryImages.value[currentIndex.value] || galleryImages.value[0] || ''
);

const safeExternalUrl = computed(() => {
  const raw = props.project?.externalUrl;
  if (!raw || typeof raw !== 'string') return '';
  try {
    const parsed = new URL(raw);
    return parsed.protocol === 'http:' || parsed.protocol === 'https:' ? parsed.href : '';
  } catch {
    return '';
  }
});

function setPhoto(index) {
  currentIndex.value = index;
}

function stepPhoto(delta) {
  const total = galleryImages.value.length;
  if (total <= 1) return;
  currentIndex.value = (currentIndex.value + delta + total) % total;
}

function handleKeydown(event) {
  if (!dialogRef.value?.open || galleryImages.value.length <= 1) return;
  if (event.key === 'ArrowLeft') {
    event.preventDefault();
    stepPhoto(-1);
  } else if (event.key === 'ArrowRight') {
    event.preventDefault();
    stepPhoto(1);
  }
}

const isOutside = (event, dialog) => {
  const rect = dialog.getBoundingClientRect();
  return (
    event.clientX < rect.left ||
    event.clientX > rect.right ||
    event.clientY < rect.top ||
    event.clientY > rect.bottom
  );
};

const handlePointerDown = (event) => {
  if (!dialogRef.value) return;
  pressedOutside = isOutside(event, dialogRef.value);
};

const handlePointerUp = (event) => {
  if (!dialogRef.value) return;
  if (pressedOutside && isOutside(event, dialogRef.value)) {
    dialogRef.value.close();
  }
  pressedOutside = false;
};

const handleClose = () => {
  if (dialogRef.value) dialogRef.value.returnValue = '';
  emit('close');
};

watch(
  () => props.project,
  (nextProject) => {
    currentIndex.value = 0;
    const dialog = dialogRef.value;
    if (!dialog) return;
    if (nextProject && !dialog.open) {
      dialog.showModal();
    } else if (!nextProject && dialog.open) {
      dialog.close();
    }
  }
);

onMounted(() => {
  const dialog = dialogRef.value;
  if (!dialog) return;
  window.addEventListener('keydown', handleKeydown);
  if (!('closedBy' in HTMLDialogElement.prototype)) {
    dialog.addEventListener('pointerdown', handlePointerDown);
    dialog.addEventListener('pointerup', handlePointerUp);
  }
});

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown);
  const dialog = dialogRef.value;
  if (!dialog) return;
  dialog.removeEventListener('pointerdown', handlePointerDown);
  dialog.removeEventListener('pointerup', handlePointerUp);
});
</script>

<template>
  <dialog
    ref="dialogRef"
    closedby="any"
    aria-labelledby="project-modal-title"
    class="w-[min(92vw,760px)] max-h-[88svh] m-auto p-0 rounded-xl bg-surface text-on-surface border border-outline-variant overflow-hidden"
    @close="handleClose"
  >
    <div v-if="project" class="max-h-[88svh] overflow-y-auto">
      <div class="sticky top-0 z-10 flex items-center justify-between gap-gutter-md px-gutter-md sm:px-gutter-lg md:px-gutter-xl py-gutter-md bg-surface/95 backdrop-blur border-b border-outline-variant">
        <div class="flex items-center gap-gutter-sm min-w-0">
          <span class="font-label text-label-md text-accent-gold tabular-nums shrink-0">{{ project.index }}</span>
          <span class="w-4 h-px bg-outline-variant shrink-0" aria-hidden="true" />
          <span class="font-label text-label-sm sm:text-label-md uppercase text-on-surface-variant tabular-nums truncate">
            {{ project.category }} · {{ project.year }}
          </span>
        </div>

        <form method="dialog" class="shrink-0">
          <button
            type="submit"
            autofocus
            aria-label="Close project details"
            class="w-10 h-10 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </form>
      </div>

      <div class="p-gutter-md sm:p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
        <!-- Adaptive Gallery Stage (supports portrait, square, and landscape without cropping) -->
        <div v-if="galleryImages.length > 0" class="flex flex-col gap-2.5">
          <div class="relative w-full rounded-lg overflow-hidden bg-surface-container-low flex items-center justify-center min-h-[220px] sm:min-h-[280px] max-h-[65svh]">
            <Transition name="page-fade" mode="out-in">
              <img
                :key="activeImageUrl"
                :src="activeImageUrl"
                :alt="project.imageAlt || project.title"
                class="max-w-full max-h-[65svh] w-auto h-auto object-contain"
              />
            </Transition>

            <template v-if="galleryImages.length > 1">
              <span
                class="absolute top-2.5 right-2.5 rounded-full bg-black/50 backdrop-blur-sm text-surface px-2.5 py-0.5 font-label text-[11px] tabular-nums"
              >
                {{ currentIndex + 1 }} / {{ galleryImages.length }}
              </span>

              <button
                type="button"
                aria-label="Previous photo"
                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-surface/85 backdrop-blur-sm text-on-surface inline-flex items-center justify-center hover:bg-surface hover:text-primary-deep transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                @click="stepPhoto(-1)"
              >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
              </button>
              <button
                type="button"
                aria-label="Next photo"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-surface/85 backdrop-blur-sm text-on-surface inline-flex items-center justify-center hover:bg-surface hover:text-primary-deep transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                @click="stepPhoto(1)"
              >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
              </button>
            </template>
          </div>

          <!-- Compact Thumbnail Strip (when 2+ photos exist) -->
          <div
            v-if="galleryImages.length > 1"
            class="flex items-center gap-2 overflow-x-auto pb-0.5"
            role="tablist"
            :aria-label="`Photos for ${project.title}`"
          >
            <button
              v-for="(imgUrl, photoIdx) in galleryImages"
              :key="`${imgUrl}-${photoIdx}`"
              type="button"
              role="tab"
              :aria-selected="String(currentIndex === photoIdx)"
              :aria-label="`View photo ${photoIdx + 1}`"
              class="shrink-0 w-14 sm:w-16 aspect-[4/3] rounded-sm overflow-hidden border bg-surface-container-low transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
              :class="
                currentIndex === photoIdx
                  ? 'border-primary-deep opacity-100 ring-1 ring-primary-deep/40'
                  : 'border-outline-variant/70 opacity-60 hover:opacity-100'
              "
              @click="setPhoto(photoIdx)"
            >
              <img :src="imgUrl" alt="" loading="lazy" class="w-full h-full object-contain" />
            </button>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-sm md:gap-gutter-md">
          <h1 id="project-modal-title" class="font-headline text-title-lg md:text-headline-md text-on-surface break-words">
            {{ project.title }}
          </h1>
          <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">
            {{ project.overview }}
          </p>
          <div v-if="safeExternalUrl" class="pt-gutter-xs">
            <a
              :href="safeExternalUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-gutter-xs rounded-full bg-primary-container text-on-primary-container px-gutter-lg py-2 font-label text-label-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span>{{ project.externalLabel || 'View External Link' }}</span>
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
            </a>
          </div>
        </div>

        <div class="pt-gutter-md border-t border-outline-variant grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase text-accent-gold">Role</span>
            <span class="font-body text-body-md text-on-surface">{{ project.role }}</span>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md uppercase text-accent-gold">Tools &amp; Craft</span>
            <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs">
              <span
                v-for="tool in project.tools"
                :key="tool"
                class="inline-flex items-center rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-gutter-xs font-label text-label-md"
              >
                {{ tool }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </dialog>
</template>
