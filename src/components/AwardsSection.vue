<script setup>
defineProps({
  awards: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['select-award']);
</script>

<template>
  <section id="awards" class="bg-surface-container-low py-gutter-2xl md:py-section-lg">
    <div class="max-w-7xl mx-auto px-gutter-lg md:px-page-margin">
      <div
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ awards.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
            {{ awards.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ awards.subtitle }}
        </p>
      </div>

      <!-- Sleek editorial row list separated only by 1px hairline dividers -->
      <div class="divide-y divide-outline-variant border-b border-outline-variant">
        <button
          v-for="item in awards.items"
          :key="item.id"
          type="button"
          class="w-full text-left group py-gutter-lg md:py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xs md:gap-gutter-md items-center transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm"
          @click="emit('select-award', item)"
        >
          <div class="md:col-span-2">
            <span class="font-label text-label-md md:text-label-lg text-on-surface-variant tabular-nums">
              {{ item.year }}
            </span>
          </div>
          <div class="md:col-span-5 flex items-baseline md:items-center gap-gutter-xs md:gap-gutter-sm">
            <span class="text-accent-gold" aria-hidden="true">✦</span>
            <span
              class="font-headline text-title-md text-on-surface group-hover:text-primary-deep transition-colors duration-state-change ease-state-change"
            >
              {{ item.title }}
            </span>
          </div>
          <div class="md:col-span-4">
            <span class="font-body text-body-md text-on-surface-variant">
              {{ item.organization }}
            </span>
          </div>
          <div class="hidden md:flex md:col-span-1 md:justify-end">
            <span
              class="material-symbols-outlined text-title-md text-on-surface-variant group-hover:text-primary-deep transition-colors duration-state-change ease-state-change"
              aria-hidden="true"
            >
              arrow_outward
            </span>
          </div>
        </button>
      </div>
    </div>
  </section>
</template>
