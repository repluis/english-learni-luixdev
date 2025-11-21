import { createRouter, createWebHistory } from 'vue-router';
import Home from '../pages/Home.vue';
import BeginnerLevelIndex from '../pages/BeginnerLevel/index.vue';
import VowelGamePage from '../pages/BeginnerLevel/VowelGamePage.vue';
import AlphabetGamePage from '../pages/BeginnerLevel/AlphabetGamePage.vue';

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home,
    meta: { title: 'English Learning - Home' }
  },
  {
    path: '/beginner',
    name: 'BeginnerLevel',
    component: BeginnerLevelIndex,
    meta: { title: 'English Learning - Beginner Level' }
  },
  {
    path: '/beginner/vowel-game',
    name: 'VowelGame',
    component: VowelGamePage,
    meta: { title: 'English Learning - Vowel Pronunciation Game' }
  },
  {
    path: '/beginner/alphabet-game',
    name: 'AlphabetGame',
    component: AlphabetGamePage,
    meta: { title: 'English Learning - Alphabet Pronunciation Game' }
  },
  {
    path: '/vowel-game',
    name: 'VowelGameAlias',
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

