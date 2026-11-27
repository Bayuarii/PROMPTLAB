import './style.css'

import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { useAuthStore } from './stores/auth'


import App from './App.vue'
import router from './router'

const app = createApp(App)
app.use(createPinia())
app.use(router)

const auth = useAuthStore()
app.mount('#app')

if (auth.token) {
    auth.fetchUser()
}

document.documentElement.style.scrollBehavior = 'smooth'
