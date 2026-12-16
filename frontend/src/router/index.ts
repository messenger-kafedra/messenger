import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    redirect: '/register',
  },
  {
    path: '/register', name: 'register', component: () => import('@/views/RegisterView.vue'),
  },
  {
    path: '/login', name: 'login', component: () => import('@/views/LoginView.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: routes,
})

export default router
