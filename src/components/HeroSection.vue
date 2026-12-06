<script setup>
defineProps({
  profile: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <section
    id="about"
    class="relative bg-surface pt-gutter-lg pb-gutter-2xl md:pt-gutter-2xl md:pb-section-lg"
  >
    <!-- Subtle background orbital line geometry (Desktop) -->
    <svg
      class="hidden md:block pointer-events-none absolute -top-24 -left-32 w-96 h-96 opacity-60"
      viewBox="0 0 400 400"
      fill="none"
      aria-hidden="true"
    >
      <circle cx="200" cy="200" r="180" stroke="#E5D6CE" stroke-width="1" stroke-dasharray="4 6" />
      <circle cx="200" cy="200" r="130" stroke="#E5D6CE" stroke-width="0.75" />
    </svg>

    <div class="max-w-7xl mx-auto px-gutter-lg md:px-page-margin relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-gutter-2xl items-center">
        <!-- Left Editorial Column -->
        <div class="lg:col-span-7 flex flex-col items-start gap-gutter-xl">
          <div class="flex items-center gap-gutter-sm md:gap-gutter-md">
            <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
              {{ profile.sectionLabel }}
            </span>
            <span class="w-6 md:w-8 h-px bg-outline-variant" aria-hidden="true" />
            <span class="hidden sm:inline font-label text-label-md uppercase text-accent-gold">
              {{ profile.roleTagline }}
            </span>
            <span class="sm:hidden font-label text-label-md uppercase text-accent-gold">
              {{ profile.roleTaglineMobile }}
            </span>
          </div>

          <h1
            class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance"
          >
            {{ profile.headlinePrefix }}
            <span class="italic font-medium text-primary-deep">{{ profile.headlineEmphasis }}</span>
            {{ profile.headlineSuffix }}
          </h1>

          <!-- Mobile-only inline Arch Portrait (matches Stitch mobile layout) -->
          <div class="lg:hidden relative mx-auto w-full max-w-xs py-gutter-md">
            <svg
              class="pointer-events-none absolute -inset-5 w-[calc(100%+2.5rem)] h-[calc(100%+2.5rem)]"
              viewBox="0 0 360 440"
              fill="none"
              aria-hidden="true"
            >
              <circle cx="185" cy="215" r="165" stroke="#E5D6CE" stroke-width="1" stroke-dasharray="4 6" />
              <circle cx="48" cy="128" r="4" fill="#E9C679" />
              <circle cx="318" cy="300" r="3.5" fill="#E8B4B8" />
            </svg>

            <div class="relative aspect-[3/4] w-full rounded-t-full rounded-b-lg overflow-hidden bg-surface-container-low">
              <img
                :src="profile.portraitUrl"
                :alt="profile.portraitAlt"
                fetchpriority="high"
                class="w-full h-full object-cover object-top"
              />
            </div>
          </div>

          <p class="font-body text-body-md md:text-body-lg text-on-surface-variant max-w-prose text-pretty">
            {{ profile.bio }}
          </p>

          <div class="w-full sm:w-auto pt-gutter-xs md:pt-gutter-sm flex flex-wrap items-center gap-gutter-lg">
            <a
              href="#works"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-full bg-secondary-container text-on-secondary-container px-gutter-xl py-gutter-md font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-secondary hover:text-on-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span>Explore Selected Works</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
            </a>

            <a
              href="#education"
              class="hidden sm:inline-flex font-label text-label-lg text-on-surface-variant hover:text-primary-deep transition-colors duration-state-change ease-state-change items-center gap-gutter-xs"
            >
              <span>Academic Background</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">east</span>
            </a>
          </div>
        </div>

        <!-- Desktop Right Portrait Arch Column -->
        <div class="hidden lg:flex lg:col-span-5 justify-end">
          <div class="relative w-full max-w-sm">
            <svg
              class="pointer-events-none absolute -inset-8 w-[calc(100%+4rem)] h-[calc(100%+4rem)]"
              viewBox="0 0 420 500"
              fill="none"
              aria-hidden="true"
            >
              <circle cx="230" cy="240" r="195" stroke="#E5D6CE" stroke-width="1" stroke-dasharray="5 7" />
              <circle cx="62" cy="140" r="5" fill="#E9C679" />
              <circle cx="388" cy="340" r="4" fill="#E8B4B8" />
            </svg>

            <div class="relative aspect-[3/4] w-full rounded-t-full rounded-b-xl overflow-hidden bg-surface-container-low">
              <img
                :src="profile.portraitUrl"
                :alt="profile.portraitAlt"
                fetchpriority="high"
                class="w-full h-full object-cover object-top"
              />
            </div>

            <div class="mt-gutter-md flex items-center justify-between px-gutter-xs">
              <span class="font-label text-label-md text-on-surface-variant">
                {{ profile.location }}
              </span>
              <span class="font-label text-label-md text-accent-gold tabular-nums">
                {{ profile.cohort }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
