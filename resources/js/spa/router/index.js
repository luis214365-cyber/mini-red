import { createRouter, createWebHistory } from 'vue-router'
import DefaultLayout from '../layouts/DefaultLayout.vue'
import FeedPage from '../pages/FeedPage.vue'
import PostPage from '../pages/PostPage.vue'
import ProfilePage from '../pages/ProfilePage.vue'
import NotFoundPage from '../pages/NotFoundPage.vue'

const meta = { layout: DefaultLayout }

const routes = [
  { path: '/', name: 'feed', component: FeedPage, meta },
  { path: '/posts/:id', name: 'post', component: PostPage, meta },
  { path: '/users/:id', name: 'profile', component: ProfilePage, meta },
  // Siempre al final: atrapa lo que no coincidió.
  { path: '/:pathMatch(.*)*', name: 'notFound', component: NotFoundPage, meta },
]

export default createRouter({
  history: createWebHistory('/app'),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})
