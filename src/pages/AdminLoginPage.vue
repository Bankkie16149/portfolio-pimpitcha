<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute, RouterLink } from 'vue-router';
import { apiRequest, apiUrl, setAuthToken } from '../services/api';

const router = useRouter();
const route = useRoute();
const email = ref('');
const password = ref('');
const showPassword = ref(false);
const loading = ref(false);
const errorMessage = ref(
  route.query.expired === '1'
    ? 'Your session expired after 1 hour. Please sign in again.'
    : ''
);
const backdropUrl = ref('/images/hero-bg.jpg');

onMounted(async () => {
  try {
    const response = await fetch(apiUrl('/api/branding'), {
      headers: { Accept: 'application/json' },
    });
    if (response.ok) {
      const data = await response.json();
      if (data?.adminLoginBgUrl) {
        backdropUrl.value = data.adminLoginBgUrl;
      }
    }
  } catch {
    // Keep default fallback image
  }
});

async function handleLogin() {
  errorMessage.value = '';
  loading.value = true;
  try {
    const result = await apiRequest('/api/admin/login', {
      method: 'POST',
      body: { email: email.value.trim(), password: password.value },
    });
    setAuthToken(result.token, result.expires_at);
    router.push({ name: 'admin-dashboard' });
  } catch (error) {
    errorMessage.value = error.message || 'Invalid email or password.';
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="min-h-screen bg-surface text-on-surface grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Panel: Atmospheric Dark Blurred Backdrop (Desktop) -->
    <aside
      class="hidden lg:flex lg:col-span-6 relative overflow-hidden bg-on-surface flex-col justify-between p-page-margin"
    >
      <!-- Crisp Hero Image + Dual Dark Gradient Scrim (exact match with HeroSection) -->
      <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
        <img
          :src="backdropUrl"
          alt=""
          class="w-full h-full object-cover object-top transition-opacity duration-surface-enter"
        />
        <div class="absolute inset-0 bg-gradient-to-b from-black/45 via-black/40 to-black/60" />
        <div class="absolute inset-0 bg-gradient-to-r from-black/30 via-transparent to-black/25" />
      </div>

      <!-- Subtle Translucent Orbital SVG Geometry -->
      <svg
        class="pointer-events-none absolute -bottom-28 -right-28 w-[460px] h-[460px] opacity-30 z-[1]"
        viewBox="0 0 460 460"
        fill="none"
        aria-hidden="true"
      >
        <circle cx="230" cy="230" r="210" stroke="#FBF8F3" stroke-width="1" stroke-dasharray="5 7" />
        <circle cx="230" cy="230" r="150" stroke="#E8B4B8" stroke-width="0.9" stroke-opacity="0.7" />
        <circle cx="72" cy="140" r="5" fill="#E9C679" />
        <circle cx="380" cy="295" r="4" fill="#E8B4B8" />
      </svg>

      <!-- Top Spacer for clean vertical balance -->
      <div class="relative z-10" aria-hidden="true" />

      <!-- Center Editorial Typography -->
      <div class="relative z-10 max-w-md flex flex-col gap-gutter-lg hero-enter" style="--enter-delay: 40ms">
        <h1 class="font-display text-headline-lg text-surface text-balance leading-tight">
          Curate your <span class="italic font-medium text-primary-container">creative</span> narrative.
        </h1>

        <p class="font-body text-body-lg text-surface/80 text-pretty">
          Manage your portfolio monograph, exhibitions, activities, and incoming inquiries in one quiet workspace.
        </p>
      </div>

      <!-- Bottom Notice -->
      <div class="relative z-10 pt-gutter-lg border-t border-surface/15">
        <p class="font-label text-label-md text-surface/75">
          It's only for admin used.
        </p>
      </div>
    </aside>

    <!-- Right Panel: Balanced Sign-In Form -->
    <div class="lg:col-span-6 flex flex-col justify-between px-gutter-lg md:px-page-margin py-gutter-xl">
      <!-- Centered Form -->
      <main class="w-full max-w-sm mx-auto my-auto py-gutter-xl">
        <div class="hero-enter flex flex-col gap-gutter-xl" style="--enter-delay: 100ms">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-accent-gold tracking-[0.16em]">
              Sign In
            </span>
            <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance">
              Welcome back to <span class="italic font-medium text-primary-deep">Admin Studio</span>
            </h2>
            <p class="font-body text-body-md text-on-surface-variant">
              Enter your administrator credentials to continue.
            </p>
          </div>

          <Transition name="page-fade">
            <div
              v-if="errorMessage"
              role="alert"
              class="rounded-md bg-primary-container/40 border border-primary-deep px-gutter-md py-gutter-sm font-body text-body-md text-primary-deep"
            >
              {{ errorMessage }}
            </div>
          </Transition>

          <form class="flex flex-col gap-gutter-md" @submit.prevent="handleLogin">
            <div class="flex flex-col gap-gutter-xs">
              <label for="admin-email" class="font-label text-label-md uppercase text-on-surface">
                Email
              </label>
              <input
                id="admin-email"
                v-model="email"
                type="email"
                required
                autocomplete="username"
                placeholder="you@example.com"
                class="w-full rounded-sm border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary transition-shadow"
              />
            </div>

            <div class="flex flex-col gap-gutter-xs">
              <label for="admin-password" class="font-label text-label-md uppercase text-on-surface">
                Password
              </label>
              <div class="relative">
                <input
                  id="admin-password"
                  v-model="password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  autocomplete="current-password"
                  placeholder="••••••••"
                  class="w-full rounded-sm border border-outline-variant bg-surface pl-gutter-md pr-11 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary transition-shadow"
                />
                <button
                  type="button"
                  :aria-label="showPassword ? 'Hide password' : 'Show password'"
                  class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:text-primary-deep hover:bg-surface-container-low transition-colors"
                  @click="showPassword = !showPassword"
                >
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">
                    {{ showPassword ? 'visibility_off' : 'visibility' }}
                  </span>
                </button>
              </div>
            </div>

            <div class="pt-gutter-sm flex flex-col items-center gap-gutter-md">
              <button
                type="submit"
                :disabled="loading"
                class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-full bg-on-surface text-surface px-gutter-xl py-3 font-label text-label-lg hover:bg-primary-deep transition-colors duration-state-change disabled:opacity-60"
              >
                <span
                  v-if="loading"
                  class="w-4 h-4 rounded-full border-2 border-surface/30 border-t-surface animate-spin"
                  aria-hidden="true"
                />
                <span>{{ loading ? 'Signing in…' : 'Sign In' }}</span>
              </button>

              <RouterLink
                to="/"
                class="font-label text-label-md text-on-surface-variant hover:text-primary-deep transition-colors duration-state-change"
              >
                Back to Portfolio
              </RouterLink>
            </div>
          </form>
        </div>
      </main>

      <!-- Mobile-only Footer Notice -->
      <footer class="lg:hidden w-full max-w-sm mx-auto text-center font-label text-label-sm text-on-surface-variant/80">
        It's only for admin used.
      </footer>
    </div>
  </div>
</template>
