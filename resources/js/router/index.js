import { createRouter, createWebHistory } from 'vue-router';
import Home from '../pages/Home.vue';
import Modules from '../pages/Modules.vue';
import VowelGamePage from '../pages/VowelGamePage.vue';

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home,
    meta: { title: 'English Learning - Inicio' }
  },
  {
    path: '/modules',
    name: 'Modules',
    component: Modules,
    meta: { title: 'English Learning - Módulos' }
  },
  {
    path: '/game/vowels',
    name: 'VowelGame',
    component: VowelGamePage,
    meta: { title: 'English Learning - Vowel Pronunciation Game' }
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to, from, next) => {
  document.title = to.meta.title || 'English Learning';
  next();
});

export default router;

