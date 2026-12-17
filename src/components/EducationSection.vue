<script setup>
defineProps({
  education: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <section id="education" class="bg-surface-container-low py-11 sm:py-14 md:py-20 lg:py-section-lg">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin">
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ education.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-[32px] md:leading-[40px] lg:text-headline-lg text-on-surface">
            {{ education.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ education.subtitle }}
        </p>
      </div>

      <!-- Box-free editorial timeline -->
      <div class="divide-y divide-outline-variant">
        <article
          v-for="(entry, idx) in education.entries"
          :key="entry.id"
          v-reveal="{ delay: idx * 90 }"
          class="py-6 md:py-gutter-2xl grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-gutter-lg items-baseline"
        >
          <!-- Period & Level -->
          <div class="md:col-span-4 flex flex-col items-start gap-gutter-xs">
            <!-- Mobile pill badge -->
            <span
              class="md:hidden inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-md tabular-nums"
              :class="
                entry.badgeTone === 'primary'
                  ? 'bg-primary-container text-on-primary-container'
                  : 'bg-secondary-container text-on-secondary-container'
              "
            >
              {{ entry.period }}
            </span>
            <!-- Desktop typographic period -->
            <span
              class="hidden md:inline font-headline text-title-md tabular-nums"
              :class="entry.isCurrent ? 'text-primary-deep' : 'text-on-surface-variant'"
            >
              {{ entry.period }}
            </span>
            <span class="hidden md:inline font-label text-label-md uppercase text-on-surface-variant">
              {{ entry.level }}
            </span>
          </div>

          <!-- Institution & Description -->
          <div class="md:col-span-8 flex flex-col gap-1.5 md:gap-gutter-sm pt-1 md:pt-0">
            <h3 class="font-headline text-[16px] leading-[23px] md:text-title-lg text-on-surface">
              {{ entry.institution }}
            </h3>
            <p class="font-body text-[14px] leading-[22px] md:text-body-lg text-on-surface">
              {{ entry.degree }}
            </p>
            <p class="font-body text-[13.5px] leading-[21px] md:text-body-md text-on-surface-variant max-w-prose text-pretty">
              {{ entry.description }}
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
