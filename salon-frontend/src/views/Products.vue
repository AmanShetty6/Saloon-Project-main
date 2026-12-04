<template>
  <div class="products-page">
    <Breadcrumb :items="['Home', 'Products']" />
    <div class="container mt-5 pt-5">
      <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary mb-3">Our Products</h1>
        <p class="lead text-muted">Discover our collection of premium salon products</p>
      </div>

      <div class="row">
        <!-- Filters -->
        <div class="col-lg-3 mb-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-4">Filters</h5>

              <!-- Search -->
              <div class="mb-4">
                <label class="form-label">Search</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-search"></i></span>
                  <input type="text" class="form-control" v-model="filters.search" placeholder="Search products...">
                </div>
              </div>

              <!-- Categories -->
              <div class="mb-4">
                <label class="form-label">Categories</label>
                <div v-if="categories.length">
                  <div class="form-check" v-for="cat in categories" :key="cat.id">
                    <input class="form-check-input" type="checkbox" :id="'cat-' + cat.id" :value="cat.id"
                      v-model="filters.categories">
                    <label class="form-check-label" :for="'cat-' + cat.id">{{ cat.name }}</label>
                  </div>
                </div>
              </div>

              <!-- Price Range -->
              <div class="mb-4">
                <label class="form-label">Price Range</label>
                <div class="d-flex gap-2">
                  <input type="number" class="form-control" v-model="filters.min_price" placeholder="Min">
                  <input type="number" class="form-control" v-model="filters.max_price" placeholder="Max">
                </div>
              </div>

              <!-- Sort By -->
              <div class="mb-4">
                <label class="form-label">Sort By</label>
                <select class="form-select" v-model="filters.sort_by">
                  <option value="">Featured</option>
                  <option value="price-asc">Price: Low to High</option>
                  <option value="price-desc">Price: High to Low</option>
                </select>
              </div>

              <button class="btn btn-outline-primary w-100" @click="clearFilters">Clear Filters</button>
            </div>
          </div>
        </div>

        <!-- Product List -->
        <div class="col-lg-9">
          <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
          </div>

          <div v-else>
            <div v-if="products.data.length">
              <div class="row g-4">
                <div v-for="product in products.data" :key="product.id" class="col-md-6 col-lg-4">
                  <div class="card h-100 shadow-sm">
                    <img :src="$getImageUrl(product?.images[0])" class="card-img-top" :alt="product.name">
                    <div class="card-body">
                      <h5 class="card-title">{{ product.name }}</h5>
                      <p class="card-text text-muted">{{ truncateText(product.description, 100) }}</p>
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0" v-if="product.discounted_price > 0">₹{{ product.discounted_price }}</span>
                        <span class="h5 mb-0" v-if="product.discounted_price <=0">₹{{ product.actual_price }}</span>
                        <router-link :to="'/products/' + product.id" class="btn btn-primary">View</router-link>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Pagination -->
              <nav v-if="products.last_page > 1" class="mt-5">
                <ul class="pagination justify-content-center">
                  <li class="page-item" :class="{ disabled: !products.prev_page_url }">
                    <a class="page-link rounded-pill px-3" href="#"
                      @click.prevent="changePage(products.current_page - 1)">
                      <i class="bi bi-chevron-left"></i> Prev
                    </a>
                  </li>

                  <li v-for="page in products.last_page" :key="page" class="page-item"
                    :class="{ active: products.current_page === page }">
                    <a class="page-link rounded-pill mx-1" href="#" @click.prevent="changePage(page)">
                      {{ page }}
                    </a>
                  </li>

                  <li class="page-item" :class="{ disabled: !products.next_page_url }">
                    <a class="page-link rounded-pill px-3" href="#"
                      @click.prevent="changePage(products.current_page + 1)">
                      Next <i class="bi bi-chevron-right"></i>
                    </a>
                  </li>
                </ul>
              </nav>
            </div>

            <!-- Show if no products -->
            <div v-else class="text-center py-5">
              <h4 class="text-muted">No products found</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import debounce from 'lodash/debounce'
import Breadcrumb from '../components/Breadcrumb.vue'

export default {
  name: 'Products',
  components: { Breadcrumb },
  data() {
    return {
      filters: {
        search: '',
        categories: [],
        min_price: '',
        max_price: '',
        sort_by: '',
        page: 1
      },
      products: { data: [], last_page: 1, current_page: 1 },
      categories: [],
      loading: false
    }
  },
  watch: {
    'filters.search': debounce(function () {
      this.filters.page = 1
      this.fetchProducts()
    }, 500),
    'filters.categories': 'fetchProducts',
    'filters.min_price': 'fetchProducts',
    'filters.max_price': 'fetchProducts',
    'filters.sort_by': 'fetchProducts'
  },
  methods: {
    async fetchProducts() {
      this.loading = true
      try {
        const response = await axios.get('/products', { params: this.filters })
        this.products = response.data
      } catch (error) {
        console.error('Failed to fetch products:', error)
      } finally {
        this.loading = false
      }
    },
    truncateText(text, length) {
      if (!text) return '';
      return text.length > length ? text.substring(0, length) + '...' : text;
    },
    async fetchCategories() {
      try {
        const response = await axios.get('/product-categories')
        this.categories = response.data
      } catch (error) {
        console.error('Failed to fetch categories:', error)
      }
    },
    changePage(page) {
      if (page >= 1 && page <= this.products.last_page) {
        this.filters.page = page
        this.fetchProducts()
      }
    },
    clearFilters() {
      this.filters = {
        search: '',
        categories: [],
        min_price: '',
        max_price: '',
        sort_by: '',
        page: 1
      }
      this.fetchProducts()
    }
  },
  mounted() {
    this.fetchCategories()
    this.fetchProducts()
  }
}
</script>
<style scoped>
.spinner-border {
  width: 3rem;
  height: 3rem;
}

.products-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
  transition: transform 0.2s;
}

.card:hover {
  transform: translateY(-5px);
}

.pagination .page-link {
  color: #0d6efd;
  border: 1px solid #dee2e6;
  background-color: #fff;
  transition: background-color 0.2s, color 0.2s;
}

.pagination .page-link:hover {
  background-color: #e9f3ff;
}

.pagination .page-item.active .page-link {
  background-color: #0d6efd;
  border-color: #0d6efd;
  color: white;
}

.pagination .page-item.disabled .page-link {
  color: #adb5bd;
  background-color: #f8f9fa;
  border-color: #dee2e6;
  pointer-events: none;
}

.card-img-top {
  height: 300px;
  object-fit: cover;
}

.form-check {
  margin-bottom: 0.5rem;
}

.form-control:focus,
.form-select:focus {
  border-color: #dee2e6;
  box-shadow: none;
}

.input-group:focus-within {
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>