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

      <!-- Sleek editorial row list separated only by 1px hairline dividers -->
      <div class="divide-y divide-outline-variant border-b border-outline-variant">
        <button
          v-for="(item, idx) in awards.items"
          :key="item.id"
          v-reveal="{ delay: idx * 60 }"
          type="button"
          class="w-full text-left group py-4 md:py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-1 md:gap-gutter-md items-center transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm"
          :class="item.activityId || item.projectId ? 'cursor-pointer' : 'cursor-default'"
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
              class="font-headline text-[15px] leading-[22px] md:text-title-md text-on-surface transition-colors duration-state-change ease-state-change"
              :class="item.activityId || item.projectId ? 'group-hover:text-primary-deep' : ''"
            >
              {{ item.title }}
            </span>
          </div>
          <div class="md:col-span-5 md:text-right">
            <span class="font-body text-[13.5px] leading-[20px] md:text-body-md text-on-surface-variant">
              {{ item.organization }}
            </span>
          </div>
        </button>
      </div>
    </div>
  </section>
</template>
