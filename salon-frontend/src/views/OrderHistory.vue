<template>
  <div class="order-history-page">
    <Breadcrumb :items="['Products', 'Order History']" />
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">Order History</h2>
                <div class="d-flex gap-2">
                  <div class="input-group">
                    <span class="input-group-text bg-white">
                      <i class="bi bi-search"></i>
                    </span>
                    <input 
                      type="text" 
                      class="form-control" 
                      placeholder="Search orders..."
                      v-model="searchQuery"
                    >
                  </div>
                  <select class="form-select" v-model="statusFilter">
  <option value="">All Status</option>
  <option value="pending">Pending</option>
  <option value="processing">Processing</option>
  <option value="completed">Completed</option>
  <option value="cancelled">Cancelled</option>
</select>
                </div>
              </div>

              <!-- Loading Spinner -->
              <div v-if="isLoading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>

              <!-- Orders Table -->
              <div v-else>
                <div class="table-responsive" v-if="orders.length > 0">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders" :key="order.id">
                        <td>
                          <div class="fw-bold">{{ order.order_number }}</div>
                          <small class="text-muted">{{ order.order_items.length }} items</small>
                        </td>
                        <td>
  <div>{{ formatDate(order.created_at) }}</div>
  <small class="text-muted">{{ formatTime(order.created_at) }}</small>
</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <img 
                              :src="$getImageUrl(order.order_items[0].product.images[0])" 
                              :alt="order.order_items[0].product.images[0]"
                              class="me-2"
                              style="width: 40px; height: 40px; object-fit: cover;"
                            >
                            <div>
                              <div class="fw-bold">{{ order.order_items[0].product.name }}</div>
                              <small class="text-muted">
                                {{ order.order_items.length > 1 ? `+${order.order_items.length - 1} more items` : '' }}
                              </small>
                            </div>
                          </div>
                        </td>
                        <td>₹{{ order.total }}</td>
                        <td>
                          <span :class="['badge', getStatusClass(order.status)]">
                            {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
                          </span>
                        </td>
                        <td>
                          <router-link 
                            :to="'/order-status/' + order.id"
                            class="btn btn-sm btn-outline-primary"
                          >
                            View Details
                          </router-link>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-5">
                  <i class="bi bi-bag-x display-1 text-muted mb-3"></i>
                  <h3 class="h5 mb-3">No orders found</h3>
                  <p class="text-muted mb-4">Start shopping to create your first order</p>
                  <router-link to="/products" class="btn btn-primary">
                    Browse Products
                  </router-link>
                </div>

                <!-- Pagination -->
                <nav v-if="totalPages > 1" class="mt-4">
                  <ul class="pagination justify-content-center">
                    <li 
                      v-for="page in paginationRange" 
                      :key="page" 
                      class="page-item"
                      :class="{ active: currentPage === page }"
                    >
                      <button 
                        class="page-link" 
                        @click="changePage(page)"
                        :disabled="currentPage === page"
                      >
                        {{ page }}
                      </button>
                    </li>
                  </ul>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'
import _ from 'lodash'

export default {
  name: 'OrderHistory',
  components: {
    Breadcrumb
  },
  data() {
    return {
      orders: [],
      searchQuery: '',
      statusFilter: '',
      currentPage: 1,
      totalPages: 1,
      perPage: 10,
      isLoading: false,
    }
  },
  created() {
    this.debouncedFetchOrders = _.debounce(this.fetchOrders, 500)
    this.fetchOrders()
  },
  watch: {
    searchQuery() {
      this.currentPage = 1
      this.debouncedFetchOrders()
    },
    statusFilter() {
      this.currentPage = 1
      this.fetchOrders()
    }
  },
  computed: {
    paginationRange() {
      const range = []
      for (let i = 1; i <= this.totalPages; i++) {
        range.push(i)
      }
      return range
    }
  },
  methods: {
    formatDate(datetime) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' }
    return new Date(datetime).toLocaleDateString(undefined, options)
  },
  formatTime(datetime) {
    const options = { hour: '2-digit', minute: '2-digit' }
    return new Date(datetime).toLocaleTimeString(undefined, options)
  },
    fetchOrders() {
      this.isLoading = true
      axios.get('/orders', {
        params: {
          search: this.searchQuery,
          status: this.statusFilter,
          page: this.currentPage,
        }
      }).then(response => {
        this.orders = response.data.data
        this.totalPages = response.data.last_page
      }).finally(() => {
        this.isLoading = false
      })
    },
    getStatusClass(status) {
  return {
    'bg-secondary': status === 'pending',
    'bg-warning': status === 'processing',
    'bg-success': status === 'completed',
    'bg-danger': status === 'cancelled'
  }
},
    changePage(page) {
      if (page !== this.currentPage) {
        this.currentPage = page
        this.fetchOrders()
      }
    }
  },

}
</script>

<style scoped>
.order-history-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
}

.form-control:focus,
.form-select:focus {
  border-color: #dee2e6;
  box-shadow: none;
}

.table th {
  font-weight: 600;
  color: #495057;
}

.table td {
  vertical-align: middle;
}

.badge {
  padding: 0.5em 0.75em;
}
</style> 