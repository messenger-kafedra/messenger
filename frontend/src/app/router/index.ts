import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/', name: 'Home', component: () => import('@/pages/home/ui/HomePage.vue'),
    //redirect: '/register',
  },
  {
    path: '/register', name: 'register', component: () => import('@/pages/register/ui/RegisterView.vue'),
  },
  {
    path: '/login', name: 'login', component: () => import('@/pages/login/ui/LoginView.vue'),
  },
  {
    path: '/settings', name: 'settings', component: () => import('@/pages/settings/ui/SettingsView.vue'),
  },
  {
    path: '/reset', name: 'reset', component: () => import('@/pages/reset/ui/ResetPasswordView.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: routes,
})

export default router
