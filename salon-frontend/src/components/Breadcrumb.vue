<template>
  <nav aria-label="breadcrumb" class="breadcrumb-nav py-3 bg-light">
    <div class="container">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
          <router-link to="/" class="text-decoration-none">
            <i class="bi bi-house-door"></i> Home
          </router-link>
        </li>
        <li v-for="(item, index) in items" :key="index" class="breadcrumb-item" :class="{ 'active': index === items.length - 1 }">
          <router-link v-if="index !== items.length - 1" :to="getRoute(item)" class="text-decoration-none">
            {{ item }}
          </router-link>
          <span v-else>{{ item }}</span>
        </li>
      </ol>
    </div>
  </nav>
</template>

<script>
export default {
  name: 'Breadcrumb',
  props: {
    items: {
      type: Array,
      required: true
    }
  },
  methods: {
    getRoute(item) {
      // Convert item to route path
      const routeMap = {
        'Services': '/services',
        'Products': '/products',
        'Gallery': '/gallery',
        'Team': '/team',
        'Book Now': '/book',
        'Order History': '/orders',
        'Shopping Cart': '/cart',
        'Checkout': '/checkout',
        'Login': '/login',
        'Register': '/register',
        'Appointment Status': '/status',
        'Invoice': '/invoice',
        'Order Status': '/order-status'
      }
      return routeMap[item] || '/'
    }
  }
}
</script>

<style scoped>
.breadcrumb-nav {
  border-bottom: 1px solid #eee;
  margin-top: 76px; /* Height of the fixed header */
}

.breadcrumb {
  font-size: 0.9rem;
}

.breadcrumb-item a {
  color: #666;
  transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
  color: var(--bs-primary);
}

.breadcrumb-item.active {
  color: var(--bs-primary);
}

.bi-house-door {
  font-size: 0.9rem;
  margin-right: 0.25rem;
}

@media (max-width: 768px) {
  .breadcrumb-nav {
    margin-top: 66px; /* Adjusted for mobile header */
  }
}
</style> 