<script setup>
import { ref } from 'vue';
import { useRouter, RouterLink } from 'vue-router';
import { apiRequest, setAuthToken } from '../services/api';

const router = useRouter();
const email = ref('admin@pimpitcha.design');
const password = ref('');
const loading = ref(false);
const errorMessage = ref('');

async function handleLogin() {
  errorMessage.value = '';
  loading.value = true;
  try {
    const result = await apiRequest('/api/admin/login', {
      method: 'POST',
      body: { email: email.value, password: password.value },
    });
    setAuthToken(result.token);
    router.push({ name: 'admin-dashboard' });
  } catch (error) {
    errorMessage.value = error.message || 'Login failed. Please check your credentials.';
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="min-h-screen bg-surface text-on-surface flex flex-col justify-between px-gutter-lg py-gutter-xl">
    <div class="max-w-md w-full mx-auto flex items-center justify-between">
      <RouterLink
        to="/"
        class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-surface-variant hover:text-primary-deep transition-colors"
      >
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">west</span>
        <span>Back to Portfolio</span>
      </RouterLink>
      <span class="font-label text-label-md uppercase text-accent-gold">CMS ADMIN</span>
    </div>

    <main class="max-w-md w-full mx-auto my-auto py-gutter-2xl">
      <div class="hero-enter flex flex-col gap-gutter-lg" style="--enter-delay: 60ms">
        <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-lg">
          <span class="font-label text-label-md uppercase text-accent-gold">CITU PORTFOLIO CMS</span>
          <h1 class="font-headline text-headline-lg-mobile text-on-surface">
            Admin <span class="italic font-medium text-primary-deep">Sign In</span>
          </h1>
          <p class="font-body text-body-md text-on-surface-variant">
            Manage projects, activities, education, skills, awards, and incoming contact messages.
          </p>
        </div>

        <div
          v-if="errorMessage"
          role="alert"
          class="rounded-md bg-primary-container/40 border border-primary-deep px-gutter-md py-gutter-sm font-body text-body-md text-primary-deep"
        >
          {{ errorMessage }}
        </div>

        <form class="flex flex-col gap-gutter-md" @submit.prevent="handleLogin">
          <div class="flex flex-col gap-gutter-xs">
            <label for="admin-email" class="font-label text-label-md uppercase text-on-surface">
              Admin Email
            </label>
            <input
              id="admin-email"
              v-model="email"
              type="email"
              required
              autocomplete="username"
              class="w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
            />
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <label for="admin-password" class="font-label text-label-md uppercase text-on-surface">
              Password
            </label>
            <input
              id="admin-password"
              v-model="password"
              type="password"
              required
              autocomplete="current-password"
              placeholder="••••••••"
              class="w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
            />
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="mt-gutter-sm w-full inline-flex items-center justify-center gap-gutter-sm rounded-full bg-on-surface text-surface px-gutter-xl py-3 font-label text-label-lg hover:bg-primary-deep transition-colors disabled:opacity-60"
          >
            <span>{{ loading ? 'Signing in…' : 'Sign In to Dashboard' }}</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">east</span>
          </button>
        </form>
      </div>
    </main>

    <footer class="max-w-md w-full mx-auto text-center font-label text-label-sm text-on-surface-variant">
      Protected by Laravel Sanctum · Powered by Supabase
    </footer>
  </div>
</template>
