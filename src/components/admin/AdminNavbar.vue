<script setup>
import { ref, computed } from 'vue';
import { RouterLink } from 'vue-router';

const props = defineProps({
  activeTab: {
    type: String,
    required: true,
  },
  counts: {
    type: Object,
    default: () => ({}),
  },
  unreadCount: {
    type: Number,
    default: 0,
  },
  loading: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['select-tab', 'refresh', 'logout']);
const mobileMenuOpen = ref(false);

const contentTabs = [
  { id: 'projects', label: 'Projects', icon: 'work' },
  { id: 'activities', label: 'Activities', icon: 'groups' },
  { id: 'education', label: 'Education', icon: 'school' },
  { id: 'skills', label: 'Skills', icon: 'auto_awesome' },
  { id: 'awards', label: 'Awards', icon: 'emoji_events' },
];

const siteTabs = [
  { id: 'profile', label: 'Profile & Hero', icon: 'person' },
  { id: 'messages', label: 'Messages', icon: 'mail' },
];

const allTabs = [...contentTabs, ...siteTabs];

const activeTabLabel = computed(
  () => allTabs.find((t) => t.id === props.activeTab)?.label || 'Overview'
);

function selectTab(id) {
  emit('select-tab', id);
  mobileMenuOpen.value = false;
}

function handleLogout() {
  mobileMenuOpen.value = false;
  emit('logout');
}
</script>

<template>
  <!-- Top Sticky Admin Bar -->
  <header class="sticky top-0 z-30 bg-surface/90 backdrop-blur-xl border-b border-outline-variant/80">
    <div class="max-w-7xl mx-auto px-gutter-lg py-3.5 flex items-center justify-between gap-gutter-md">
      <!-- Left: Minimal Admin Studio Brand -->
      <div class="flex items-center gap-gutter-sm">
        <span
          class="w-9 h-9 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary-deep"
          aria-hidden="true"
        >
          <span class="material-symbols-outlined text-title-md">space_dashboard</span>
        </span>
        <div class="flex flex-col">
          <span class="font-headline text-title-md leading-tight text-on-surface">Admin Studio</span>
          <span class="lg:hidden font-label text-label-sm uppercase text-accent-gold">
            {{ activeTabLabel }}
          </span>
        </div>
      </div>

      <!-- Center: Current Section Breadcrumb (Desktop) -->
      <div class="hidden lg:flex items-center gap-gutter-sm font-label text-label-md text-on-surface-variant">
        <span class="uppercase text-accent-gold">Studio</span>
        <span class="text-outline-variant" aria-hidden="true">/</span>
        <span class="text-on-surface">{{ activeTabLabel }}</span>
      </div>

      <!-- Right: Actions -->
      <div class="flex items-center gap-gutter-sm">
        <button
          type="button"
          aria-label="Refresh data"
          title="Refresh data"
          :disabled="loading"
          class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-primary-deep transition-colors disabled:opacity-50"
          @click="emit('refresh')"
        >
          <span
            class="material-symbols-outlined text-title-md"
            :class="{ 'animate-spin': loading }"
            aria-hidden="true"
          >
            refresh
          </span>
        </button>

        <RouterLink
          to="/"
          class="inline-flex items-center gap-gutter-xs rounded-full bg-surface-container-low px-gutter-md py-1.5 font-label text-label-md text-on-surface hover:bg-secondary-container transition-colors"
        >
          <span class="hidden sm:inline">View Site</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_outward</span>
        </RouterLink>

        <button
          type="button"
          class="hidden lg:inline-flex items-center gap-gutter-xs rounded-full border border-outline-variant px-gutter-md py-1.5 font-label text-label-md text-on-surface-variant hover:border-primary-deep hover:text-primary-deep transition-colors"
          @click="handleLogout"
        >
          <span>Sign Out</span>
        </button>

        <!-- Mobile Hamburger Button -->
        <button
          type="button"
          aria-label="Toggle admin navigation"
          :aria-expanded="String(mobileMenuOpen)"
          class="lg:hidden w-10 h-10 rounded-full inline-flex items-center justify-center text-on-surface hover:bg-surface-container-low transition-colors"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">
            {{ mobileMenuOpen ? 'close' : 'menu' }}
          </span>
        </button>
      </div>
    </div>

    <!-- Mobile Slide-Down Drawer -->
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
        aria-label="Mobile admin navigation"
        class="lg:hidden border-t border-outline-variant/60 bg-surface/95 backdrop-blur-xl px-gutter-lg py-gutter-md flex flex-col gap-gutter-md"
      >
        <div class="flex flex-col gap-gutter-xs">
          <span class="px-gutter-sm font-label text-label-sm uppercase text-accent-gold">Content</span>
          <button
            v-for="tab in contentTabs"
            :key="tab.id"
            type="button"
            class="flex items-center justify-between rounded-md px-gutter-md py-2.5 font-label text-label-md transition-colors text-left"
            :class="
              activeTab === tab.id
                ? 'bg-primary-container/45 text-primary-deep'
                : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
            "
            @click="selectTab(tab.id)"
          >
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">{{ tab.icon }}</span>
              <span>{{ tab.label }}</span>
            </span>
            <span v-if="counts[tab.id] !== undefined" class="text-label-sm tabular-nums opacity-75">
              {{ counts[tab.id] }}
            </span>
          </button>
        </div>

        <div class="border-t border-outline-variant/60 pt-gutter-md flex flex-col gap-gutter-xs">
          <span class="px-gutter-sm font-label text-label-sm uppercase text-accent-gold">Site &amp; Inbox</span>
          <button
            v-for="tab in siteTabs"
            :key="tab.id"
            type="button"
            class="flex items-center justify-between rounded-md px-gutter-md py-2.5 font-label text-label-md transition-colors text-left"
            :class="
              activeTab === tab.id
                ? 'bg-primary-container/45 text-primary-deep'
                : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
            "
            @click="selectTab(tab.id)"
          >
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">{{ tab.icon }}</span>
              <span>{{ tab.label }}</span>
            </span>
            <span
              v-if="tab.id === 'messages' && unreadCount > 0"
              class="rounded-full bg-primary text-on-primary-deep px-2 py-0.5 text-xs tabular-nums"
            >
              {{ unreadCount }}
            </span>
          </button>
        </div>

        <div class="border-t border-outline-variant/60 pt-gutter-md">
          <button
            type="button"
            class="w-full rounded-full border border-outline-variant py-2.5 font-label text-label-md text-primary-deep hover:bg-primary-container/30 transition-colors"
            @click="handleLogout"
          >
            Sign Out
          </button>
        </div>
      </nav>
    </Transition>
  </header>

  <!-- Layout Container: Desktop Sticky Sidebar + Main Content Slot -->
  <div class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <aside class="hidden lg:block lg:col-span-3 sticky top-24">
      <nav aria-label="Admin sections" class="flex flex-col gap-gutter-lg">
        <!-- Group 1: Content -->
        <div class="flex flex-col gap-gutter-xs">
          <span class="px-gutter-md pb-gutter-xs font-label text-label-sm uppercase text-accent-gold tracking-[0.14em]">
            Content
          </span>
          <button
            v-for="tab in contentTabs"
            :key="tab.id"
            type="button"
            class="relative flex items-center justify-between gap-gutter-sm rounded-md px-gutter-md py-2.5 font-label text-label-md transition-colors text-left"
            :class="
              activeTab === tab.id
                ? 'bg-primary-container/45 text-primary-deep'
                : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
            "
            @click="selectTab(tab.id)"
          >
            <span
              v-if="activeTab === tab.id"
              class="absolute left-0 top-2 bottom-2 w-0.5 rounded-full bg-primary-deep"
              aria-hidden="true"
            />
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">{{ tab.icon }}</span>
              <span>{{ tab.label }}</span>
            </span>
            <span
              v-if="counts[tab.id] !== undefined"
              class="text-label-sm tabular-nums opacity-75"
            >
              {{ counts[tab.id] }}
            </span>
          </button>
        </div>

        <!-- Group 2: Site & Inbox -->
        <div class="border-t border-outline-variant/70 pt-gutter-lg flex flex-col gap-gutter-xs">
          <span class="px-gutter-md pb-gutter-xs font-label text-label-sm uppercase text-accent-gold tracking-[0.14em]">
            Site &amp; Inbox
          </span>
          <button
            v-for="tab in siteTabs"
            :key="tab.id"
            type="button"
            class="relative flex items-center justify-between gap-gutter-sm rounded-md px-gutter-md py-2.5 font-label text-label-md transition-colors text-left"
            :class="
              activeTab === tab.id
                ? 'bg-primary-container/45 text-primary-deep'
                : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
            "
            @click="selectTab(tab.id)"
          >
            <span
              v-if="activeTab === tab.id"
              class="absolute left-0 top-2 bottom-2 w-0.5 rounded-full bg-primary-deep"
              aria-hidden="true"
            />
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-body-lg" aria-hidden="true">{{ tab.icon }}</span>
              <span>{{ tab.label }}</span>
            </span>
            <span
              v-if="tab.id === 'messages' && unreadCount > 0"
              class="rounded-full bg-primary text-on-primary-deep px-2 py-0.5 text-xs tabular-nums"
            >
              {{ unreadCount }}
            </span>
          </button>
        </div>
      </nav>
    </aside>

    <!-- Main Workspace Slot -->
    <main class="lg:col-span-9 flex flex-col gap-gutter-lg min-w-0">
      <slot />
    </main>
  </div>
</template>
