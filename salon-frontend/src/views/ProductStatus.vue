<template>
  <div class="product-status-page">
    <Breadcrumb :items="['Products', 'Order History', 'Order Status']" />
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
    <div v-else-if="Object.values(orderItems).length > 0" class="container mt-5 pt-5">
      <div class="row">
        <!-- Order Status -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <!-- Order Progress -->

              <!-- Order Details -->
              <div class="mb-4">
                <h5 class="mb-3">Order Details</h5>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="text-muted">Order Date</label>
                    <p class="mb-0">{{ formatDate(orderItems.created_at) }}</p>
                  </div>
                  <!-- <div class="col-md-6">
                    <label class="text-muted">Estimated Delivery</label>
                    <p class="mb-0">{{ orderItems.expected_delivery_date }}</p>
                  </div> -->
                  <!-- <div class="col-md-6">
                    <label class="text-muted">Payment Method</label>
                    <p class="mb-0">{{ orderItems.orderItems }}</p>
                  </div> -->
                  <div class="col-md-6">
                    <label class="text-muted">Order Status</label>
                    <p class="mb-0">
                      <span :class="['badge', statusClass]">{{
                        orderItems.status
                      }}</span>
                    </p>
                  </div>
                </div>
              </div>

              <!-- Shipping Information -->
              <div class="mb-4">
                <h5 class="mb-3">Shipping Information</h5>
                <div class="shipping-info">
                  <p class="mb-1">{{ fullName }}</p>
                  <p class="mb-1">{{ orderItems.address }}</p>
                  <p class="mb-1">
                    {{ orderItems.city }}, {{ orderItems.state }}
                    {{ orderItems.zipCode }}
                  </p>
                  <p class="mb-0">{{ orderItems.country }}</p>
                </div>
              </div>

              <!-- Order Items -->
              <div>
                <h5 class="mb-3">Order Items</h5>
                <div class="table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in orderItems.order_items" :key="item.id">
                        <td>
                          <div class="d-flex align-items-center">
                            <img
                              :src="$getImageUrl(item.product.images[0])"
                              :alt="item.product.name"
                              class="me-2"
                              style="
                                width: 50px;
                                height: 50px;
                                object-fit: cover;
                              "
                            />
                            <div>
                              <div class="fw-bold">{{ item.product.name }}</div>
                              <small class="text-muted">{{
                                item.description
                              }}</small>
                            </div>
                          </div>
                        </td>
                        <td>₹{{ item.price }}</td>
                        <td>{{ item.quantity }}</td>
                        <td>₹{{ item.total }}</td>
                        <td>
                          <button
                            class="btn btn-sm btn-outline-primary"
                            @click="toggleStatus(item.id)"
                          >
                            View Status
                          </button>

                          <div v-show="visibleStatus === item.id" class="mt-3">
                            <div class="order-progress">
                              <div
                                class="progress-steps d-flex justify-content-between"
                              >
                                <div
                                  v-for="(step, index) in getProgressSteps(
                                    item.item_status
                                  )"
                                  :key="index"
                                  class="step text-center"
                                  :class="{
                                    active: step.active,
                                    completed: step.completed,
                                  }"
                                >
                                  <div
                                    class="step-icon mb-1"
                                    :style="{
                                      backgroundColor: step.completed
                                        ? '#28a745'
                                        : '#dee2e6',
                                      borderRadius: '50%',
                                      width: '30px',
                                      height: '30px',
                                      lineHeight: '30px',
                                      color: '#fff',
                                      margin: '0 auto',
                                    }"
                                  >
                                    <i :class="step.icon"></i>
                                  </div>
                                  <small class="step-label">{{
                                    step.label
                                  }}</small>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    </tbody>

                    <tfoot>
                      <tr>
                        <td colspan="3" class="text-end">
                          <strong>Subtotal</strong>
                        </td>
                        <td>₹{{ orderItems.sub_total }}</td>
                        <td></td>
                      </tr>
                      <tr v-if="orderItems.promo_code_id">
                        <td colspan="3" class="text-end">
                          <strong>Promocode Discount</strong>
                        </td>
                        <td>₹{{ orderItems?.promo_code?.value }}</td>
                        <td></td>
                      </tr>
                      <tr>
                        <td colspan="3" class="text-end">
                          <strong>Shipping</strong>
                        </td>
                        <td>Free</td>
                        <td></td>
                      </tr>
                      <tr>
                        <td colspan="3" class="text-end">
                          <strong>Total</strong>
                        </td>
                        <td>
                          <strong>₹{{ orderItems.total }}</strong>
                        </td>
                        <td></td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4" v-if="!loading">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h3 class="h5 mb-4">Order Actions</h3>

              <button
                class="btn btn-outline-primary w-100 mb-3"
                @click="downloadInvoice"
              >
                <i class="bi bi-download me-2"></i>Download Invoice
              </button>

              <!-- <button
                class="btn btn-outline-primary w-100 mb-3"
                @click="trackPackage"
              >
                <i class="bi bi-truck me-2"></i>Track Package
              </button> -->

              <button
                class="btn btn-outline-primary w-100"
                @click="contactSupport"
              >
                <i class="bi bi-headset me-2"></i>Contact Support
              </button>

              <div class="mt-4" v-if="orderItems.order_notes">
                <h6 class="mb-3">Order Notes</h6>
                <div class="order-notes">
                  <div class="note mb-2">
                    <!-- <small class="text-muted">{{ note.date }}</small> -->
                    <p class="mb-0">{{ orderItems.order_notes }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else class="text-center py-5">
      <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
      <h3 class="h5 mb-3">Items not found</h3>
      <p class="text-muted mb-4">
        Add some products to your cart and they will appear here
      </p>
      <router-link to="/products" class="btn btn-primary">
        Continue Shopping
      </router-link>
    </div>
  </div>
</template>

<script>
import Breadcrumb from "../components/Breadcrumb.vue";
import { jsPDF } from "jspdf";

export default {
  name: "ProductStatus",
  components: {
    Breadcrumb,
  },
  data() {
    return {
      orderItems: {},
      visibleStatus: null,
      orderId: this.$route.params.id,
      loading: false,
    };
  },
  mounted() {
    this.fetchOrder();
  },
  computed: {
    fullName() {
      return this.orderItems.first_name + " " + this.orderItems.last_name;
    },
    statusClass() {
      return {
        "bg-warning":
          this.orderItems.status === "processing" ||
          this.orderItems.status === "pending",
        "bg-success": this.orderItems.status === "Delivered",
        "bg-info": this.orderItems.status === "Shipped",
        "bg-danger": this.orderItems.status === "Cancelled",
      };
    },
    orderStatus() {
      return {
        "bg-success": this.paymentStatus === "Paid",
        "bg-warning": this.paymentStatus === "pending",
        "bg-danger": this.paymentStatus === "cancelled",
      };
    },
    subtotal() {
      return this.orderItems.reduce(
        (sum, item) => sum + item.price * item.quantity,
        0
      );
    },
    tax() {
      return this.subtotal * 0.1;
    },
    total() {
      return this.subtotal + this.tax;
    },
  },
  methods: {
    toggleStatus(id) {
      this.visibleStatus = this.visibleStatus === id ? null : id;
      console.log(this.visibleStatus);
    },
    getProgressSteps(currentStatus) {
      console.log(currentStatus);
      const statuses = [
        { label: "Pending", value: "pending", icon: "fas fa-hourglass-start" },
        { label: "Processing", value: "processing", icon: "fas fa-cogs" },
        { label: "Shipped", value: "shipped", icon: "fas fa-truck" },
        { label: "Delivered", value: "delivered", icon: "fas fa-check" },
        { label: "Cancelled", value: "cancelled", icon: "fas fa-times-circle" },
      ];

      return statuses.map((step) => {
        const currentIndex = statuses.findIndex(
          (s) => s.value === currentStatus
        );
        const stepIndex = statuses.findIndex((s) => s.value === step.value);
        return {
          ...step,
          completed: stepIndex < currentIndex,
          active: stepIndex === currentIndex,
        };
      });
    },
    formatDate(datetime) {
      const options = { year: "numeric", month: "short", day: "numeric" };
      return new Date(datetime).toLocaleDateString(undefined, options);
    },
    async fetchOrder() {
      this.loading = true;
      try {
        const response = await axios.get(`/orders/${this.orderId}`);
        this.orderItems = response.data.order;
        console.log(this.orderItems);
        // Populate data from API

        // Update progress steps dynamically if needed
      } catch (error) {
        console.error("Failed to fetch order:", error);
      } finally {
        this.loading = false;
      }
    },

    downloadInvoice() {
  const doc = new jsPDF();

  // Title
  doc.setFontSize(18);
  doc.text("INVOICE", 105, 20, { align: "center" });

  // Order Info
  doc.setFontSize(12);
  doc.text(`Order Number: ${this.orderItems.order_number}`, 14, 40);
  doc.text(`Order Date: ${this.formatDate(this.orderItems.created_at)}`, 14, 48);
  doc.text(`Order Status: ${this.orderItems.status}`, 14, 56);

  // Shipping Info
  doc.setFontSize(14);
  doc.text("Shipping Information", 14, 70);

  doc.setFontSize(12);
  doc.text(`${this.fullName}`, 14, 80);
  doc.text(`${this.orderItems.address}`, 14, 88);
  doc.text(`${this.orderItems.city}, ${this.orderItems.state} ${this.orderItems.zipCode}`, 14, 96);
  doc.text(`${this.orderItems.country}`, 14, 104);

  // Order Items Table
  let startY = 120;
  doc.setFontSize(14);
  doc.text("Order Items", 14, startY);

  startY += 10;
  doc.setFontSize(12);
  doc.text("Product", 14, startY);
  doc.text("Price", 100, startY, { align: "right" });
  doc.text("Qty", 125, startY, { align: "right" });
  doc.text("Total", 180, startY, { align: "right" });

  startY += 8;
  doc.setLineWidth(0.5);
  doc.line(14, startY, 196, startY); // Horizontal line

  startY += 6;

  this.orderItems.order_items.forEach((item) => {
    doc.text(item.product.name, 14, startY);
    doc.text(`Rs ${item.price}`, 100, startY, { align: "right" });
    doc.text(`${item.quantity}`, 125, startY, { align: "right" });
    doc.text(`Rs ${item.total}`, 180, startY, { align: "right" });
    startY += 8;
  });

  // Totals
  startY += 8;
  doc.line(14, startY, 196, startY); // Line before total
  startY += 6;

  doc.setFontSize(12);
  doc.text("Subtotal", 140, startY, { align: "right" });
  doc.text(`Rs ${this.orderItems.sub_total}`, 180, startY, { align: "right" });

  if (this.orderItems.promo_code_id && this.orderItems.promo_code) {
    startY += 8;
    doc.text("Promocode Discount", 140, startY, { align: "right" });
    doc.text(`Rs ${this.orderItems.promo_code.value}`, 180, startY, { align: "right" });
  }

  startY += 8;
  doc.text("Shipping", 140, startY, { align: "right" });
  doc.text(`Free`, 180, startY, { align: "right" });

  startY += 10;
  doc.setFontSize(14);
  doc.text("Total", 140, startY, { align: "right" });
  doc.text(`Rs ${this.orderItems.total}`, 180, startY, { align: "right" });

  // Footer
  doc.setFontSize(10);
  doc.text("Thank you for your purchase!", 105, 290, { align: "center" });

  // Save PDF
  doc.save(`invoice_${this.orderItems.order_number}.pdf`);
},

  

    trackPackage() {
      // TODO: Implement package tracking
      console.log("Tracking package...");
    },
    contactSupport() {
      // TODO: Implement support contact
      this.$router.push('/contact');
    },
  },
};
</script>

<style scoped>
.product-status-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
}

