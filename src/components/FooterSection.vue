<script setup>
defineProps({
  contact: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['open-contact']);
</script>

<template>
  <footer
    id="contact"
    class="relative bg-surface border-t border-outline-variant pt-11 pb-8 sm:pt-14 md:pt-20 md:pb-10 lg:pt-section lg:pb-gutter-2xl overflow-hidden"
  >
    <!-- Subtle orbital circle geometry -->
    <svg
      class="pointer-events-none absolute -bottom-24 -right-20 md:-bottom-32 md:-right-24 w-72 h-72 md:w-96 md:h-96 opacity-60 md:opacity-70"
      viewBox="0 0 400 400"
      fill="none"
      aria-hidden="true"
    >
      <circle cx="200" cy="200" r="180" stroke="#E5D6CE" stroke-width="1" stroke-dasharray="4 6" />
      <circle cx="90" cy="95" r="4" fill="#E9C679" />
    </svg>

    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin relative z-10">
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-6 md:gap-gutter-2xl pb-7 md:pb-gutter-2xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm md:gap-gutter-md max-w-2xl">
          <span class="hidden sm:inline font-label text-label-md uppercase text-accent-gold">
            {{ contact.eyebrow }}
          </span>
          <span class="sm:hidden font-label text-label-md uppercase text-accent-gold">
            {{ contact.eyebrowMobile }}
          </span>
          <h2 class="font-display text-display-lg-mobile sm:text-[34px] sm:leading-[42px] md:text-[42px] md:leading-[50px] lg:text-display-lg text-on-surface text-balance">
            {{ contact.headlinePrefix }}
            <span class="italic font-medium text-primary-deep">{{ contact.headlineEmphasis }}</span>
          </h2>
        </div>

        <div class="flex flex-col items-start md:items-end gap-gutter-md">
          <a
            :href="`mailto:${contact.email}`"
            class="w-full md:w-auto py-gutter-sm md:py-0 inline-flex items-center justify-between gap-gutter-sm font-headline text-title-md md:text-title-lg text-on-surface hover:text-primary-deep transition-colors duration-state-change ease-state-change"
          >
            <span>{{ contact.email }}</span>
            <span class="md:hidden material-symbols-outlined text-title-md text-primary-deep" aria-hidden="true">
              arrow_outward
            </span>
          </a>

          <button
            type="button"
            class="inline-flex items-center gap-gutter-sm rounded-full bg-primary-container text-on-primary-container px-gutter-lg py-gutter-sm font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary hover:text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            @click="emit('open-contact')"
          >
            <span>Send a Message</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
          </button>

          <div class="flex items-center gap-gutter-xl">
            <a
              v-for="social in contact.socials"
              :key="social.label"
              :href="social.href"
              target="_blank"
              rel="noopener noreferrer"
              class="py-gutter-sm md:py-0 font-label text-label-lg text-on-surface-variant hover:text-primary-deep transition-colors duration-state-change ease-state-change"
            >
              {{ social.label }}
            </a>
          </div>
        </div>
      </div>

      <div
        class="pt-gutter-lg md:pt-gutter-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-xs md:gap-gutter-md"
      >
        <span class="font-label text-label-md text-on-surface-variant">
          {{ contact.footerNote }}
        </span>
        <span class="font-label text-label-md text-on-surface-variant tabular-nums">
          {{ contact.copyright }}
        </span>
      </div>
    </div>
  </footer>
</template>
