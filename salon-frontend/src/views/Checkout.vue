<template>
  <div class="checkout-page">
    <div class="container mt-5 pt-5">
      <Breadcrumb :items="['Products', 'Shopping Cart', 'Checkout']" />
      <div v-if="loading" class="text-center my-4">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>

      <div class="row" v-if="cartItems">
        <!-- Checkout Form -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <h2 class="h4 mb-4">Checkout</h2>

              <!-- Shipping Information -->
              <div class="mb-4">
                <h5 class="mb-3">Shipping Information</h5>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" v-model="shipping.firstName" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" v-model="shipping.lastName" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" v-model="shipping.email" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control" v-model="shipping.phone" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" v-model="shipping.address" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input type="text" class="form-control" v-model="shipping.city" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">State</label>
                    <input type="text" class="form-control" v-model="shipping.state" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">ZIP Code</label>
                    <input type="text" class="form-control" v-model="shipping.zipCode" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Country</label>
                    <input type="text" class="form-control" v-model="shipping.country" required>
                  </div>
                </div>
              </div>

              <!-- Payment Method -->
              <select class="form-select" v-model="paymentMethod" required>
                <option value="" disabled>Select payment method</option>
                <option value="card">Credit/Debit Card</option>
                <option value="cod">Cash on Delivery</option>
                <option value="razorpay">UPI (Razorpay)</option>
              </select>

              <div class="mb-4 mt-4" v-if="paymentMethod === 'razorpay'">
                <h5 class="text-primary">You will be redirected to Razorpay for UPI Payment.</h5>
              </div>

              <!-- Payment Information (Card) -->
              <div class="mb-4 mt-4" v-if="paymentMethod === 'card'">
                <h5 class="mb-3">Payment Information</h5>
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label">Card Number</label>
                    <input type="text" class="form-control" v-model="payment.cardNumber" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Expiry Date</label>
                    <input type="text" class="form-control" v-model="payment.expiryDate" placeholder="MM/YY" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">CVV</label>
                    <input type="text" class="form-control" v-model="payment.cvv" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Name on Card</label>
                    <input type="text" class="form-control" v-model="payment.cardName" required>
                  </div>
                </div>
              </div>

              <!-- COD Info -->
              <div class="mb-4 mt-4" v-if="paymentMethod === 'cod'">
                <h5 class="text-success">You have selected Cash on Delivery.</h5>
              </div>

              <!-- Order Notes -->
              <div class="mb-4 mt-3">
                <h5 class="mb-3">Order Notes</h5>
                <textarea class="form-control" rows="3" v-model="orderNotes"
                  placeholder="Any special instructions for your order?"></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h3 class="h5 mb-4">Order Summary</h3>
              

              <!-- Order Items -->
              <div v-if="cartItems!=null" class="mb-4">
                <div v-for="cart in cartItems?.items" :key="cart.id">
                  <div class="d-flex justify-content-between mb-2">
                    <div>
                      <h6 class="mb-0">{{ cart.product.name }}</h6>
                      <small class="text-muted">Qty: {{ cart.quantity }}</small>
                    </div>
                    <span>₹{{ (cart.price * cart.quantity).toFixed(2) }}</span>
                  </div>
                </div>
              </div>

              <!-- Summary -->
              <div class="mb-4" v-if="cartItems">
                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal</span>
                  <span>₹{{ cartItems.subtotal }}</span>
                </div>
                <div v-if="cartItems.promo_code_id" class="d-flex justify-content-between mb-2">
                  <span>Promo Code Discount</span>
                  <span>₹{{  cartItems.promo_code?.type === 'percentage'
        ? ((cartItems.subtotal * cartItems.promo_code?.value) / 100).toFixed(2)
        : cartItems.promo_code?.value }}</span>
                 
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Shipping</span>
                  <span>Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                  <strong>Total</strong>
                  <strong>₹{{ cartItems.total }}</strong>
                </div>
              </div>

              <!-- Place Order Button -->
              <button class="btn btn-primary w-100" @click="placeOrder" :disabled="loading">
                <span v-if="loadingButton && !loading" class="spinner-border spinner-border-sm me-2"></span>
                Place Order
              </button>

              <!-- Secure Payment -->
              <div class="mt-4 text-center">
                <small class="text-muted">
                  <i class="bi bi-shield-check me-1"></i>
                  Secure Payment
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div v-if="!loading && cartItems == null" class="text-center text-muted py-5">
          Products not found.
      </div>
    </div>
    <div v-if="showErrorModal" class="modal-backdrop">
      <div class="modal fade show d-block" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title">Error</h5>
            </div>
            <div class="modal-body">
              {{ errorMessage }}
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" @click="showErrorModal = false">
                Close
              </button>
            </div>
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
  name: 'Checkout',
  components: {
    Breadcrumb
  },
  data() {
    return {
      loading: false,
      loadingButton :false,
      paymentMethod: '',
      showErrorModal: false,
      errorMessages: '',

      shipping: {
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        address: '',
        city: '',
        state: '',
        zipCode: '',
        country: '',
      },

      payment: {
        cardNumber: '',
        expiryDate: '',
        cvv: '',
        cardName: '',
      },
      orderNotes: '',
      cartItems: null, // replace with your fetched cart data
    };
  },
  mounted() {
    const cartId = this.$route.params.cart_id;
    this.fetchCart(cartId);
  },

  computed: {
    subtotal() {
      return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0)
    },
  },
  methods: {
    async placeOrder() {
      this.errorMessage = '';
      this.showErrorModal = false;
      if (!this.shipping.firstName || !this.shipping.lastName || !this.shipping.phone || !this.shipping.address || !this.shipping.city || !this.shipping.state || !this.shipping.zipCode || !this.shipping.country) {
        this.errorMessage = 'Please fill all required shipping details.';
        this.showErrorModal = true;
        return; // Stop further execution
      }
      if (this.paymentMethod === 'razorpay' && !this.razorpayData) {
        this.initiateRazorpay();
        return; // ❌ Do not proceed until payment is done
      }

      this.loadingButton = true;
      const customer = JSON.parse(localStorage.getItem('user'));
      // console.log(customer);


      const payload = {
        customer_id: customer?.id,
        promo_code_id: this.cartItems.promo_code ? this.cartItems.promo_code.id : null,
        payment_method: this.paymentMethod,
        status: 'pending',
        first_name: this.shipping.firstName,
        last_name: this.shipping.lastName,
        phone: this.shipping.phone,
        email: this.shipping.email,
        address: this.shipping.address,
        city: this.shipping.city,
        state: this.shipping.state,
        zipcode: this.shipping.zipCode,
        country: this.shipping.country,
        order_notes: this.orderNotes,
        cart_id: this.cartItems.id,
        cart_items: this.cartItems.items,
        amount: this.cartItems.total,
      };

      // Append payment-specific fields
      if (this.paymentMethod === 'card') {
        payload.card_number = this.payment.cardNumber;
        payload.card_expiry = this.payment.expiryDate;
        payload.card_cvv = this.payment.cvv;
      } else if (this.paymentMethod === 'razorpay') {
        payload.razorpay_payment_id = this.razorpayData.payment_id;
        payload.razorpay_order_id = this.razorpayData.order_id;
        payload.razorpay_signature = this.razorpayData.signature;
      }


      try {
        const response = await axios.post('/store/orders', payload);
        alert('Order placed successfully!');
        this.$router.push('/orders');
        this.loadingButton = false;
        emitter.emit('cart');
        // Optionally redirect or clear cart
      } catch (error) {
        this.showErrorModal = true;
        // console.log(error)
        const errors = error.response?.data?.errors;
        console.log(Object.values(errors)[0][0])
        this.errorMessage = errors ? Object.values(errors)[0][0] || 'Something went wrong!' : 'Something went wrong!';
        console.log('error message ', this.errorMessage);
        this.loadingButton = false;
        // const modal = new bootstrap.Modal(document.getElementById('errorModal'));
        // modal.show();
      } finally {
        this.loadingButton = false;
      }
    },


    async initiateRazorpay() {
      this.loadingButton = true;

      const { data } = await axios.post('/create-razorpay-order', {
        amount: this.cartItems.total,
      });
      const razorpayKey = import.meta.env.VITE_RAZORPAY_KEY;

      const options = {
        key: razorpayKey,
        amount: this.cartItems.total * 100,
        currency: "INR",
        name: "My Shop",
        description: "Order Payment",
        order_id: data.order_id, // ✅ Needed to get signature and order_id in response
        handler: (response) => {
          this.razorpayData = {
            payment_id: response.razorpay_payment_id,
            order_id: response.razorpay_order_id,
            signature: response.razorpay_signature,
          };
          this.placeOrder(); // Place order after successful payment
        },
        prefill: {
          name: `${this.shipping.firstName} ${this.shipping.lastName}`,
          email: this.shipping.email,
          contact: this.shipping.phone,
        },
        theme: {
          color: "#3399cc",
        },
      };

      const rzp = new window.Razorpay(options);
      rzp.open();

      rzp.on("payment.failed", (response) => {
        alert("Payment failed: " + response.error.description);
        this.loadingButton = false;
      });
    },

    fetchCart(cartId) {
      this.loading = true;

      axios.get(`/cart/${cartId}`)
        .then(response => {
          this.cartItems = response.data.data || [];
          console.log(this.cartItems);

        })
        .catch(err => {
          console.error("Error fetching cart:", err.response?.data?.message || err.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },


  }
}
</script>

<style scoped>
.checkout-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
}

.form-control:focus {
  border-color: #dee2e6;
  box-shadow: none;
}
</style>