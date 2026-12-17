<script setup>
import { reactive } from 'vue';

defineProps({
  activities: {
    type: Object,
    required: true,
  },
});

const activeIndices = reactive({});

function getImages(item) {
  if (Array.isArray(item.images) && item.images.length > 0) {
    return item.images;
  }
  return item.imageUrl ? [item.imageUrl] : [];
}

function getCurrentIndex(item) {
  const imgs = getImages(item);
  const idx = activeIndices[item.id] ?? 0;
  return idx >= imgs.length ? 0 : idx;
}

function setPhoto(item, index) {
  activeIndices[item.id] = index;
}

function stepPhoto(item, delta) {
  const imgs = getImages(item);
  if (imgs.length <= 1) return;
  const current = getCurrentIndex(item);
  activeIndices[item.id] = (current + delta + imgs.length) % imgs.length;
}
</script>

<template>
  <section id="activities" class="bg-surface py-11 sm:py-14 md:py-section-lg">
    <div class="max-w-7xl mx-auto px-5 sm:px-gutter-lg md:px-page-margin">
      <!-- Editorial Section Header -->
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ activities.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
            {{ activities.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ activities.subtitle }}
        </p>
      </div>

      <!-- Box-free Editorial Activity Rows with Multi-Photo Gallery -->
      <div class="divide-y divide-outline-variant">
        <article
          v-for="(item, idx) in activities.items"
          :id="`activity-${item.id}`"
          :key="item.id"
          v-reveal="{ delay: idx * 80 }"
          class="scroll-mt-24 group py-7 md:py-gutter-2xl grid grid-cols-1 sm:grid-cols-12 gap-5 lg:gap-gutter-2xl items-center"
        >
          <!-- Activity Photo / Gallery -->
          <div class="sm:col-span-5 flex flex-col gap-2.5">
            <div class="relative aspect-[4/3] w-full rounded-lg md:rounded-xl overflow-hidden bg-surface-container-low">
              <Transition name="page-fade" mode="out-in">
                <img
                  v-if="getImages(item).length > 0"
                  :key="getImages(item)[getCurrentIndex(item)]"
                  :src="getImages(item)[getCurrentIndex(item)]"
                  :alt="item.imageAlt || item.title"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-[1.03]"
                />
              </Transition>

              <!-- Counter badge & Prev/Next controls when 2+ photos exist -->
              <template v-if="getImages(item).length > 1">
                <span
                  class="absolute top-2.5 right-2.5 rounded-full bg-black/50 backdrop-blur-sm text-surface px-2.5 py-0.5 font-label text-[11px] tabular-nums"
                >
                  {{ getCurrentIndex(item) + 1 }} / {{ getImages(item).length }}
                </span>

                <button
                  type="button"
                  aria-label="Previous photo"
                  class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-surface/85 backdrop-blur-sm text-on-surface inline-flex items-center justify-center hover:bg-surface hover:text-primary-deep transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                  @click="stepPhoto(item, -1)"
                >
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                </button>
                <button
                  type="button"
                  aria-label="Next photo"
                  class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-surface/85 backdrop-blur-sm text-on-surface inline-flex items-center justify-center hover:bg-surface hover:text-primary-deep transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                  @click="stepPhoto(item, 1)"
                >
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                </button>
              </template>
            </div>

            <!-- Compact Thumbnail Strip (only shown when 2+ photos exist) -->
            <div
              v-if="getImages(item).length > 1"
              class="flex items-center gap-2 overflow-x-auto pb-0.5"
              role="tablist"
              :aria-label="`Photos for ${item.title}`"
            >
              <button
                v-for="(imgUrl, photoIdx) in getImages(item)"
                :key="`${imgUrl}-${photoIdx}`"
                type="button"
                role="tab"
                :aria-selected="String(getCurrentIndex(item) === photoIdx)"
                :aria-label="`View photo ${photoIdx + 1}`"
                class="shrink-0 w-12 sm:w-14 aspect-[4/3] rounded-sm overflow-hidden border transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                :class="
                  getCurrentIndex(item) === photoIdx
                    ? 'border-primary-deep opacity-100 ring-1 ring-primary-deep/40'
                    : 'border-outline-variant/70 opacity-60 hover:opacity-100'
                "
                @click="setPhoto(item, photoIdx)"
              >
                <img :src="imgUrl" alt="" loading="lazy" class="w-full h-full object-cover" />
              </button>
            </div>
          </div>

          <!-- Activity Editorial Details -->
          <div class="sm:col-span-7 flex flex-col items-start gap-3 md:gap-gutter-md">
            <!-- Index, Period & Role -->
            <div class="flex flex-wrap items-center gap-gutter-sm md:gap-gutter-md">
              <span class="font-label text-label-md text-accent-gold tabular-nums">
                {{ String(idx + 1).padStart(2, '0') }}
              </span>
              <span class="w-4 h-px bg-outline-variant" aria-hidden="true" />
              <span class="font-label text-label-md text-primary-deep tabular-nums">
                {{ item.period }}
              </span>
              <span
                class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-md"
                :class="
                  item.badgeTone === 'primary'
                    ? 'bg-primary-container text-on-primary-container'
                    : 'bg-secondary-container text-on-secondary-container'
                "
              >
                {{ item.role }}
              </span>
            </div>

            <!-- Activity Title -->
            <h3
              class="font-headline text-[16px] leading-[23px] md:text-headline-md text-on-surface group-hover:text-primary-deep transition-colors duration-state-change ease-state-change text-balance"
            >
              {{ item.title }}
            </h3>

            <!-- Key Takeaway / What Was Gained -->
            <div class="border-l-2 border-secondary pl-3 md:pl-gutter-md flex flex-col gap-1 max-w-prose">
              <span class="font-label text-[10px] md:text-label-sm uppercase text-accent-gold">
                ✦ Key Takeaway
              </span>
              <p class="font-body text-[13.5px] leading-[21px] md:text-body-md text-on-surface-variant text-pretty">
                {{ item.takeaway }}
              </p>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
