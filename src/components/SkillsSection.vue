<script setup>
defineProps({
  skills: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <section id="skills" class="bg-surface py-11 sm:py-14 md:py-20 lg:py-section-lg relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin">
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ skills.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-[32px] md:leading-[40px] lg:text-headline-lg text-on-surface">
            {{ skills.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ skills.subtitle }}
        </p>
      </div>

      <!-- Open, box-free responsive 1 → 2 (tablet) → 3 (desktop) column typographic layout -->
      <div class="pt-7 md:pt-10 lg:pt-gutter-2xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 md:gap-10 lg:gap-gutter-2xl">
        <div
          v-for="(category, idx) in skills.categories"
          :key="category.id"
          v-reveal="{ delay: idx * 100 }"
          class="flex flex-col gap-gutter-md md:gap-gutter-lg"
        >
          <div class="flex items-center gap-gutter-sm">
            <span
              class="w-2 h-2 rounded-full"
              :class="category.dotColor === 'primary-container' ? 'bg-primary-container' : 'bg-secondary'"
              aria-hidden="true"
            />
            <h3 class="font-headline text-title-md text-on-surface">
              {{ category.title }}
            </h3>
          </div>

          <!-- Desktop editorial bullet list -->
          <ul class="hidden md:flex flex-col gap-gutter-md font-body text-body-md text-on-surface-variant">
            <li
              v-for="item in category.items"
              :key="item"
              class="flex items-center gap-gutter-sm"
            >
              <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0" aria-hidden="true" />
              <span>{{ item }}</span>
            </li>
          </ul>

          <!-- Desktop tool chips -->
          <div class="hidden md:flex pt-gutter-sm flex-wrap gap-gutter-sm">
            <span
              v-for="chip in category.chips"
              :key="chip"
              class="inline-flex items-center rounded-full bg-secondary-container text-on-secondary-container px-gutter-md py-gutter-xs font-label text-label-md"
            >
              {{ chip }}
            </span>
          </div>

          <!-- Mobile chip cluster (matches Stitch mobile design) -->
          <div class="flex md:hidden flex-wrap gap-2">
            <span
              v-for="chip in category.mobileChips"
              :key="chip"
              class="inline-flex items-center rounded-full bg-secondary-container text-on-secondary-container px-3 py-1 font-label text-[11px]"
            >
              {{ chip }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
