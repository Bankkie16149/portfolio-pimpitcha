<script setup>
defineProps({
  activities: {
    type: Object,
    required: true,
  },
});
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

      <!-- Box-free Editorial Activity Rows with Photo -->
      <div class="divide-y divide-outline-variant">
        <article
          v-for="(item, idx) in activities.items"
          :id="`activity-${item.id}`"
          :key="item.id"
          v-reveal="{ delay: idx * 80 }"
          class="scroll-mt-24 group py-7 md:py-gutter-2xl grid grid-cols-1 sm:grid-cols-12 gap-5 lg:gap-gutter-2xl items-center"
        >
          <!-- Activity Image -->
          <div class="sm:col-span-5">
            <div class="aspect-[4/3] w-full rounded-lg md:rounded-xl overflow-hidden bg-surface-container-low">
              <img
                :src="item.imageUrl"
                :alt="item.imageAlt || item.title"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105"
              />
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
