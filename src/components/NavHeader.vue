<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

defineProps({
  profile: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['open-contact']);
const mobileMenuOpen = ref(false);
const isScrolled = ref(false);

const navItems = [
  { href: '#about', label: 'About', mobileLabel: '01 / About' },
  { href: '#education', label: 'Education', mobileLabel: '02 / Education' },
  { href: '#skills', label: 'Skills', mobileLabel: '03 / Skills' },
  { href: '#works', label: 'Works', mobileLabel: '04 / Selected Works' },
  { href: '#awards', label: 'Awards', mobileLabel: '05 / Awards' },
];

function handleScroll() {
  isScrolled.value = window.scrollY > 40;
}

function closeMobileMenu() {
  mobileMenuOpen.value = false;
}

function handleContactClick() {
  closeMobileMenu();
  emit('open-contact');
}

onMounted(() => {
  handleScroll();
  window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
  <header
    class="w-full fixed top-0 inset-x-0 z-40 transition-all duration-surface-enter ease-surface-enter"
    :class="
      isScrolled
        ? 'bg-surface/75 backdrop-blur-md border-b border-outline-variant/60'
        : 'bg-gradient-to-b from-black/35 to-transparent border-b border-transparent'
    "
  >
    <div
      class="max-w-7xl mx-auto px-gutter-lg md:px-page-margin flex items-center justify-between gap-gutter-md md:gap-gutter-lg transition-all duration-surface-enter ease-surface-enter"
      :class="isScrolled ? 'py-3.5 md:py-4' : 'py-gutter-lg md:py-gutter-xl'"
    >
      <!-- Brand / Identity -->
      <a
        href="#about"
        class="flex items-center gap-gutter-sm md:gap-gutter-md group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm"
      >
        <span
          class="w-9 h-9 md:w-10 md:h-10 rounded-full border flex items-center justify-center font-headline text-label-md md:text-label-lg transition-colors duration-state-change ease-state-change"
          :class="
            isScrolled
              ? 'border-outline-variant text-on-surface group-hover:border-primary'
              : 'border-surface/40 bg-black/15 backdrop-blur-sm text-surface group-hover:border-secondary'
          "
        >
          {{ profile.initials }}
        </span>
        <div class="flex flex-col">
          <span
            class="font-title text-label-lg md:text-title-md leading-tight transition-colors duration-state-change"
            :class="isScrolled ? 'text-on-surface' : 'text-surface'"
          >
            {{ profile.name }}
          </span>
          <span
            class="font-label text-label-md transition-colors duration-state-change"
            :class="isScrolled ? 'text-on-surface-variant' : 'text-surface/75'"
          >
            {{ profile.affiliation }}
          </span>
        </div>
      </a>

      <!-- Desktop Minimal Navigation -->
      <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-xl">
        <a
          v-for="item in navItems"
          :key="item.href"
          :href="item.href"
          class="font-label text-label-lg transition-colors duration-state-change ease-state-change"
          :class="
            isScrolled
              ? 'text-on-surface-variant hover:text-primary-deep'
              : 'text-surface/85 hover:text-secondary'
          "
        >
          {{ item.label }}
        </a>
        <button
          type="button"
          class="inline-flex items-center justify-center rounded-full bg-primary-container text-on-primary-container px-gutter-lg py-gutter-sm font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary hover:text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          @click="emit('open-contact')"
        >
          Contact
        </button>
      </nav>

      <!-- Mobile Minimal 2-Line Menu Button -->
      <button
        type="button"
        aria-label="Toggle navigation menu"
        :aria-expanded="String(mobileMenuOpen)"
        aria-controls="mobile-nav"
        class="md:hidden w-11 h-11 rounded-full flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change ease-state-change"
        :class="
          isScrolled
            ? 'text-on-surface hover:bg-surface-container-low'
            : 'text-surface hover:bg-surface/10'
        "
        @click="mobileMenuOpen = !mobileMenuOpen"
      >
        <svg
          v-if="!mobileMenuOpen"
          width="22"
          height="12"
          viewBox="0 0 22 12"
          fill="none"
          aria-hidden="true"
        >
          <line x1="0" y1="2" x2="22" y2="2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
          <line x1="6" y1="10" x2="22" y2="10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
        <span v-else class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <!-- Mobile Navigation Drawer -->
    <nav
      v-show="mobileMenuOpen"
      id="mobile-nav"
      aria-label="Mobile navigation"
      class="md:hidden px-gutter-lg pb-gutter-xl pt-gutter-sm backdrop-blur-md border-b flex flex-col gap-gutter-sm transition-colors duration-state-change"
      :class="
        isScrolled
          ? 'bg-surface/95 border-outline-variant text-on-surface'
          : 'bg-on-surface/90 border-surface/15 text-surface'
      "
    >
      <a
        v-for="item in navItems"
        :key="item.href"
        :href="item.href"
        class="py-gutter-sm font-label text-label-lg transition-colors duration-state-change"
        :class="
          isScrolled
            ? 'text-on-surface hover:text-primary-deep'
            : 'text-surface/90 hover:text-secondary'
        "
        @click="closeMobileMenu"
      >
        {{ item.mobileLabel }}
      </a>
      <div class="pt-gutter-sm">
        <button
          type="button"
          class="w-full inline-flex items-center justify-center rounded-full bg-primary-container text-on-primary-container px-gutter-lg py-gutter-sm font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary hover:text-on-primary"
          @click="handleContactClick"
        >
          Contact
        </button>
      </div>
    </nav>
  </header>
</template>
