<template>
  <section class="featured-products py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="h3 mb-3">Featured Products</h2>
        <p class="text-muted">Discover our most popular beauty products</p>
      </div>
      <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      </div>
      <div v-else class="row g-4">
        <div class="col-md-4" v-for="product in products" :key="product.id">
          <div class="card border-0 shadow-sm h-100">
            <div class="position-relative">
              <img :src="$getImageUrl(product.images[0])" :alt="product.name" class="card-img-top">
              <div v-if="product.discounted_price > 0" class="position-absolute top-0 end-0 m-2">
                <span v-if="product.discounted_price > 0" class="badge bg-danger">{{ product.discount_percent }}%</span>
              </div>
            </div>
            <div class="card-body">
              <h5 class="card-title">{{ product.name }}</h5>
              <p class="card-text text-muted small">{{ product.description }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <span class="h5 mb-0">₹{{ product.discounted_price > 0 ? product.discounted_price : product.actual_price }}</span>
                  <span v-if="product.discounted_price > 0" class="text-muted text-decoration-line-through ms-2">
                    ₹{{ product.actual_price }}
                  </span>
                </div>
                <router-link :to="'/products/' + product.id" class="btn btn-outline-primary btn-sm">
                  View Details
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <router-link to="/products" class="btn btn-primary">
          View All Products
        </router-link>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'FeaturedProducts',
  data()
  {
    return { 
      products : [],
      loading : false,
      error : '',
    }
  },
  mounted()
  {
    this.fetchProducts();
  },
  methods : {
    async fetchProducts() {
      this.loading = true;
      this.error = null;

      try {
        const response = await axios.get('/featured-products');
        this.products = response.data.data;
      } catch (err) {
        this.error = 'Failed to load products';
      } finally {
        this.loading = false;
      }
    }
  }
}
</script>

<style scoped>
.featured-products {
  background-color: #f8f9fa;
}

.card {
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card-img-top {
  height: 400px;
  object-fit: cover;
}

.badge {
  font-size: 0.8rem;
  padding: 0.5em 0.75em;
}

.btn-outline-primary {
  color: var(--bs-primary);
  border-color: var(--bs-primary);
}

.btn-outline-primary:hover {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
  color: white;
}
</style> 