<script setup>
import { ref, reactive, computed, watch, onMounted, onUnmounted } from 'vue';

defineProps({
  awards: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['select-award']);

const portraitMap = reactive({});
const dialogRef = ref(null);
const activeAward = ref(null);
const activePhotoIndex = ref(0);
let pressedOutside = false;

function getImages(item) {
  if (!item) return [];
  if (Array.isArray(item.images) && item.images.length > 0) {
    return item.images;
  }
  return item.imageUrl ? [item.imageUrl] : [];
}

function handleImageLoad(url, event) {
  const img = event?.target;
  if (!url || !img || !img.naturalWidth || !img.naturalHeight) return;
  portraitMap[url] = img.naturalHeight > img.naturalWidth;
}

const activeImages = computed(() => getImages(activeAward.value));
const activeImageUrl = computed(
  () => activeImages.value[activePhotoIndex.value] || activeImages.value[0] || ''
);

function openLightbox(item, startIndex = 0) {
  if (getImages(item).length === 0) return;
  activeAward.value = item;
  activePhotoIndex.value = startIndex;
}

function closeLightbox() {
  if (dialogRef.value?.open) {
    dialogRef.value.close();
  }
  activeAward.value = null;
}

function stepPhoto(delta) {
  const total = activeImages.value.length;
  if (total <= 1) return;
  activePhotoIndex.value = (activePhotoIndex.value + delta + total) % total;
}

function handleJumpRelated(item) {
  closeLightbox();
  emit('select-award', item);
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

const handleDialogClose = () => {
  if (dialogRef.value) dialogRef.value.returnValue = '';
  activeAward.value = null;
};

function handleKeydown(event) {
  if (!dialogRef.value?.open || activeImages.value.length <= 1) return;
  if (event.key === 'ArrowLeft') {
    event.preventDefault();
    stepPhoto(-1);
  } else if (event.key === 'ArrowRight') {
    event.preventDefault();
    stepPhoto(1);
  }
}

watch(activeAward, (next) => {
  const dialog = dialogRef.value;
  if (!dialog) return;
  if (next && !dialog.open) {
    dialog.showModal();
  } else if (!next && dialog.open) {
    dialog.close();
  }
});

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
  <section id="awards" class="bg-surface-container-low py-11 sm:py-14 md:py-20 lg:py-section-lg">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin">
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ awards.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-[32px] md:leading-[40px] lg:text-headline-lg text-on-surface">
            {{ awards.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ awards.subtitle }}
        </p>
      </div>

      <!-- Editorial Row List with Optional Side Thumbnail & Lightbox -->
      <div class="divide-y divide-outline-variant border-b border-outline-variant">
        <article
          v-for="(item, idx) in awards.items"
          :key="item.id"
          v-reveal="{ delay: idx * 60 }"
          class="group py-5 md:py-7 lg:py-gutter-xl flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 lg:gap-gutter-xl"
        >
          <!-- Optional Award Photo / Certificate Thumbnail -->
          <button
            v-if="getImages(item).length > 0"
            type="button"
            :aria-label="`View photos for ${item.title}`"
            class="group/thumb relative w-full sm:w-36 md:w-44 lg:w-48 shrink-0 aspect-[4/3] rounded-lg overflow-hidden bg-surface border border-outline-variant/60 flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            @click="openLightbox(item, 0)"
          >
            <img
              :src="getImages(item)[0]"
              :alt="item.imageAlt || item.title"
              loading="lazy"
              class="w-full h-full transition-transform duration-surface-enter ease-surface-enter"
              :class="
                portraitMap[getImages(item)[0]]
                  ? 'object-contain p-2 group-hover/thumb:scale-[1.03]'
                  : 'object-cover group-hover/thumb:scale-105'
              "
              @load="handleImageLoad(getImages(item)[0], $event)"
            />

            <!-- Multi-photo count badge -->
            <span
              v-if="getImages(item).length > 1"
              class="absolute top-2 right-2 inline-flex items-center gap-1 rounded-full bg-black/55 backdrop-blur-sm text-surface px-2 py-0.5 font-label text-[10px] tabular-nums"
            >
              <span class="material-symbols-outlined text-[12px]" aria-hidden="true">photo_library</span>
              <span>{{ getImages(item).length }}</span>
            </span>

            <!-- Subtle zoom cue on hover -->
            <span
              class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-surface/85 backdrop-blur-sm text-on-surface inline-flex items-center justify-center opacity-0 group-hover/thumb:opacity-100 transition-opacity duration-state-change"
              aria-hidden="true"
            >
              <span class="material-symbols-outlined text-[16px]">zoom_in</span>
            </span>
          </button>

          <!-- Editorial Award Info -->
          <div class="flex-1 min-w-0 grid grid-cols-1 lg:grid-cols-12 gap-1.5 lg:gap-gutter-md lg:items-center">
            <div class="lg:col-span-2">
              <span class="font-label text-label-md lg:text-label-lg text-accent-gold tabular-nums">
                {{ item.year }}
              </span>
            </div>

            <div class="lg:col-span-6 flex items-baseline lg:items-center gap-gutter-xs md:gap-gutter-sm min-w-0">
              <span class="text-accent-gold shrink-0" aria-hidden="true">✦</span>
              <button
                v-if="item.activityId || item.projectId"
                type="button"
                class="text-left font-headline text-[15.5px] leading-[23px] md:text-title-md text-on-surface hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm break-words"
                @click="emit('select-award', item)"
              >
                {{ item.title }}
              </button>
              <h3
                v-else
                class="font-headline text-[15.5px] leading-[23px] md:text-title-md text-on-surface break-words"
              >
                {{ item.title }}
              </h3>
            </div>

            <div class="lg:col-span-4 lg:text-right flex flex-col items-start lg:items-end gap-1.5">
              <span class="font-body text-[13.5px] leading-[20px] md:text-body-md text-on-surface-variant text-pretty">
                {{ item.organization }}
              </span>

              <div class="flex flex-wrap items-center gap-2">
                <button
                  v-if="item.activityId || item.projectId"
                  type="button"
                  class="inline-flex items-center gap-1 rounded-full border border-outline-variant bg-surface px-3 py-1 font-label text-[11px] text-on-surface-variant hover:border-primary hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                  @click="emit('select-award', item)"
                >
                  <span>{{ item.activityId ? 'View Activity' : 'View Project' }}</span>
                </button>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- Award Photo Lightbox Modal (supports portrait, landscape, & multi-photo gallery) -->
    <dialog
      ref="dialogRef"
      closedby="any"
      aria-labelledby="award-lightbox-title"
      class="w-[min(92vw,820px)] max-h-[88svh] m-auto p-0 rounded-xl bg-surface text-on-surface border border-outline-variant overflow-hidden"
      @close="handleDialogClose"
    >
      <div v-if="activeAward" class="max-h-[88svh] overflow-y-auto">
        <!-- Sticky Modal Header -->
        <div class="sticky top-0 z-10 flex items-center justify-between gap-gutter-md px-gutter-md sm:px-gutter-lg py-gutter-md bg-surface/95 backdrop-blur border-b border-outline-variant">
          <div class="flex items-center gap-gutter-sm min-w-0">
            <span class="font-label text-label-md text-accent-gold tabular-nums shrink-0">
              {{ activeAward.year }}
            </span>
            <span class="w-4 h-px bg-outline-variant shrink-0" aria-hidden="true" />
            <h2 id="award-lightbox-title" class="font-headline text-body-md sm:text-title-md text-on-surface truncate">
              {{ activeAward.title }}
            </h2>
          </div>

          <form method="dialog" class="shrink-0">
            <button
              type="submit"
              autofocus
              aria-label="Close award photos"
              class="w-10 h-10 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-primary-deep transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
          </form>
        </div>

        <!-- Adaptive Gallery Stage -->
        <div class="p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
          <div class="relative w-full rounded-lg overflow-hidden bg-surface-container-low flex items-center justify-center min-h-[220px] sm:min-h-[280px] max-h-[65svh]">
            <Transition name="page-fade" mode="out-in">
              <img
                :key="activeImageUrl"
                :src="activeImageUrl"
                :alt="activeAward.imageAlt || activeAward.title"
                class="max-w-full max-h-[65svh] w-auto h-auto object-contain"
              />
            </Transition>

            <template v-if="activeImages.length > 1">
              <span
                class="absolute top-2.5 right-2.5 rounded-full bg-black/50 backdrop-blur-sm text-surface px-2.5 py-0.5 font-label text-[11px] tabular-nums"
              >
                {{ activePhotoIndex + 1 }} / {{ activeImages.length }}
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

          <!-- Thumbnail Strip when 2+ photos exist -->
          <div
            v-if="activeImages.length > 1"
            class="flex items-center gap-2 overflow-x-auto pb-0.5"
            role="tablist"
            :aria-label="`Photos for ${activeAward.title}`"
          >
            <button
              v-for="(imgUrl, photoIdx) in activeImages"
              :key="`${imgUrl}-${photoIdx}`"
              type="button"
              role="tab"
              :aria-selected="String(activePhotoIndex === photoIdx)"
              :aria-label="`View photo ${photoIdx + 1}`"
              class="shrink-0 w-14 sm:w-16 aspect-[4/3] rounded-sm overflow-hidden border bg-surface-container-low transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
              :class="
                activePhotoIndex === photoIdx
                  ? 'border-primary-deep opacity-100 ring-1 ring-primary-deep/40'
                  : 'border-outline-variant/70 opacity-60 hover:opacity-100'
              "
              @click="activePhotoIndex = photoIdx"
            >
              <img :src="imgUrl" alt="" loading="lazy" class="w-full h-full object-contain" />
            </button>
          </div>

          <!-- Organization & Related Link Footer -->
          <div class="pt-gutter-sm border-t border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface-variant">
              {{ activeAward.organization }}
            </p>
            <button
              v-if="activeAward.activityId || activeAward.projectId"
              type="button"
              class="self-start sm:self-auto inline-flex items-center gap-1.5 rounded-full bg-primary-container text-on-primary-container px-gutter-md py-1.5 font-label text-label-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change"
              @click="handleJumpRelated(activeAward)"
            >
              <span>{{ activeAward.activityId ? 'View Related Activity' : 'View Related Project' }}</span>
            </button>
          </div>
        </div>
      </div>
    </dialog>
  </section>
</template>
