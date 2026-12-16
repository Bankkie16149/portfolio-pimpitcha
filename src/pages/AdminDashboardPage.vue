<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRouter, RouterLink } from 'vue-router';
import { apiRequest, clearAuthToken } from '../services/api';
import ImageUploader from '../components/admin/ImageUploader.vue';

const router = useRouter();

const activeTab = ref('projects');
const loading = ref(true);
const saving = ref(false);
const toast = ref('');
const errorMsg = ref('');

const profile = ref(null);
const projects = ref([]);
const activities = ref([]);
const educations = ref([]);
const skills = ref([]);
const awards = ref([]);
const messages = ref([]);

const unreadCount = computed(() => messages.value.filter((m) => !m.is_read).length);

const tabs = [
  { id: 'projects', label: 'Projects', icon: 'work' },
  { id: 'activities', label: 'Activities', icon: 'groups' },
  { id: 'education', label: 'Education', icon: 'school' },
  { id: 'skills', label: 'Skills', icon: 'auto_awesome' },
  { id: 'awards', label: 'Awards', icon: 'emoji_events' },
  { id: 'profile', label: 'Profile & Hero', icon: 'person' },
  { id: 'messages', label: 'Messages', icon: 'mail' },
];

// Form states for Create/Edit
const editingProjectId = ref(null);
const projectForm = reactive({
  title: '',
  category: 'Product Design',
  year: String(new Date().getFullYear()),
  summary: '',
  overview: '',
  role: '',
  toolsText: '',
  image_url: '',
  image_alt: '',
  is_published: true,
  sort_order: 0,
});

const editingActivityId = ref(null);
const activityForm = reactive({
  title: '',
  period: '',
  role: '',
  badge_tone: 'primary',
  takeaway: '',
  image_url: '',
  image_alt: '',
  sort_order: 0,
});

const editingEducationId = ref(null);
const educationForm = reactive({
  period: '',
  badge_tone: 'primary',
  level: '',
  institution: '',
  degree: '',
  description: '',
  is_current: false,
  sort_order: 0,
});

const editingSkillId = ref(null);
const skillForm = reactive({
  title: '',
  dot_color: 'secondary',
  itemsText: '',
  chipsText: '',
  sort_order: 0,
});

const editingAwardId = ref(null);
const awardForm = reactive({
  year: String(new Date().getFullYear()),
  title: '',
  organization: '',
  project_id: '',
  activity_id: '',
  sort_order: 0,
});

function showToast(msg) {
  toast.value = msg;
  errorMsg.value = '';
  setTimeout(() => {
    if (toast.value === msg) toast.value = '';
  }, 3000);
}

function handleApiError(err) {
  if (err.status === 401) {
    router.push({ name: 'admin-login' });
    return;
  }
  errorMsg.value = err.message || 'Operation failed.';
}

async function loadAll() {
  loading.value = true;
  errorMsg.value = '';
  try {
    const data = await apiRequest('/api/admin/bootstrap');
    profile.value = data.profile;
    projects.value = data.projects || [];
    activities.value = data.activities || [];
    educations.value = data.educations || [];
    skills.value = data.skills || [];
    awards.value = data.awards || [];
    messages.value = data.messages || [];
  } catch (err) {
    handleApiError(err);
  } finally {
    loading.value = false;
  }
}

async function handleLogout() {
  try {
    await apiRequest('/api/admin/logout', { method: 'POST' });
  } catch {
    // ignore network errors on logout
  }
  clearAuthToken();
  router.push({ name: 'admin-login' });
}

// --- PROJECTS CRUD ---
function resetProjectForm() {
  editingProjectId.value = null;
  Object.assign(projectForm, {
    title: '',
    category: 'Product Design',
    year: String(new Date().getFullYear()),
    summary: '',
    overview: '',
    role: '',
    toolsText: '',
    image_url: '',
    image_alt: '',
    is_published: true,
    sort_order: projects.value.length + 1,
  });
}

function startEditProject(item) {
  editingProjectId.value = item.id;
  Object.assign(projectForm, {
    title: item.title || '',
    category: item.category || '',
    year: item.year || '',
    summary: item.summary || '',
    overview: item.overview || '',
    role: item.role || '',
    toolsText: (item.tools || []).join(', '),
    image_url: item.image_url || '',
    image_alt: item.image_alt || '',
    is_published: Boolean(item.is_published),
    sort_order: item.sort_order ?? 0,
  });
}

