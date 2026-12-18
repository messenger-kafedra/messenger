import { createRouter, createWebHistory } from 'vue-router'
import { HomePage } from '@/pages/home'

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
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: routes,
})

export default router
