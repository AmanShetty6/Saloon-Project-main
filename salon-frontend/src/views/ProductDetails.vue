<template>
  <div class="product-details-page">
    <div class="container mt-5 pt-5">
      <Breadcrumb :items="['Products', product?.name || 'Loading...']" />

      <div v-if="loading" class="text-center my-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>

      <div v-else class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <!-- Main Image -->
              <div class="main-image">
                <img :src="$getImageUrl(selectedImage) || $getImageUrl(product.images[0])" class="img-fluid"
                  :alt="product.name" />
              </div>

              <!-- Thumbnail Gallery -->
              <div class="thumbnail-gallery p-3">
                <div class="row g-2">
                  <div v-for="(image, index) in product.images" :key="index" class="col-3">
                    <div class="thumbnail-item" :class="{ active: selectedImage === image }"
                      @click="selectedImage = image">
                      <img :src="$getImageUrl(image)" class="img-fluid" :alt="product.name" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h1 class="h2 mb-3">{{ product.name }}</h1>

              <!-- Price -->
              <div class="mb-4">
                <template v-if="product.discounted_price > 0">
                  <span class="h3 text-primary">₹{{ product.discounted_price }}</span>
                  <span v-if="product.actual_price && product.actual_price > product.discounted_price"
                    class="text-muted text-decoration-line-through ms-2">
                    ₹{{ product.actual_price }}
                  </span>
                </template>
                <template v-else>
                  <span class="h3 text-primary">₹{{ product.actual_price }}</span>
                </template>
              </div>

              <!-- Description -->
              <div class="mb-4">
                <h5 class="mb-2">Description</h5>
                <p class="text-muted">{{ product.description }}</p>
              </div>

              <!-- Features -->
              <div v-if="product.features?.length" class="mb-4">
                <h5 class="mb-2">Features</h5>
                <ul class="list-unstyled">
                  <li v-for="(feature, index) in product.features" :key="index" class="mb-2">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    {{ feature.point }}
                  </li>
                </ul>
              </div>

              <!-- Quantity Selector -->
              <div class="mb-4">
                <h5 class="mb-2">Quantity</h5>
                <div class="d-flex align-items-center">
                  <button class="btn btn-outline-secondary" @click="quantity = Math.max(1, quantity - 1)">
                    <i class="bi bi-dash"></i>
                  </button>
                  <input type="number" class="form-control mx-2 text-center" v-model="quantity"
                    :max="product.available_quantity" min="1" style="width: 80px" />
                  <button class="btn btn-outline-secondary"
                    @click="quantity = Math.min(product.available_quantity, quantity + 1)">
                    <i class="bi bi-plus"></i>
                  </button>
                </div>
                <small class="text-muted">{{ product.available_quantity }} items available</small>
              </div>

              <!-- Add to Cart -->
              <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg" @click="addToCart" :disabled="cartLoading">
                  <span v-if="cartLoading" class="spinner-border spinner-border-sm me-2"></span>
                  Add to Cart
                </button>
                <!-- <button class="btn btn-outline-primary btn-lg" @click="buyNow">
                  Buy Now
                </button> -->
              </div>

              <!-- Additional Info -->
              <div class="mt-4 pt-4 border-top">
                <div class="row g-3">
                  <div class="col-6">
                    <div class="d-flex align-items-center">
                      <i class="bi bi-truck text-primary me-2"></i>
                      <span>Free Shipping</span>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="d-flex align-items-center">
                      <i class="bi bi-shield-check text-primary me-2"></i>
                      <span>Secure Payment</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Related Products (Optional) -->
      <div class="mt-5">
        <h4 class="mb-4">Related Products</h4>
        <div v-if="loading" class="text-center my-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>

        <div v-if="relatedProducts.length" class="row">
          <div class="col-md-4 mb-4" v-for="related in relatedProducts" :key="related.id">
            <div class="card h-100 shadow-sm hover-pointer" @click="navigateToProduct(related.id)">
              <img :src="$getImageUrl(related.images[0])" class="card-img-top" :alt="related.name" />
              <div class="card-body">
                <h5 class="card-title mb-1">{{ related.name }}</h5>
                <div class="mb-2">
                  <template v-if="related.discounted_price > 0">
                    <div class="text-primary h5 mb-0">₹{{ related.discounted_price }}</div>
                    <small v-if="related.actual_price > related.discounted_price"
                      class="text-muted text-decoration-line-through">
                      ₹{{ related.actual_price }}
                    </small>
                  </template>
                  <template v-else>
                    <div class="text-primary h5 mb-0">₹{{ related.actual_price }}</div>
                  </template>
                </div>
              </div>
            </div>
          </div>

          <div v-if="!loading && relatedProducts.length <= 0" class="text-center text-muted py-5">
            No related products found.
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'
import emitter from '../event-bus'

export default {
  name: 'ProductDetails',
  components: {
    Breadcrumb
  },
  data() {
    return {
      product: {},
      selectedImage: null,
      quantity: 1,
      loading: true,
      cartLoading: false,
      relatedProducts: [],
    }
  },
  mounted() {
    this.fetchProduct()
  },
  methods: {
    resetProductState() {
      this.product = {};
      this.selectedImage = null;
      this.quantity = 1;
      this.loading = true;
      this.cartLoading = false;
      this.relatedProducts = [];
    },
    async fetchProduct() {
      this.resetProductState();
      this.loading = true
      try {
        const productId = this.$route.params.id
        const response = await axios.get(`/products/${productId}`)
        this.product = response.data.product;
        this.relatedProducts = response.data.relatedProducts;
        this.selectedImage = this.product.images[0];
      } catch (error) {
        console.error('Error fetching product:', error)
      } finally {
        this.loading = false
      }
    },
    navigateToProduct(id) {
      // Only navigate if it's not the current product
      if (id !== this.product.id) {
        this.$router.push({ name: 'product-details', params: { id } }).then(() => {

          this.fetchProduct(); // Re-fetch product when route param changes
        });
      }
    },
    async addToCart() {
      this.cartLoading = true
      try {
        await axios.post('/cart', {
          product_id: this.product.id,
          quantity: this.quantity,
          customer : localStorage.getItem('user'),
        })
        this.$router.push('/cart');
        emitter.emit('cart');
        
      } catch (error) {
        console.error('Add to cart failed:', error)
      } finally {
        this.cartLoading = false
      }
    },
    buyNow() {
      // Could add logic to directly go to checkout
      this.$router.push('/checkout')
    }
  }
}
</script>


<style scoped>
.product-details-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.main-image {
  height: 500px;
  overflow: hidden;
  object-fit: cover;
}

.main-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.thumbnail-item {
  cursor: pointer;
  border: 2px solid transparent;
  border-radius: 8px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.thumbnail-item:hover {
  border-color: #dee2e6;
}

.thumbnail-item.active {
  border-color: #0d6efd;
}

.thumbnail-item img {
  width: 100%;
  height: 80px;
  object-fit: cover;
}

.card {
  border: none;
}

.form-control:focus {
  border-color: #dee2e6;
  box-shadow: none;
}

.btn-outline-secondary {
  width: 40px;
  height: 40px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>