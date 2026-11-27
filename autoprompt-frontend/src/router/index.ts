import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import AppLayout from '@/components/layout/AppLayout.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@/views/public/LandingView.vue')
    },
    {
      path: '/login',
      component: () => import('@/views/auth/LoginView.vue'),
    },
    {
      path: '/register',
      component: () => import('@/views/auth/RegisterView.vue')
    },
    {
      path: '/forgot-password',
      component: () => import('@/views/auth/ForgotPasswordView.vue')
    },
    {
      path: '/app',
      component: AppLayout,
      meta: { requireAuth: true},
      children: [
        {
          path: '',
          component: () => import('@/views/dashboard/HomeView.vue')
        },
        {
          path: 'prompts',
          component: () => import('@/views/dashboard/PromptListView.vue')
        },
        {
          path: 'create',
          component: () => import('@/views/dashboard/CreatePromptView.vue')
        },
        {
          path: 'account',
          component: () => import ('@/views/dashboard/AccountView.vue')
        },
        {
          path: 'prompts/:id/edit',
          name: 'edit-prompt',
          component: () => import('@/views/dashboard/EditPromptView.vue')
        }
      ]
    },
  ],
})

router.beforeEach((to, fromJSON, next) => {
  const auth = useAuthStore()

  if (to.meta.requireAuth && !auth.token){
    next('/login')
  } else {
    next()
  }
})

export default router
