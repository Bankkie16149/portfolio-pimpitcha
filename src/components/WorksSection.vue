<script setup>
import { computed } from 'vue';

const props = defineProps({
  works: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(['select-project']);

const leftColumnProjects = computed(() =>
  props.works.projects.filter((project) => project.column === 'left')
);
const rightColumnProjects = computed(() =>
  props.works.projects.filter((project) => project.column === 'right')
);
</script>

<template>
  <section id="works" class="bg-surface-container-low py-gutter-2xl md:py-section-lg">
    <div class="max-w-7xl mx-auto px-gutter-lg md:px-page-margin">
      <div
        class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg pb-gutter-lg md:pb-gutter-xl border-b border-outline-variant"
      >
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md uppercase text-accent-gold tabular-nums">
            {{ works.sectionLabel }}
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
            {{ works.title }}
          </h2>
        </div>
        <p class="hidden md:block font-body text-body-md text-on-surface-variant max-w-md text-pretty">
          {{ works.subtitle }}
        </p>
      </div>

      <!-- Mobile Single-Column Chronological Stack -->
      <div class="md:hidden pt-gutter-xl flex flex-col gap-gutter-2xl">
        <article
          v-for="project in works.projects"
          :key="project.id"
          class="group flex flex-col gap-gutter-md"
        >
          <button
            type="button"
            class="text-left flex flex-col gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg"
            @click="emit('select-project', project)"
          >
            <div
              class="w-full rounded-lg overflow-hidden bg-surface"
              :class="project.aspect === '3/4' ? 'aspect-[3/4]' : 'aspect-[4/3]'"
            >
              <img
                :src="project.imageUrl"
                :alt="project.imageAlt"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105"
              />
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-accent-gold tabular-nums">
                  {{ project.index }}
                </span>
                <span class="font-label text-label-md text-on-surface-variant tabular-nums">
                  {{ project.category }} · {{ project.year }}
                </span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary-deep transition-colors duration-state-change">
                {{ project.title }}
              </h3>
              <p class="font-body text-body-md text-on-surface-variant text-pretty">
                {{ project.summary }}
              </p>
            </div>
          </button>
        </article>
      </div>

      <!-- Desktop Airy Asymmetric 2-Column Magazine Grid -->
      <div class="hidden md:grid pt-gutter-2xl grid-cols-2 gap-x-gutter-2xl gap-y-section items-start">
        <!-- Left Column (01, 03) -->
        <div class="flex flex-col gap-section">
          <article
            v-for="project in leftColumnProjects"
            :key="project.id"
            class="group flex flex-col gap-gutter-md"
          >
            <button
              type="button"
              class="text-left flex flex-col gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl"
              @click="emit('select-project', project)"
            >
              <div
                class="w-full rounded-xl overflow-hidden bg-surface"
                :class="project.aspect === '3/4' ? 'aspect-[3/4]' : 'aspect-[4/3]'"
              >
                <img
                  :src="project.imageUrl"
                  :alt="project.imageAlt"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105"
                />
              </div>
              <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-md">
                  <div class="flex items-baseline gap-gutter-md">
                    <span class="font-label text-label-md text-accent-gold tabular-nums">
                      {{ project.index }}
                    </span>
                    <h3 class="font-headline text-title-lg text-on-surface group-hover:text-primary-deep transition-colors duration-state-change ease-state-change">
                      {{ project.title }}
                    </h3>
                  </div>
                  <span class="font-label text-label-md text-on-surface-variant shrink-0 tabular-nums">
                    {{ project.category }} · {{ project.year }}
                  </span>
                </div>
                <p class="font-body text-body-md text-on-surface-variant pl-gutter-xl text-pretty">
                  {{ project.summary }}
                </p>
              </div>
            </button>
          </article>
        </div>

        <!-- Right Column (02, 04 with asymmetric editorial offset) -->
        <div class="flex flex-col gap-section mt-gutter-2xl">
          <article
            v-for="project in rightColumnProjects"
            :key="project.id"
            class="group flex flex-col gap-gutter-md"
          >
            <button
              type="button"
              class="text-left flex flex-col gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-xl"
              @click="emit('select-project', project)"
            >
              <div
                class="w-full rounded-xl overflow-hidden bg-surface"
                :class="project.aspect === '3/4' ? 'aspect-[3/4]' : 'aspect-[4/3]'"
              >
                <img
                  :src="project.imageUrl"
                  :alt="project.imageAlt"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-surface-enter ease-surface-enter group-hover:scale-105"
                />
              </div>
              <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-md">
                  <div class="flex items-baseline gap-gutter-md">
                    <span class="font-label text-label-md text-accent-gold tabular-nums">
                      {{ project.index }}
                    </span>
                    <h3 class="font-headline text-title-lg text-on-surface group-hover:text-primary-deep transition-colors duration-state-change ease-state-change">
                      {{ project.title }}
                    </h3>
                  </div>
                  <span class="font-label text-label-md text-on-surface-variant shrink-0 tabular-nums">
                    {{ project.category }} · {{ project.year }}
                  </span>
                </div>
                <p class="font-body text-body-md text-on-surface-variant pl-gutter-xl text-pretty">
                  {{ project.summary }}
                </p>
              </div>
            </button>
          </article>
        </div>
      </div>
    </div>
  </section>
</template>
