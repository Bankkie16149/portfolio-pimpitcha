<script setup>
import { ref, reactive, computed } from 'vue';

const props = defineProps({
  works: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['select-project']);

const INITIAL_VISIBLE_COUNT = 6;
const selectedCategory = ref('All');
const showAll = ref(false);
const portraitMap = reactive({});

function handleImageLoad(key, event) {
  const img = event?.target;
  if (!img || !img.naturalWidth || !img.naturalHeight) return;
  portraitMap[key] = img.naturalHeight > img.naturalWidth;
}

function getPhotoCount(project) {
  if (Array.isArray(project.images) && project.images.length > 0) {
    return project.images.length;
  }
  return project.imageUrl ? 1 : 0;
}

const normalizedProjects = computed(() =>
  (props.works.projects || []).map((project, idx) => ({
    ...project,
    displayIndex: project.index || String(idx + 1).padStart(2, '0'),
    normalizedCategory: (project.category || 'Uncategorized').trim(),
    renderKey: `${project.id || 'project'}-${idx}`,
  }))
);

const categories = computed(() => {
  const unique = new Set(
    normalizedProjects.value.map((project) => project.normalizedCategory).filter(Boolean)
  );
  return ['All', ...unique];
});

const filteredProjects = computed(() => {
  if (selectedCategory.value === 'All') {
    return normalizedProjects.value;
  }
  return normalizedProjects.value.filter(
    (project) => project.normalizedCategory === selectedCategory.value
  );
});

const visibleProjects = computed(() => {
  if (showAll.value || filteredProjects.value.length <= INITIAL_VISIBLE_COUNT) {
    return filteredProjects.value;
  }
  return filteredProjects.value.slice(0, INITIAL_VISIBLE_COUNT);
});

const hasMoreProjects = computed(
  () => filteredProjects.value.length > INITIAL_VISIBLE_COUNT
);

// Smart responsive grid: 2 columns from small tablet (sm), 3 columns on large screens when 5+ items
const gridColumnsClass = computed(() =>
  visibleProjects.value.length >= 5
    ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'
    : 'grid-cols-1 sm:grid-cols-2'
);

function selectCategory(category) {
  selectedCategory.value = category;
  showAll.value = false;
}
</script>

<template>
  <section id="works" class="bg-surface-container-low py-11 sm:py-14 md:py-20 lg:py-section-lg">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 lg:px-page-margin">
      <!-- Editorial Section Header -->
      <div
        v-reveal
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ works.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-[32px] md:leading-[40px] lg:text-headline-lg text-on-surface">
            {{ works.title }}
          </h2>
        </div>
        <p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ works.subtitle }}
        </p>
      </div>

      <!-- Dynamic Category Filter Bar (auto-generated from portfolio.json) -->
      <div
        v-if="categories.length > 2"
        class="pt-gutter-lg md:pt-gutter-xl flex flex-wrap items-center justify-between gap-gutter-md"
      >
        <div
          role="tablist"
          aria-label="Filter projects by category"
          class="flex flex-wrap items-center gap-gutter-sm"
        >
          <button
            v-for="category in categories"
            :key="category"
            type="button"
            role="tab"
            :aria-selected="String(selectedCategory === category)"
            class="rounded-full px-gutter-md py-gutter-xs font-label text-label-md transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            :class="
              selectedCategory === category
                ? 'bg-on-surface text-surface'
                : 'bg-surface text-on-surface-variant hover:text-primary-deep hover:bg-secondary-container/60'
            "
            @click="selectCategory(category)"
          >
            {{ category }}
          </button>
        </div>

        <span class="font-label text-label-md text-on-surface-variant tabular-nums">
          {{ String(filteredProjects.length).padStart(2, '0') }}
          {{ filteredProjects.length === 1 ? 'Project' : 'Projects' }}
        </span>
      </div>

      <!-- Flexible, Future-Proof Responsive Project Grid -->
      <div v-reveal="{ delay: 80 }">
        <Transition name="page-fade" mode="out-in">
          <div
            :key="`${selectedCategory}-${showAll}`"
            class="pt-7 md:pt-gutter-2xl grid gap-x-6 md:gap-x-gutter-xl gap-y-9 md:gap-y-14 items-start"
            :class="gridColumnsClass"
          >
            <article
              v-for="project in visibleProjects"
              :key="project.renderKey"
              class="group flex flex-col h-full"
            >
          <button
            type="button"
            class="text-left flex flex-col gap-gutter-md h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl"
            @click="emit('select-project', project)"
          >
            <!-- Consistent 4:3 Editorial Media Frame (auto-adapts to portrait photos without cropping) -->
            <div class="relative aspect-[4/3] w-full rounded-lg md:rounded-xl overflow-hidden bg-surface flex items-center justify-center">
              <img
                :src="project.imageUrl"
                :alt="project.imageAlt || project.title"
                loading="lazy"
                class="w-full h-full transition-transform duration-surface-enter ease-surface-enter"
                :class="
                  portraitMap[project.renderKey]
                    ? 'object-contain p-2.5 sm:p-3 group-hover:scale-[1.03]'
                    : 'object-cover group-hover:scale-105'
                "
                @load="handleImageLoad(project.renderKey, $event)"
              />
              <span
                v-if="getPhotoCount(project) > 1"
                class="absolute top-2.5 right-2.5 inline-flex items-center gap-1 rounded-full bg-black/50 backdrop-blur-sm text-surface px-2.5 py-0.5 font-label text-[11px] tabular-nums"
              >
                <span class="material-symbols-outlined text-[13px]" aria-hidden="true">photo_library</span>
                <span>{{ getPhotoCount(project) }}</span>
              </span>
            </div>

            <!-- Structured Metadata & Title (handles long titles cleanly) -->
            <div class="flex flex-col flex-1 gap-gutter-sm pt-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm border-b border-outline-variant/60 pb-gutter-xs">
                <span class="font-label text-label-md text-accent-gold tabular-nums shrink-0">
                  {{ project.displayIndex }}
                </span>
                <span class="font-label text-label-sm uppercase text-on-surface-variant text-right truncate tabular-nums">
                  {{ project.normalizedCategory }}<template v-if="project.year"> · {{ project.year }}</template>
                </span>
              </div>

              <h3
                class="font-headline text-[16px] leading-[23px] md:text-title-lg text-on-surface group-hover:text-primary-deep transition-colors duration-state-change ease-state-change text-balance"
              >
                {{ project.title }}
              </h3>

              <p
                v-if="project.summary"
                class="font-body text-[13.5px] leading-[21px] md:text-body-md text-on-surface-variant line-clamp-3 text-pretty"
              >
                {{ project.summary }}
              </p>

              <!-- Subtle editorial action cue -->
              <div class="mt-auto pt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-md text-primary-deep/80 group-hover:text-primary-deep transition-colors duration-state-change">
                
                
              </div>
            </div>
            </button>
          </article>
          </div>
        </Transition>
      </div>

      <!-- Expand / Collapse Toggle when portfolio grows beyond 6 projects -->
      <div v-if="hasMoreProjects" class="pt-gutter-2xl flex justify-center">
        <button
          type="button"
          class="inline-flex items-center gap-gutter-sm rounded-full bg-surface text-on-surface border border-outline-variant px-gutter-xl py-gutter-sm font-label text-label-lg transition-colors duration-state-change ease-state-change hover:border-primary hover:text-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
          @click="showAll = !showAll"
        >
          <span>
            {{ showAll ? 'Show Fewer Projects' : `View All ${filteredProjects.length} Projects` }}
          </span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">
            {{ showAll ? 'expand_less' : 'expand_more' }}
          </span>
        </button>
      </div>
    </div>
  </section>
</template>
