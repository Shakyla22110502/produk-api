import { createRouter, createWebHistory } from 'vue-router'

// Dynamic import (Lazy Load) views
const Home = () => import('@/views/Home.vue')
const Product = () => import('@/views/Product.vue')
const Login = () => import('@/views/Login.vue')
const Register = () => import('@/views/Register.vue')
const ProductForm = () => import('@/views/ProductForm.vue')

// Daftar route
const routes = [
  { path: '/', name: 'Home', component: Home },
  { 
    path: '/product', 
    name: 'Product', 
    component: Product,
    meta: { requiresAuth: true, role: 'admin' } 
  },
  { 
    path: '/product/create', 
    name: 'ProductCreate', 
    component: ProductForm,
    meta: { requiresAuth: true, role: 'admin' } 
  },
  { 
    path: '/product/edit/:id', 
    name: 'ProductEdit', 
    component: ProductForm, 
    props: true,
    meta: { requiresAuth: true, role: 'admin' } 
  },
  { path: '/login', name: 'Login', component: Login },
  { path: '/register', name: 'Register', component: Register }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Middleware sebelum pindah halaman
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')        
  const storedUser = localStorage.getItem('user')    

  let userRole = null
  if (storedUser) {
    try {
      userRole = JSON.parse(storedUser).role 
    } catch (e) {
      console.error('User data corrupt:', e)
    }
  }

  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if (to.meta.role && to.meta.role !== userRole) {
    alert('Anda tidak punya akses ke halaman ini!')
    next('/') 
  } else {
    next()
  }
})

export default router
