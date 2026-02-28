import { createRouter, createWebHistory } from '@ionic/vue-router';
import { RouteRecordRaw } from 'vue-router';
import TabsPage from '../views/TabsPage.vue'

const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    redirect: '/tabs/home'
  },
  {
    path: '/login',
    component: () => import('@/views/LoginPage.vue')
  },
  {
    path: '/tabs/',
    component: TabsPage,
    children: [
      {
        path: '',
        redirect: '/tabs/home'
      },
      {
        path: 'home',
        component: () => import('@/views/HomePage.vue')
      },
      {
        path: 'menu',
        component: () => import('@/views/MenuPage.vue')
      },
      {
        path: 'menu/:id',
        component: () => import('@/views/MenuDetailPage.vue')
      },
      {
        path: 'cart',
        component: () => import('@/views/CartPage.vue')
      },
      {
        path: 'profile',
        component: () => import('@/views/ProfilePage.vue')
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

router.beforeEach((to) => {
  const AUTH_KEY = 'mr_auth_v1';
  const isAuthed = !!localStorage.getItem(AUTH_KEY);

  if (to.path === '/' && !isAuthed) {
    return { path: '/login' };
  }

  if (!isAuthed && to.path !== '/login') {
    return { path: '/login', query: { redirect: to.fullPath } };
  }

  if (isAuthed && to.path === '/login') {
    return { path: '/tabs/home' };
  }
});

export default router
