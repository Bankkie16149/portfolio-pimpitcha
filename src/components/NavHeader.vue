<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  profile: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['open-contact']);
const headerRef = ref(null);
const mobileMenuOpen = ref(false);
const isScrolled = ref(false);
const isOverHero = ref(true);

const navItems = [
  { href: '#about', index: '01', label: 'About' },
  { href: '#education', index: '02', label: 'Education' },
  { href: '#skills', index: '03', label: 'Skills' },
  { href: '#works', index: '04', label: 'Selected Works' },
  { href: '#activities', index: '05', label: 'Activities' },
  { href: '#awards', index: '06', label: 'Awards' },
];

// Adapt automatically whether Hero has a dark background image or a light canvas
const useLightText = computed(() => Boolean(props.profile?.heroBgUrl) && isOverHero.value);

const headerSurfaceClass = computed(() => {
  // When mobile menu is open, unify header & drawer into one cohesive glass surface
  if (mobileMenuOpen.value) {
    return useLightText.value
      ? 'bg-neutral-950/80 backdrop-blur-xl'
      : 'bg-surface/95 backdrop-blur-xl';
  }
  if (!isScrolled.value) {
    return 'bg-transparent';
  }
  if (useLightText.value) {
    return 'bg-neutral-950/30 backdrop-blur-md';
  }
  return 'bg-surface/75 backdrop-blur-md';
});

function updateNavState() {
  isScrolled.value = window.scrollY > 16;

  const heroEl = document.getElementById('about');
  if (!heroEl) {
    isOverHero.value = false;
    return;
  }

  const headerHeight = headerRef.value?.offsetHeight || 72;
  const heroRect = heroEl.getBoundingClientRect();
  isOverHero.value = heroRect.bottom > headerHeight * 0.75;
}

function closeMobileMenu() {
  mobileMenuOpen.value = false;
}

function handleContactClick() {
  closeMobileMenu();
  emit('open-contact');
}

onMounted(() => {
  updateNavState();
  window.addEventListener('scroll', updateNavState, { passive: true });
  window.addEventListener('resize', updateNavState, { passive: true });
});

onUnmounted(() => {
  window.removeEventListener('scroll', updateNavState);
  window.removeEventListener('resize', updateNavState);
});
</script>

<template>
  <header
    ref="headerRef"
    class="w-full fixed top-0 inset-x-0 z-40 border-0 transition-all duration-surface-enter ease-surface-enter"
    :class="headerSurfaceClass"
  >
    <div
      class="max-w-7xl mx-auto px-gutter-lg md:px-page-margin flex items-center justify-between gap-gutter-md md:gap-gutter-lg transition-all duration-surface-enter ease-surface-enter"
      :class="isScrolled ? 'py-3.5 md:py-4' : 'py-gutter-lg md:py-gutter-xl'"
    >
      <!-- Brand / Identity -->
      <a
        href="#about"
        class="flex items-center gap-gutter-sm md:gap-gutter-md group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm"
        @click="closeMobileMenu"
      >
        <span
          class="w-9 h-9 md:w-10 md:h-10 rounded-full border flex items-center justify-center font-headline text-label-md md:text-label-lg transition-colors duration-state-change ease-state-change"
          :class="
            useLightText
              ? 'border-surface/40 bg-black/10 text-surface group-hover:border-secondary'
              : 'border-outline-variant text-on-surface group-hover:border-primary'
          "
        >
          {{ profile.initials }}
        </span>
        <div class="flex flex-col">
          <span
            class="font-title text-label-lg md:text-title-md leading-tight transition-colors duration-state-change"
            :class="useLightText ? 'text-surface' : 'text-on-surface'"
          >
            {{ profile.name }}
          </span>
          <span
            class="font-label text-label-md transition-colors duration-state-change"
            :class="useLightText ? 'text-surface/75' : 'text-on-surface-variant'"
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
            useLightText
              ? 'text-surface/85 hover:text-secondary'
              : 'text-on-surface-variant hover:text-primary-deep'
          "
        >
          {{ item.label === 'Selected Works' ? 'Works' : item.label }}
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
        class="md:hidden w-11 h-11 rounded-full flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-state-change ease-state-change"
        :class="
          useLightText
            ? 'text-surface hover:bg-white/10'
            : 'text-on-surface hover:bg-surface-container-low'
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

    <!-- Mobile Navigation Drawer (seamless single-surface expansion) -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-1"
    >
      <nav
        v-show="mobileMenuOpen"
        id="mobile-nav"
        aria-label="Mobile navigation"
        class="md:hidden px-gutter-lg pb-gutter-xl pt-gutter-xs flex flex-col"
      >
        <div
          class="divide-y"
          :class="useLightText ? 'divide-white/10 border-t border-white/10' : 'divide-outline-variant/60 border-t border-outline-variant/60'"
        >
          <a
            v-for="item in navItems"
            :key="item.href"
            :href="item.href"
            class="py-3.5 flex items-center justify-between font-label text-label-lg transition-colors duration-state-change"
            :class="
              useLightText
                ? 'text-surface/90 hover:text-secondary'
                : 'text-on-surface hover:text-primary-deep'
            "
            @click="closeMobileMenu"
          >
            <span class="flex items-center gap-gutter-md">
              <span
                class="text-label-md tabular-nums"
                :class="useLightText ? 'text-secondary' : 'text-accent-gold'"
              >
                {{ item.index }}
              </span>
              <span>{{ item.label }}</span>
            </span>
            <span
              class="material-symbols-outlined text-body-md opacity-50"
              aria-hidden="true"
            >
              east
            </span>
          </a>
        </div>

        <div class="pt-gutter-md">
          <button
            type="button"
            class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-full px-gutter-lg py-3 font-label text-label-lg transition-colors duration-state-change ease-state-change"
            :class="
              useLightText
                ? 'bg-secondary-container text-on-secondary-container hover:bg-secondary'
                : 'bg-on-surface text-surface hover:bg-primary-deep'
            "
            @click="handleContactClick"
          >
            <span>Contact</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
          </button>
        </div>
      </nav>
    </Transition>
  </header>
</template>
