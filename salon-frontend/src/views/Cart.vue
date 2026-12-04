<template>
  <div class="cart-page">
    <div class="container mt-5 pt-5">
      <Breadcrumb :items="['Products', 'Shopping Cart']" />

      <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <h2 class="h4 mb-4">Shopping Cart</h2>
              <div v-if="loading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>

              <!-- Cart Items List -->
              <div v-else-if="cartItems.length > 0">
                <div v-for="item in cartItems" :key="item.id" class="cart-item mb-4 pb-4 border-bottom">
                  <div class="row">
                    <!-- Product Image -->
                    <div class="col-3">
                      <img :src="$getImageUrl(item.image[0])" class="img-fluid rounded" :alt="item.name">
                    </div>

                    <!-- Product Details -->
                    <div class="col-9">
                      <div class="d-flex justify-content-between">
                        <div>
                          <h5 class="mb-1">{{ item.name }}</h5>
                          <p class="text-muted mb-2">{{ item.description }}</p>
                          <div class="d-flex align-items-center">
                            <div class="quantity-controls me-3">
                              <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item, -1)">
                                <i class="bi bi-dash"></i>
                              </button>
                              <span class="mx-2">{{ item.quantity }}</span>
                              <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item, 1)">
                                <i class="bi bi-plus"></i>
                              </button>
                            </div>
                            <button class="btn btn-sm btn-link text-danger" @click="removeItem(item)">
                              <i class="bi bi-trash"></i> Remove
                            </button>
                          </div>
                        </div>
                        <div class="text-end">
                          <div class="h5 mb-0">₹{{ (item.price * item.quantity) }}</div>
                          <small class="text-muted">₹{{ item.price }} each</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Empty Cart -->
              <div v-else class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
                <h3 class="h5 mb-3">Your cart is empty</h3>
                <p class="text-muted mb-4">Add some products to your cart and they will appear here</p>
                <router-link to="/products" class="btn btn-primary">
                  Continue Shopping
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h3 class="h5 mb-4">Order Summary</h3>

              <!-- Summary Items -->
              <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal</span>
                  <span>₹{{ cart.subtotal }}</span>
                </div>
                <div v-if="currentPromoCode" class="d-flex justify-content-between mb-2">
                  <span>Promocode Discount</span>
                  <span>₹{{ cart.promocode_discount }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Shipping</span>
                  <span>Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                  <strong>Total</strong>
                  <strong>₹{{ cart.total }}</strong>
                </div>
              </div>

              <!-- Promo Code -->
              <div class="mb-4">
                <div v-if="currentPromoCode"
                  class="alert alert-success d-flex justify-content-between align-items-center">
                  <div>
                    Promo code "<strong>{{ currentPromoCode }}</strong>" applied.
                  </div>
                  <button class="btn btn-sm btn-outline-danger" @click="removePromoCode">
                    Remove
                  </button>
                </div>
                <div v-else class="input-group">
                  <input type="text" class="form-control" placeholder="Enter promo code" v-model="promoCode">
                  <button class="btn btn-outline-primary" @click="applyPromoCode">
                    Apply
                  </button>
                </div>
              </div>

              <!-- Checkout Button -->
              <button class="btn btn-primary w-100" @click="proceedToCheckout" :disabled="cartItems.length === 0">
                Proceed to Checkout
              </button>

              <!-- Payment Methods -->
              <div class="mt-4">
                <h6 class="mb-3">Secure Payment</h6>
                <div class="d-flex gap-2">
                  <i class="bi bi-credit-card fs-4"></i>
                  <i class="bi bi-paypal fs-4"></i>
                  <i class="bi bi-google-pay fs-4"></i>
                  <i class="bi bi-apple-pay fs-4"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showErrorModal" class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">Error</h5>
            <button type="button" class="btn-close" @click="closeErrorModal"></button>
          </div>
          <div class="modal-body">
            <p>{{ errorMessage }}</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeErrorModal">Close</button>
          </div>
        </div>
      </div>
    </div>

  </div>

</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'

export default {
  name: 'Cart',
  components: {
    Breadcrumb
  },
  data() {
    return {
      cartItems: [],
      cart : [],
      loading: false,
      showErrorModal: false,
      errorMessage: '',
      promoCode: '',
      currentPromoCode: null,
    }
  },
  computed: {
    subtotal() {
      return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0)
    },
    total() {
      return this.cartItems.reduce((sum, item) => {
        const price = item.discounted_price > 0 ? item.discounted_price : item.actual_price;
        return sum + (price * item.quantity);
      }, 0).toFixed(2);
    }
  },
  created() {
    this.fetchCart()
  },
  methods: {
    async fetchCart() {
      this.loading = true;
      try {
        const response = await axios.get('/cart');
        this.cartItems = response.data.cartItems;
        this.cart = response.data;
        this.currentPromoCode = response.data.promo_code || null;
      } catch (error) {
        console.error('Error fetching cart:', error);
      } finally {
        this.loading = false;
      }
    },
    async updateQuantity(item, change) {
      this.showErrorModal = false;
    const newQuantity = item.quantity + change;
    if (newQuantity > 0) {
      try {
        await axios.put(`/cart/${item.id}`, { quantity: newQuantity });
        this.fetchCart();
      } catch (error) {
        this.showModalError(error.response?.data?.message || 'Error updating quantity.');
      }
    }
  },
  async removeItem(item) {
    this.showErrorModal = false;
    try {
      await axios.delete(`/cart/${item.id}`);
      this.fetchCart();
    } catch (error) {
      this.showModalError(error.response?.data?.message || 'Error removing item.');
    }
  },
    async applyPromoCode() {
      this.showErrorModal = false;
      try {
        const response = await axios.post('/cart/apply-promo', {
          code: this.promoCode,
          cart_id : this.cart.cart_id
        });
        this.currentPromoCode = this.promoCode; // Save the applied code
        this.promoCode = ''; // Clear input
        this.fetchCart();
      } catch (error) {
        this.showModalError(error.response?.data?.message || 'Invalid promo code.');
      }
    },
    async removePromoCode() {
      this.showErrorModal = false;
      try {
        await axios.get(`/cart/remove-promo/${this.cart.cart_id}`);
        this.currentPromoCode = null;
        this.fetchCart();
      } catch (error) {
        this.showModalError(error.response?.data?.message || 'Failed to remove promo code.');
      }
    },
  showModalError(message) {
    this.errorMessage = message;
    this.showErrorModal = true;
  },
  closeErrorModal() {
    this.showErrorModal = false;
    this.errorMessage = '';
  },

    proceedToCheckout() {
      const cartId = this.cart.cart_id; // Make sure `this.cart.id` exists
      this.$router.push({ path: `/checkout/${this.cart.cart_id}` });
    }
  }
}
</script>

<style scoped>
.cart-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.cart-item img {
  width: 100%;
  height: 120px;
  object-fit: cover;
}

.quantity-controls button {
  width: 30px;
  height: 30px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-outline-secondary {
  border-color: #dee2e6;
}

.btn-outline-secondary:hover {
  background-color: #f8f9fa;
}

.card {
  border: none;
}
</style> 