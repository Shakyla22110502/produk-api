import { createApp } from 'vue'
import App from './app.vue'
import router from '../router'
import { createPinia } from 'pinia'

// Import VueLazyLoad
import VueLazyLoad from 'vue3-lazyload'

// Import Font Awesome
import "@fortawesome/fontawesome-free/css/all.min.css";

// Import Toastification
import Toast from 'vue-toastification'
import 'vue-toastification/dist/index.css'

// Konfigurasi opsi Toast
const toastOptions = {
  position: 'top-right',
  timeout: 3000,
  closeOnClick: true,
  pauseOnFocusLoss: true,
  pauseOnHover: true,
  draggable: true,
  draggablePercent: 0.6,
  showCloseButtonOnHover: false,
  hideProgressBar: false,
  closeButton: 'button',
  icon: true,
  rtl: false,
}

const app = createApp(App)
const pinia = createPinia()

// Pasang router
app.use(router)
// Pasang pinia
app.use(pinia)
// Pasang Toast
app.use(Toast, toastOptions)

// Pasang VueLazyLoad 
app.use(VueLazyLoad, {
  loading: '/loading.gif', 
  error: '/error.png',     
})

// Mount aplikasi ke DOM
app.mount('#app')
