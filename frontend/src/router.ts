import { createRouter, createWebHistory } from 'vue-router'
import { isLoggedIn } from '@/auth'
import LoginView from '@/views/LoginView.vue'
import ProductsView from '@/views/ProductsView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'products', component: ProductsView, meta: { requiresAuth: true } },
    { path: '/login', name: 'login', component: LoginView },
  ],
})

router.beforeEach((to) => {
  if (to.meta.requiresAuth && !isLoggedIn()) {
    return '/login'
  }
  if (to.name === 'login' && isLoggedIn()) {
    return '/'
  }
})

export default router
