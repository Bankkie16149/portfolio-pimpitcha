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
    class="relative overflow-hidden bg-on-surface pt-24 pb-10 sm:pt-28 sm:pb-12 md:pt-32 md:pb-16 lg:pt-44 lg:pb-section-lg"
  >
    <!-- Hero Background Image with subtle dark fade -->
    <div v-if="profile.heroBgUrl" class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
      <img
        :src="profile.heroBgUrl"
        alt=""
        fetchpriority="high"
        decoding="async"
        class="w-full h-full object-cover object-top"
      />
      <!-- Soft dark editorial fade overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-black/45 via-black/40 to-black/60" />
      <div class="absolute inset-0 bg-gradient-to-r from-black/30 via-transparent to-black/25" />
    </div>

    <!-- Subtle background orbital line geometry (Desktop) -->
    <svg
      class="hidden md:block pointer-events-none absolute -top-24 -left-32 w-96 h-96 opacity-30 z-[1]"
      viewBox="0 0 400 400"
      fill="none"
      aria-hidden="true"
    >
      <circle cx="200" cy="200" r="180" stroke="#FBF8F3" stroke-width="1" stroke-dasharray="4 6" />
      <circle cx="200" cy="200" r="130" stroke="#FBF8F3" stroke-width="0.75" />
    </svg>

    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-gutter-2xl items-center">
        <!-- Left Editorial Column -->
        <div class="lg:col-span-7 flex flex-col items-start gap-5 md:gap-6 lg:gap-gutter-xl">
          <div class="hero-enter flex items-center gap-gutter-sm md:gap-gutter-md" style="--enter-delay: 40ms">
            <span class="font-label text-label-md uppercase text-secondary tabular-nums">
              {{ profile.sectionLabel }}
            </span>
            <span class="w-6 md:w-8 h-px bg-surface/40" aria-hidden="true" />
            <span class="hidden sm:inline font-label text-label-md uppercase text-secondary">
              {{ profile.roleTagline }}
            </span>
            <span class="sm:hidden font-label text-label-md uppercase text-secondary">
              {{ profile.roleTaglineMobile }}
            </span>
          </div>

          <h1
            class="hero-enter font-display text-display-lg-mobile sm:text-[34px] sm:leading-[42px] md:text-[44px] md:leading-[52px] lg:text-display-lg text-surface text-balance"
            style="--enter-delay: 120ms"
          >
            {{ profile.headlinePrefix }}
            <span class="italic font-medium text-primary-container">{{ profile.headlineEmphasis }}</span>
            {{ profile.headlineSuffix }}
          </h1>

          <!-- Mobile & Tablet Portrait inline Arch Portrait (balanced for phone & iPad portrait) -->
          <div class="hero-enter-portrait lg:hidden relative mx-auto w-full max-w-[210px] sm:max-w-[240px] md:max-w-[270px] py-2" style="--enter-delay: 180ms">
            <svg
              class="pointer-events-none absolute -inset-5 w-[calc(100%+2.5rem)] h-[calc(100%+2.5rem)]"
              viewBox="0 0 360 440"
              fill="none"
              aria-hidden="true"
            >
              <circle cx="185" cy="215" r="165" stroke="rgba(251,248,243,0.35)" stroke-width="1" stroke-dasharray="4 6" />
              <circle cx="48" cy="128" r="4" fill="#E9C679" />
              <circle cx="318" cy="300" r="3.5" fill="#E8B4B8" />
            </svg>

            <div class="relative aspect-[3/4] w-full rounded-t-full rounded-b-lg overflow-hidden bg-surface-container-low/20 ring-1 ring-surface/20">
              <img
                :src="profile.portraitUrl"
                :alt="profile.portraitAlt"
                fetchpriority="high"
                class="w-full h-full object-cover object-top"
              />
            </div>
          </div>

          <p class="hero-enter font-body text-[14px] leading-[22px] md:text-[15.5px] md:leading-[25px] lg:text-body-lg text-surface/85 max-w-prose text-pretty" style="--enter-delay: 200ms">
            {{ profile.bio }}
          </p>

          <div class="hero-enter w-full sm:w-auto pt-1 md:pt-gutter-sm flex flex-wrap items-center gap-4 md:gap-gutter-lg" style="--enter-delay: 280ms">
            <a
              href="#works"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-full bg-secondary-container text-on-secondary-container px-6 py-3 md:px-gutter-xl md:py-gutter-md font-label text-[13px] md:text-label-lg transition-colors duration-state-change ease-state-change hover:bg-secondary hover:text-on-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary"
            >
              <span>Explore Selected Works</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
            </a>

            <a
              href="#education"
              class="hidden sm:inline-flex font-label text-label-lg text-surface/85 hover:text-secondary transition-colors duration-state-change ease-state-change items-center gap-gutter-xs"
            >
              <span>Academic Background</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">east</span>
            </a>
          </div>
        </div>

        <!-- Desktop Right Portrait Arch Column -->
        <div class="hero-enter-portrait hidden lg:flex lg:col-span-5 justify-end" style="--enter-delay: 180ms">
          <div class="relative w-full max-w-sm">
            <svg
              class="pointer-events-none absolute -inset-8 w-[calc(100%+4rem)] h-[calc(100%+4rem)]"
              viewBox="0 0 420 500"
              fill="none"
              aria-hidden="true"
            >
              <circle cx="230" cy="240" r="195" stroke="rgba(251,248,243,0.35)" stroke-width="1" stroke-dasharray="5 7" />
              <circle cx="62" cy="140" r="5" fill="#E9C679" />
              <circle cx="388" cy="340" r="4" fill="#E8B4B8" />
            </svg>

            <div class="relative aspect-[3/4] w-full rounded-t-full rounded-b-xl overflow-hidden bg-surface-container-low/20 ring-1 ring-surface/20">
              <img
                :src="profile.portraitUrl"
                :alt="profile.portraitAlt"
                fetchpriority="high"
                class="w-full h-full object-cover object-top"
              />
            </div>

            <div class="mt-gutter-md flex items-center justify-between px-gutter-xs">
              <span class="font-label text-label-md text-surface/80">
                {{ profile.location }}
              </span>
              <span class="font-label text-label-md text-secondary tabular-nums">
                {{ profile.cohort }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
