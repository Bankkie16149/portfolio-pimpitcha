import { createRouter, createWebHistory } from 'vue-router';
import HomePage from '../pages/HomePage.vue';
import AdminLoginPage from '../pages/AdminLoginPage.vue';
import AdminDashboardPage from '../pages/AdminDashboardPage.vue';
import { getAuthToken } from '../services/api';

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomePage,
  },
  {
    path: '/admin/login',
    name: 'admin-login',
    component: AdminLoginPage,
    meta: { guestOnly: true },
  },
  {
    path: '/admin',
    name: 'admin-dashboard',
    component: AdminDashboardPage,
    meta: { requiresAuth: true },
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to) {
    if (to.hash) {
      return { el: to.hash, behavior: 'smooth' };
    }
    return { top: 0 };
  },
});

router.beforeEach((to) => {
  const hasToken = Boolean(getAuthToken());

  if (to.meta.requiresAuth && !hasToken) {
    return { name: 'admin-login' };
  }
  if (to.meta.guestOnly && hasToken) {
    return { name: 'admin-dashboard' };
  }
  return true;
});

export default router;