async function saveProject() {
  saving.value = true;
  errorMsg.value = '';
  const payload = {
    title: projectForm.title,
    category: projectForm.category,
    year: projectForm.year,
    summary: projectForm.summary,
    overview: projectForm.overview,
    role: projectForm.role,
    tools: projectForm.toolsText.split(',').map((s) => s.trim()).filter(Boolean),
    image_url: projectForm.image_url,
    image_alt: projectForm.image_alt || projectForm.title,
    is_published: projectForm.is_published,
    sort_order: Number(projectForm.sort_order) || 0,
  };
  try {
    if (editingProjectId.value) {
      const updated = await apiRequest(`/api/admin/projects/${editingProjectId.value}`, { method: 'PUT', body: payload });
      projects.value = projects.value
        .map((item) => (item.id === updated.id ? updated : item))
        .sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Project updated.');
    } else {
      const created = await apiRequest('/api/admin/projects', { method: 'POST', body: payload });
      projects.value = [...projects.value, created].sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Project created.');
    }
    resetProjectForm();
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

async function deleteProject(id) {
  if (!window.confirm('Delete this project?')) return;
  try {
    await apiRequest(`/api/admin/projects/${id}`, { method: 'DELETE' });
    projects.value = projects.value.filter((p) => p.id !== id);
    if (editingProjectId.value === id) resetProjectForm();
    showToast('Project deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

// --- ACTIVITIES CRUD ---
function resetActivityForm() {
  editingActivityId.value = null;
  Object.assign(activityForm, {
    title: '',
    period: '',
    role: '',
    badge_tone: 'primary',
    takeaway: '',
    image_url: '',
    image_alt: '',
    sort_order: activities.value.length + 1,
  });
}

function startEditActivity(item) {
  editingActivityId.value = item.id;
  Object.assign(activityForm, {
    title: item.title || '',
    period: item.period || '',
    role: item.role || '',
    badge_tone: item.badge_tone || 'primary',
    takeaway: item.takeaway || '',
    image_url: item.image_url || '',
    image_alt: item.image_alt || '',
    sort_order: item.sort_order ?? 0,
  });
}

async function saveActivity() {
  saving.value = true;
  errorMsg.value = '';
  const payload = { ...activityForm, sort_order: Number(activityForm.sort_order) || 0 };
  try {
    if (editingActivityId.value) {
      const updated = await apiRequest(`/api/admin/activities/${editingActivityId.value}`, { method: 'PUT', body: payload });
      activities.value = activities.value
        .map((item) => (item.id === updated.id ? updated : item))
        .sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Activity updated.');
    } else {
      const created = await apiRequest('/api/admin/activities', { method: 'POST', body: payload });
      activities.value = [...activities.value, created].sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Activity created.');
    }
    resetActivityForm();
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

async function deleteActivity(id) {
  if (!window.confirm('Delete this activity?')) return;
  try {
    await apiRequest(`/api/admin/activities/${id}`, { method: 'DELETE' });
    activities.value = activities.value.filter((a) => a.id !== id);
    if (editingActivityId.value === id) resetActivityForm();
    showToast('Activity deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

// --- EDUCATION CRUD ---
function resetEducationForm() {
  editingEducationId.value = null;
  Object.assign(educationForm, {
    period: '',
    badge_tone: 'primary',
    level: '',
    institution: '',
    degree: '',
    description: '',
    is_current: false,
    sort_order: educations.value.length + 1,
  });
}

function startEditEducation(item) {
  editingEducationId.value = item.id;
  Object.assign(educationForm, {
    period: item.period || '',
    badge_tone: item.badge_tone || 'primary',
    level: item.level || '',
    institution: item.institution || '',
    degree: item.degree || '',
    description: item.description || '',
    is_current: Boolean(item.is_current),
    sort_order: item.sort_order ?? 0,
  });
}

async function saveEducation() {
  saving.value = true;
  errorMsg.value = '';
  const payload = { ...educationForm, sort_order: Number(educationForm.sort_order) || 0 };
  try {
    if (editingEducationId.value) {
      const updated = await apiRequest(`/api/admin/educations/${editingEducationId.value}`, { method: 'PUT', body: payload });
      educations.value = educations.value
        .map((item) => (item.id === updated.id ? updated : item))
        .sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Education updated.');
    } else {
      const created = await apiRequest('/api/admin/educations', { method: 'POST', body: payload });
      educations.value = [...educations.value, created].sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Education created.');
    }
    resetEducationForm();
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

async function deleteEducation(id) {
  if (!window.confirm('Delete this education entry?')) return;
  try {
    await apiRequest(`/api/admin/educations/${id}`, { method: 'DELETE' });
    educations.value = educations.value.filter((e) => e.id !== id);
    if (editingEducationId.value === id) resetEducationForm();
    showToast('Education deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

// --- SKILLS CRUD ---
function resetSkillForm() {
  editingSkillId.value = null;
  Object.assign(skillForm, {
    title: '',
    dot_color: 'secondary',
    itemsText: '',
    chipsText: '',
    sort_order: skills.value.length + 1,
  });
}

function startEditSkill(item) {
  editingSkillId.value = item.id;
  Object.assign(skillForm, {
    title: item.title || '',
    dot_color: item.dot_color || 'secondary',
    itemsText: (item.items || []).join('\n'),
    chipsText: (item.chips || []).join(', '),
    sort_order: item.sort_order ?? 0,
  });
}

async function saveSkill() {
  saving.value = true;
  errorMsg.value = '';
  const chips = skillForm.chipsText.split(',').map((s) => s.trim()).filter(Boolean);
  const payload = {
    title: skillForm.title,
    dot_color: skillForm.dot_color,
    items: skillForm.itemsText.split('\n').map((s) => s.trim()).filter(Boolean),
    chips,
    mobile_chips: chips,
    sort_order: Number(skillForm.sort_order) || 0,
  };
  try {
    if (editingSkillId.value) {
      const updated = await apiRequest(`/api/admin/skills/${editingSkillId.value}`, { method: 'PUT', body: payload });
      skills.value = skills.value
        .map((item) => (item.id === updated.id ? updated : item))
        .sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Skill category updated.');
    } else {
      const created = await apiRequest('/api/admin/skills', { method: 'POST', body: payload });
      skills.value = [...skills.value, created].sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Skill category created.');
    }
    resetSkillForm();
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

async function deleteSkill(id) {
  if (!window.confirm('Delete this skill category?')) return;
  try {
    await apiRequest(`/api/admin/skills/${id}`, { method: 'DELETE' });
    skills.value = skills.value.filter((s) => s.id !== id);
    if (editingSkillId.value === id) resetSkillForm();
    showToast('Skill category deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

// --- AWARDS CRUD ---
function resetAwardForm() {
  editingAwardId.value = null;
  Object.assign(awardForm, {
    year: String(new Date().getFullYear()),
    title: '',
    organization: '',
    project_id: '',
    activity_id: '',
    sort_order: awards.value.length + 1,
  });
}

function startEditAward(item) {
  editingAwardId.value = item.id;
  Object.assign(awardForm, {
    year: item.year || '',
    title: item.title || '',
    organization: item.organization || '',
    project_id: item.project_id ?? '',
    activity_id: item.activity_id ?? '',
    sort_order: item.sort_order ?? 0,
  });
}

async function saveAward() {
  saving.value = true;
  errorMsg.value = '';
  const payload = {
    year: awardForm.year,
    title: awardForm.title,
    organization: awardForm.organization,
    project_id: awardForm.project_id ? Number(awardForm.project_id) : null,
    activity_id: awardForm.activity_id ? Number(awardForm.activity_id) : null,
    sort_order: Number(awardForm.sort_order) || 0,
  };
  try {
    if (editingAwardId.value) {
      const updated = await apiRequest(`/api/admin/awards/${editingAwardId.value}`, { method: 'PUT', body: payload });
      awards.value = awards.value
        .map((item) => (item.id === updated.id ? updated : item))
        .sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Award updated.');
    } else {
      const created = await apiRequest('/api/admin/awards', { method: 'POST', body: payload });
      awards.value = [...awards.value, created].sort((a, b) => (a.sort_order - b.sort_order) || (a.id - b.id));
      showToast('Award created.');
    }
    resetAwardForm();
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

async function deleteAward(id) {
  if (!window.confirm('Delete this award?')) return;
  try {
    await apiRequest(`/api/admin/awards/${id}`, { method: 'DELETE' });
    awards.value = awards.value.filter((a) => a.id !== id);
    if (editingAwardId.value === id) resetAwardForm();
    showToast('Award deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

// --- PROFILE UPDATE ---
async function saveProfile() {
  if (!profile.value) return;
  saving.value = true;
  errorMsg.value = '';
  try {
    profile.value = await apiRequest('/api/admin/profile', {
      method: 'PUT',
      body: profile.value,
    });
    showToast('Profile & Hero settings saved.');
  } catch (err) {
    handleApiError(err);
  } finally {
    saving.value = false;
  }
}

// --- MESSAGES ---
async function toggleMessageRead(msg) {
  const previous = msg.is_read;
  msg.is_read = !previous;
  try {
    const updated = await apiRequest(`/api/admin/messages/${msg.id}`, {
      method: 'PATCH',
      body: { is_read: msg.is_read },
    });
    msg.is_read = updated.is_read;
  } catch (err) {
    msg.is_read = previous;
    handleApiError(err);
  }
}

async function deleteMessage(id) {
  if (!window.confirm('Delete this message?')) return;
  try {
    await apiRequest(`/api/admin/messages/${id}`, { method: 'DELETE' });
    messages.value = messages.value.filter((m) => m.id !== id);
    showToast('Message deleted.');
  } catch (err) {
    handleApiError(err);
  }
}

onMounted(loadAll);
</script>

<template>
  <div class="min-h-screen bg-surface text-on-surface flex flex-col">
    <!-- Top Admin Header -->
    <header class="sticky top-0 z-30 bg-surface/90 backdrop-blur-md border-b border-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <span class="w-9 h-9 rounded-full border border-outline-variant flex items-center justify-center font-headline text-label-md text-primary-deep">
            CMS
          </span>
          <div class="flex flex-col">
            <span class="font-headline text-title-md leading-tight">Portfolio Admin</span>
            <span class="font-label text-label-sm uppercase text-on-surface-variant">Laravel + Supabase</span>
          </div>
        </div>

        <div class="flex items-center gap-gutter-md">
          <RouterLink
            to="/"
            class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-surface-variant hover:text-primary-deep transition-colors"
          >
            <span>View Live Site</span>
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_outward</span>
          </RouterLink>
          <button
            type="button"
            class="rounded-full border border-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-on-surface hover:border-primary-deep hover:text-primary-deep transition-colors"
            @click="handleLogout"
          >
            Sign Out
          </button>
        </div>
      </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto px-gutter-lg py-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
      <!-- Sidebar Tabs -->
      <aside class="lg:col-span-3">
        <nav aria-label="Admin sections" class="flex lg:flex-col gap-gutter-xs overflow-x-auto pb-gutter-xs lg:pb-0">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            class="shrink-0 flex items-center justify-between gap-gutter-sm rounded-md px-gutter-md py-2.5 font-label text-label-md transition-colors text-left"
            :class="
              activeTab === tab.id
                ? 'bg-on-surface text-surface'
                : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
            "
            @click="activeTab = tab.id"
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
        </nav>
      </aside>

      <!-- Main Workspace -->
      <main class="lg:col-span-9 flex flex-col gap-gutter-lg">
        <!-- Status banners -->
        <div
          v-if="toast"
          role="status"
          class="rounded-md bg-secondary-container/70 border border-secondary px-gutter-md py-gutter-sm font-body text-body-md text-on-surface"
        >
          {{ toast }}
        </div>
        <div
          v-if="errorMsg"
          role="alert"
          class="rounded-md bg-primary-container/40 border border-primary-deep px-gutter-md py-gutter-sm font-body text-body-md text-primary-deep"
        >
          {{ errorMsg }}
        </div>

        <div v-if="loading" class="py-gutter-2xl text-center font-label text-label-md uppercase text-on-surface-variant">
          Loading CMS data from Supabase…
        </div>

        <!-- TAB 1: PROJECTS -->
        <section v-else-if="activeTab === 'projects'" class="flex flex-col gap-gutter-xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Projects ({{ projects.length }})</h1>
            <button
              v-if="editingProjectId"
              type="button"
              class="font-label text-label-md text-primary-deep hover:underline"
              @click="resetProjectForm"
            >
              + New Project
            </button>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveProject">
            <h2 class="font-headline text-title-md">{{ editingProjectId ? 'Edit Project' : 'Add New Project' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Title *</label>
                <input v-model="projectForm.title" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Category *</label>
                <input v-model="projectForm.category" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="grid grid-cols-2 gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-md uppercase">Year</label>
                  <input v-model="projectForm.year" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-md uppercase">Order</label>
                  <input v-model.number="projectForm.sort_order" type="number" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
                </div>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Role</label>
                <input v-model="projectForm.role" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Tools (comma separated)</label>
                <input v-model="projectForm.toolsText" placeholder="Figma, Vue.js, Exhibition Design" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Short Summary</label>
                <textarea v-model="projectForm.summary" rows="2" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Full Overview (Modal)</label>
                <textarea v-model="projectForm.overview" rows="3" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="md:col-span-2">
                <ImageUploader v-model="projectForm.image_url" folder="projects" label="Project Cover Image" />
              </div>
            </div>
            <div class="flex items-center justify-between pt-gutter-sm">
              <label class="inline-flex items-center gap-gutter-sm font-body text-body-md">
                <input v-model="projectForm.is_published" type="checkbox" class="rounded" />
                <span>Published on live site</span>
              </label>
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors disabled:opacity-60">
                {{ saving ? 'Saving…' : editingProjectId ? 'Update Project' : 'Create Project' }}
              </button>
            </div>
          </form>

          <div class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <div v-for="item in projects" :key="item.id" class="py-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-md min-w-0">
                <img v-if="item.image_url" :src="item.image_url" :alt="item.title" class="w-16 h-12 rounded-sm object-cover shrink-0 bg-surface-container-low" />
                <div class="min-w-0">
                  <p class="font-headline text-title-md truncate">{{ item.title }}</p>
                  <p class="font-label text-label-sm uppercase text-on-surface-variant">
                    {{ item.category }} · {{ item.year }} · Order {{ item.sort_order }}
                    <span v-if="!item.is_published" class="text-primary-deep"> · DRAFT</span>
                  </p>
                </div>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="startEditProject(item)">Edit</button>
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep hover:bg-primary-container/30" @click="deleteProject(item.id)">Delete</button>
              </div>
            </div>
          </div>
        </section>

        <!-- TAB 2: ACTIVITIES -->
        <section v-else-if="activeTab === 'activities'" class="flex flex-col gap-gutter-xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Activities ({{ activities.length }})</h1>
            <button v-if="editingActivityId" type="button" class="font-label text-label-md text-primary-deep hover:underline" @click="resetActivityForm">+ New Activity</button>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveActivity">
            <h2 class="font-headline text-title-md">{{ editingActivityId ? 'Edit Activity' : 'Add New Activity' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Activity Title *</label>
                <input v-model="activityForm.title" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Period *</label>
                <input v-model="activityForm.period" required placeholder="Aug 2024 — Nov 2024" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Role *</label>
                <input v-model="activityForm.role" required placeholder="Head of Exhibition Design" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Badge Tone</label>
                <select v-model="activityForm.badge_tone" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md">
                  <option value="primary">Rose (Primary)</option>
                  <option value="secondary">Gold (Secondary)</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Order</label>
                <input v-model.number="activityForm.sort_order" type="number" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Key Takeaway (สิ่งที่ได้รับ) *</label>
                <textarea v-model="activityForm.takeaway" required rows="3" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="md:col-span-2">
                <ImageUploader v-model="activityForm.image_url" folder="activities" label="Activity Photo" />
              </div>
            </div>
            <div class="flex justify-end pt-gutter-sm">
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors">
                {{ saving ? 'Saving…' : editingActivityId ? 'Update Activity' : 'Create Activity' }}
              </button>
            </div>
          </form>

          <div class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <div v-for="item in activities" :key="item.id" class="py-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-md min-w-0">
                <img v-if="item.image_url" :src="item.image_url" :alt="item.title" class="w-16 h-12 rounded-sm object-cover shrink-0 bg-surface-container-low" />
                <div class="min-w-0">
                  <p class="font-headline text-title-md truncate">{{ item.title }}</p>
                  <p class="font-label text-label-sm uppercase text-on-surface-variant">{{ item.period }} · {{ item.role }}</p>
                </div>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="startEditActivity(item)">Edit</button>
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep hover:bg-primary-container/30" @click="deleteActivity(item.id)">Delete</button>
              </div>
            </div>
          </div>
        </section>

        <!-- TAB 3: EDUCATION -->
        <section v-else-if="activeTab === 'education'" class="flex flex-col gap-gutter-xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Education ({{ educations.length }})</h1>
            <button v-if="editingEducationId" type="button" class="font-label text-label-md text-primary-deep hover:underline" @click="resetEducationForm">+ New Entry</button>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveEducation">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Period *</label>
                <input v-model="educationForm.period" required placeholder="2022 — Present" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Level</label>
                <input v-model="educationForm.level" placeholder="UNDERGRADUATE · HONORS TRACK" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Institution *</label>
                <input v-model="educationForm.institution" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Degree / Track</label>
                <input v-model="educationForm.degree" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Description</label>
                <textarea v-model="educationForm.description" rows="2" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
            </div>
            <div class="flex items-center justify-between pt-gutter-sm">
              <label class="inline-flex items-center gap-gutter-sm font-body text-body-md">
                <input v-model="educationForm.is_current" type="checkbox" class="rounded" />
                <span>Current study</span>
              </label>
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors">
                {{ saving ? 'Saving…' : editingEducationId ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>

          <div class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <div v-for="item in educations" :key="item.id" class="py-gutter-md flex items-center justify-between gap-gutter-md">
              <div>
                <p class="font-headline text-title-md">{{ item.institution }}</p>
                <p class="font-label text-label-sm uppercase text-on-surface-variant">{{ item.period }} · {{ item.degree }}</p>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="startEditEducation(item)">Edit</button>
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep" @click="deleteEducation(item.id)">Delete</button>
              </div>
            </div>
          </div>
        </section>

        <!-- TAB 4: SKILLS -->
        <section v-else-if="activeTab === 'skills'" class="flex flex-col gap-gutter-xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Skill Categories ({{ skills.length }})</h1>
            <button v-if="editingSkillId" type="button" class="font-label text-label-md text-primary-deep hover:underline" @click="resetSkillForm">+ New Category</button>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveSkill">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Category Title *</label>
                <input v-model="skillForm.title" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Accent Dot</label>
                <select v-model="skillForm.dot_color" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md">
                  <option value="secondary">Gold</option>
                  <option value="primary-container">Rose</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Capabilities (1 per line)</label>
                <textarea v-model="skillForm.itemsText" rows="4" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Tool Chips (comma separated)</label>
                <input v-model="skillForm.chipsText" placeholder="Figma, Illustrator, Framer" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
            </div>
            <div class="flex justify-end">
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors">
                {{ saving ? 'Saving…' : editingSkillId ? 'Update Category' : 'Create Category' }}
              </button>
            </div>
          </form>

          <div class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <div v-for="item in skills" :key="item.id" class="py-gutter-md flex items-center justify-between gap-gutter-md">
              <div>
                <p class="font-headline text-title-md">{{ item.title }}</p>
                <p class="font-body text-body-md text-on-surface-variant">{{ (item.chips || []).join(' · ') }}</p>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="startEditSkill(item)">Edit</button>
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep" @click="deleteSkill(item.id)">Delete</button>
              </div>
            </div>
          </div>
        </section>

        <!-- TAB 5: AWARDS -->
        <section v-else-if="activeTab === 'awards'" class="flex flex-col gap-gutter-xl">
          <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Awards ({{ awards.length }})</h1>
            <button v-if="editingAwardId" type="button" class="font-label text-label-md text-primary-deep hover:underline" @click="resetAwardForm">+ New Award</button>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveAward">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Year *</label>
                <input v-model="awardForm.year" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Linked Activity (optional)</label>
                <select v-model="awardForm.activity_id" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md">
                  <option value="">None</option>
                  <option v-for="a in activities" :key="a.id" :value="a.id">{{ a.title }}</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Linked Project (optional)</label>
                <select v-model="awardForm.project_id" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md">
                  <option value="">None</option>
                  <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.title }}</option>
                </select>
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Award Title *</label>
                <input v-model="awardForm.title" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Organization *</label>
                <input v-model="awardForm.organization" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
            </div>
            <div class="flex justify-end">
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors">
                {{ saving ? 'Saving…' : editingAwardId ? 'Update Award' : 'Create Award' }}
              </button>
            </div>
          </form>

          <div class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <div v-for="item in awards" :key="item.id" class="py-gutter-md flex items-center justify-between gap-gutter-md">
              <div>
                <p class="font-headline text-title-md">{{ item.title }}</p>
                <p class="font-label text-label-sm uppercase text-on-surface-variant">{{ item.year }} · {{ item.organization }}</p>
              </div>
              <div class="flex items-center gap-gutter-sm shrink-0">
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="startEditAward(item)">Edit</button>
                <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep" @click="deleteAward(item.id)">Delete</button>
              </div>
            </div>
          </div>
        </section>

        <!-- TAB 6: PROFILE & HERO -->
        <section v-else-if="activeTab === 'profile' && profile" class="flex flex-col gap-gutter-xl">
          <div class="border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Profile, Hero &amp; Contact</h1>
          </div>

          <form class="bg-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="saveProfile">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Display Name *</label>
                <input v-model="profile.name" required class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="grid grid-cols-2 gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-md uppercase">Initials</label>
                  <input v-model="profile.initials" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
                </div>
                <div class="flex flex-col gap-gutter-xs">
                  <label class="font-label text-label-md uppercase">Cohort</label>
                  <input v-model="profile.cohort" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
                </div>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Affiliation</label>
                <input v-model="profile.affiliation" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Location</label>
                <input v-model="profile.location" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs md:col-span-2">
                <label class="font-label text-label-md uppercase">Bio</label>
                <textarea v-model="profile.bio" rows="3" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="md:col-span-2">
                <ImageUploader v-model="profile.portrait_url" folder="profile" label="Portrait Photo" />
              </div>
              <div class="md:col-span-2">
                <ImageUploader v-model="profile.hero_bg_url" folder="hero" label="Hero Background Image" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Contact Email</label>
                <input v-model="profile.contact_email" type="email" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label class="font-label text-label-md uppercase">Copyright</label>
                <input v-model="profile.copyright" class="rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-body text-body-md" />
              </div>
            </div>
            <div class="flex justify-end pt-gutter-sm">
              <button type="submit" :disabled="saving" class="rounded-full bg-on-surface text-surface px-gutter-xl py-2.5 font-label text-label-md hover:bg-primary-deep transition-colors">
                {{ saving ? 'Saving…' : 'Save Profile' }}
              </button>
            </div>
          </form>
        </section>

        <!-- TAB 7: MESSAGES INBOX -->
        <section v-else-if="activeTab === 'messages'" class="flex flex-col gap-gutter-xl">
          <div class="border-b border-outline-variant pb-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile">Contact Messages ({{ messages.length }})</h1>
          </div>

          <p v-if="messages.length === 0" class="font-body text-body-md text-on-surface-variant">
            No messages yet.
          </p>

          <div v-else class="divide-y divide-outline-variant border-t border-b border-outline-variant">
            <article v-for="msg in messages" :key="msg.id" class="py-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span v-if="!msg.is_read" class="w-2 h-2 rounded-full bg-primary" aria-label="Unread" />
                  <h2 class="font-headline text-title-md">{{ msg.name }}</h2>
                  <span class="font-label text-label-sm uppercase text-accent-gold">{{ msg.topic }}</span>
                </div>
                <div class="flex items-center gap-gutter-sm">
                  <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm hover:border-primary" @click="toggleMessageRead(msg)">
                    {{ msg.is_read ? 'Mark Unread' : 'Mark Read' }}
                  </button>
                  <button type="button" class="rounded-full border border-outline-variant px-gutter-md py-1 font-label text-label-sm text-primary-deep" @click="deleteMessage(msg.id)">
                    Delete
                  </button>
                </div>
              </div>
              <p class="font-label text-label-sm text-on-surface-variant">{{ msg.email }} · {{ new Date(msg.created_at).toLocaleString() }}</p>
              <p class="font-body text-body-md text-on-surface whitespace-pre-line">{{ msg.message }}</p>
            </article>
          </div>
        </section>
      </main>
    </div>
  </div>
</template>