.order-progress {
  position: relative;
  padding: 20px 0;
}

.progress-steps {
  display: flex;
  justify-content: space-between;
  position: relative;
}

.progress-steps::before {
  content: "";
  position: absolute;
  top: 20px;
  left: 0;
  right: 0;
  height: 2px;
  background-color: #dee2e6;
  z-index: 1;
}

.step-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #dee2e6;
  border: 2px solid #dee2e6;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 10px;
  font-size: 16px;
  color: #6c757d;
  transition: all 0.3s ease;
}

.step.active .step-icon {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
  color: #fff;
}

.step.completed .step-icon {
  background-color: var(--bs-success);
  border-color: var(--bs-success);
  color: #fff;
}
.step {
  flex: 1;
  text-align: center;
}

.step-label {
  font-size: 12px;
  color: #6c757d;
  margin-top: 5px;
}

.step.active .step-label {
  color: var(--bs-primary);
  font-weight: 500;
}

.step.completed .step-label {
  color: var(--bs-success);
}

.order-notes {
  max-height: 200px;
  overflow-y: auto;
}

.note {
  padding: 10px;
  background-color: #f8f9fa;
  border-radius: 4px;
}

.step {
  flex: 1;
}

.step-icon {
  font-size: 14px;
}

.step-label {
  font-size: 12px;
  margin-top: 5px;
}
</style> 