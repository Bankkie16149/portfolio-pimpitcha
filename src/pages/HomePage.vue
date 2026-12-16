<script setup>
import { ref, onMounted } from 'vue';
import { apiUrl } from '../services/api';
import NavHeader from '../components/NavHeader.vue';
import HeroSection from '../components/HeroSection.vue';
import EducationSection from '../components/EducationSection.vue';
import SkillsSection from '../components/SkillsSection.vue';
import WorksSection from '../components/WorksSection.vue';
import ActivitiesSection from '../components/ActivitiesSection.vue';
import AwardsSection from '../components/AwardsSection.vue';
import FooterSection from '../components/FooterSection.vue';
import ProjectModal from '../components/ProjectModal.vue';
import ContactModal from '../components/ContactModal.vue';
import PortfolioLoader from '../components/PortfolioLoader.vue';

const portfolio = ref(null);
const loading = ref(true);
const loadError = ref('');
const selectedProject = ref(null);
const contactOpen = ref(false);

async function fetchPortfolio() {
  loading.value = true;
  loadError.value = '';
  try {
    const response = await fetch(apiUrl('/api/portfolio'), {
      headers: { Accept: 'application/json' },
    });
    if (!response.ok) {
      throw new Error(`API responded with status ${response.status}`);
    }
    portfolio.value = await response.json();
  } catch (error) {
    console.error('Failed to load portfolio:', error);
    loadError.value = 'Unable to load portfolio data from the Laravel API.';
  } finally {
    loading.value = false;
  }
}

function handleSelectAward(award) {
  if (!portfolio.value) return;

  if (award.activityId) {
    const target =
      document.getElementById(`activity-${award.activityId}`) ||
      document.getElementById('activities');
    target?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    return;
  }

  if (award.projectId) {
    const matched = portfolio.value.works.projects.find((p) => p.id === award.projectId);
    if (matched) {
      selectedProject.value = matched;
    }
  }
}

onMounted(fetchPortfolio);
</script>

<template>
  <div class="min-h-screen flex flex-col overflow-x-hidden bg-surface text-on-surface">
    <!-- Loading / Error / Content with smooth editorial transition -->
    <Transition
      mode="out-in"
      enter-active-class="transition-opacity duration-surface-enter ease-surface-enter"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-state-change ease-state-change"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <PortfolioLoader v-if="loading" key="loader" />

      <!-- Error state -->
      <div
        v-else-if="loadError || !portfolio"
        key="error"
        class="flex-1 flex flex-col items-center justify-center gap-gutter-md px-gutter-lg py-section text-center"
        role="alert"
      >
        <p class="font-headline text-title-lg text-on-surface">Something went wrong</p>
        <p class="font-body text-body-md text-on-surface-variant max-w-md">{{ loadError }}</p>
        <button
          type="button"
          class="rounded-full bg-primary-container text-on-primary-container px-gutter-lg py-gutter-sm font-label text-label-lg hover:bg-primary hover:text-on-primary transition-colors"
          @click="fetchPortfolio"
        >
          Retry
        </button>
      </div>

      <!-- Main Portfolio Experience -->
      <div v-else key="content" class="flex-1 flex flex-col">
        <NavHeader :profile="portfolio.profile" @open-contact="contactOpen = true" />

        <main class="flex-1">
          <HeroSection :profile="portfolio.profile" />
          <EducationSection :education="portfolio.education" />
          <SkillsSection :skills="portfolio.skills" />
          <WorksSection :works="portfolio.works" @select-project="selectedProject = $event" />
          <ActivitiesSection v-if="portfolio.activities" :activities="portfolio.activities" />
          <AwardsSection :awards="portfolio.awards" @select-award="handleSelectAward" />
        </main>

        <FooterSection :contact="portfolio.contact" @open-contact="contactOpen = true" />

        <ProjectModal :project="selectedProject" @close="selectedProject = null" />
        <ContactModal
          :open="contactOpen"
          :email="portfolio.contact.email"
          @close="contactOpen = false"
        />
      </div>
    </Transition>
  </div>
</template>
