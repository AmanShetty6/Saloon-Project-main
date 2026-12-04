import { createRouter, createWebHistory } from 'vue-router'

// Layouts
import PublicLayout from '../components/PublicLayout.vue'
import Home from '../views/Home.vue'
import Services from '../views/Services.vue'
import ServiceDetails from '../views/ServiceDetails.vue'
import Gallery from '../views/Gallery.vue'
import Team from '../views/Team.vue'
import TeamMemberDetail from '../views/TeamMemberDetail.vue'
import Booking from '../views/Booking.vue'
import Status from '../views/AppointmentStatus.vue'
import Invoice from '../views/Invoice.vue'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'
import Products from '../views/Products.vue'
import ProductDetails from '../views/ProductDetails.vue'
import Cart from '../views/Cart.vue'
import Checkout from '../views/Checkout.vue'
import ProductStatus from '../views/ProductStatus.vue'
import OrderHistory from '../views/OrderHistory.vue'
import Contact from '../views/Contact.vue'
import ForgotPassword from '@/views/ForgotPassword.vue'

const routes = [
  {
    path: '/',
    component: PublicLayout,
    children: [
      { path: '', name: 'Home', component: Home },
      { path: 'services', name: 'Services', component: Services },
      { path: 'services/:id', name: 'ServiceDetails', component: ServiceDetails },
      { path: 'gallery', name: 'Gallery', component: Gallery },
      { path: 'team', name: 'Team', component: Team },
      { path: 'team/:id', name: 'TeamMemberDetail', component: TeamMemberDetail },
      { path: 'book', name: 'Booking', component: Booking, meta: { requiresAuth: true } },
      { path: 'status', name: 'Status', component: Status, meta: { requiresAuth: true } },
      { path: 'invoice', name: 'Invoice', component: Invoice, meta: { requiresAuth: true } },
      { path: 'orders', name: 'OrderHistory', component: OrderHistory, meta: { requiresAuth: true } },
      { path: '/checkout/:cart_id', name: 'Checkout', component: Checkout, meta: { requiresAuth: true } },
      { path: 'login', name: 'Login', component: Login },
      { path: 'register', name: 'Register', component: Register },
      { path: 'products', name: 'Products', component: Products },
      { path: 'products/:id', name: 'product-details', component: ProductDetails },
      { path: 'cart', name: 'Cart', component: Cart },
      { path: 'order-status/:id', name: 'ProductStatus', component: ProductStatus },
      { path: 'contact', name: 'Contact', component: Contact },
      { path: 'forgot-password', name: 'ForgotPassword', component: ForgotPassword }
    ]
  },
]


const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    // Always scroll to top
    return { top: 0 }
  }
});
router.beforeEach((to, from, next) => {
  const isAuthenticated = !!localStorage.getItem('auth_token');

  if (to.meta.requiresAuth && !isAuthenticated) {
    return next({ name: 'Login', query: { redirect: to.fullPath } });
  }

  next();
});

router.beforeEach((to, from, next) => {
  const isAuthenticated = !!localStorage.getItem('auth_token'); // or use your auth logic

  if (to.meta.requiresAuth && !isAuthenticated) {
    // Redirect unauthenticated user to login
    next({ name: 'Login' });
  } else if ((to.name === 'Login' || to.name === 'Register') && isAuthenticated) {
    // Redirect logged-in user away from login/register
    next({ name: 'Home' }); // or your desired default page like 'Dashboard'
  } else {
    // Proceed normally
    next();
  }
});

export default router
