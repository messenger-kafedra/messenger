import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './app/App.vue'
import router from './app/router'
import './app/styles/main.scss'

const app = createApp(App)

app.use(createPinia()).use(router).mount('#app')