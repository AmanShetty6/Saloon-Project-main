import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import Antd from 'ant-design-vue'
import axios from 'axios'
// import * as bootstrap from 'bootstrap'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import './assets/main.css'

// Create Axios instance
const axiosInstance = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})

// ✅ Interceptor to add Bearer token from localStorage
axiosInstance.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => Promise.reject(error)
)

// Make Axios instance globally available
window.axios = axiosInstance
// window.bootstrap = bootstrap

const app = createApp(App)

app.use(Antd)
app.use(router)

app.config.globalProperties.$getImageUrl = (imagePath) => {
  const imageBaseUrl = import.meta.env.VITE_IMAGE_BASE_URL
  return imagePath ? imageBaseUrl + imagePath : 'https://via.placeholder.com/150'
}

app.mount('#app')
