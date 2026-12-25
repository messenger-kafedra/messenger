import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/features/auth'

const routes = [
  {
    path: '/',
    name: 'Home',
    meta: { requiresAuth: true },
    component: () => import('@/pages/home/ui/HomePage.vue'),
  },
  {
    path: '/register',
    name: 'register',
    meta: { guestOnly: true },
    component: () => import('@/pages/register/ui/RegisterView.vue'),
  },
  {
    path: '/login',
    name: 'login',
    meta: { guestOnly: true },
    component: () => import('@/pages/login/ui/LoginView.vue'),
  },
  {
    path: '/settings',
    name: 'settings',
    meta: { requiresAuth: true },
    component: () => import('@/pages/settings/ui/SettingsView.vue'),
  },
  {
    path: '/reset',
    name: 'reset',
    component: () => import('@/pages/reset/ui/ResetPasswordView.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: routes,
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth) {
    if (!auth.token) return { name: 'login' }
    if (!auth.user) {
      try {
        await auth.fetchCurrentUser()
      } catch {
        return { name: 'login' }
      }
    }
  }

  if (to.meta.guestOnly && auth.token) {
    try {
      if (!auth.user) await auth.fetchCurrentUser()
      return { name: 'Home' }
    } catch {
      return true
    }
  }
})

export default router
