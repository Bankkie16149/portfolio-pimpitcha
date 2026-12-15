<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

defineProps({
  initials: {
    type: String,
    default: 'PO',
  },
  eyebrow: {
    type: String,
    default: 'Phimphitcha O. Port',
  },
});

const elapsedSeconds = ref(0);
let timerId = null;

const statusMessage = computed(() => {
  if (elapsedSeconds.value >= 12) {
    return 'Almost ready — connecting to database…';
  }
  if (elapsedSeconds.value >= 4) {
    return 'Waking up server & loading works…';
  }
  return 'Loading Editorial Portfolio…';
});

onMounted(() => {
  timerId = setInterval(() => {
    elapsedSeconds.value += 1;
  }, 1000);
});

onUnmounted(() => {
  clearInterval(timerId);
});
</script>

<template>
  <div
    class="min-h-screen w-full flex flex-col items-center justify-center bg-surface text-on-surface px-gutter-lg"
    role="status"
    aria-live="polite"
  >
    <div class="flex flex-col items-center gap-gutter-lg">
      <!-- Minimal Single-Ring Editorial Spinner -->
      <div class="relative w-20 h-20 flex items-center justify-center">
        <svg
          class="absolute inset-0 w-full h-full animate-loader-spin"
          viewBox="0 0 80 80"
          fill="none"
          aria-hidden="true"
        >
          <!-- Static hairline track -->
          <circle cx="40" cy="40" r="36" stroke="#E5D6CE" stroke-width="1.5" />
          <!-- Smooth sweeping rose-crimson arc -->
          <path
            d="M40 4 A36 36 0 0 1 76 40"
            stroke="#C96F73"
            stroke-width="2"
            stroke-linecap="round"
          />
        </svg>

        <!-- Steady Center Monogram -->
        <span class="font-headline text-title-md text-on-surface tracking-wider">
          {{ initials }}
        </span>
      </div>

      <!-- Quiet Editorial Typography & Hairline Progress -->
      <div class="flex flex-col items-center gap-gutter-sm text-center">
        <span class="font-label text-label-sm uppercase text-accent-gold tracking-[0.18em]">
          {{ eyebrow }}
        </span>

        <div class="w-36 h-[1.5px] rounded-full bg-outline-variant overflow-hidden" aria-hidden="true">
          <div class="h-full w-1/2 rounded-full bg-primary/80 animate-loader-bar" />
        </div>

        <p class="pt-gutter-xs font-body text-body-md text-on-surface-variant">
          {{ statusMessage }}
        </p>
      </div>
    </div>
  </div>
</template>
