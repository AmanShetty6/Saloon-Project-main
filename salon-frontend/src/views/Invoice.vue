<template>
  <div class="invoice-page">
    <Breadcrumb :items="['Home', 'Invoices']" />
    <div class="container mt-5 pt-5">
      <!-- Page Header -->
      <div class="text-center mb-4">
        <h1 class="display-4 fw-bold text-primary">My Invoices</h1>
        <p class="lead text-muted">View and manage your salon service invoices</p>
      </div>

      <!-- Search Bar -->
      <input v-model="searchQuery" @input="handleSearch" type="text"
        placeholder="Search by Invoice or Appointment Number" class="form-control mb-4" />

      <!-- Loading Spinner -->
      <div v-if="loading" class="text-center my-4">
        <div class="spinner-border text-primary" role="status"></div>
      </div>

      <!-- Invoices List -->
      <div v-else>
        <div class="invoice-list">
          <div v-if="invoices.length === 0" class="alert alert-info mt-4">
            <i class="bi bi-info-circle"></i> No Invoice found.
          </div>
          <div v-for="invoice in invoices" :key="invoice.id" class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
              <div>
                <h5 class="mb-1">Invoice #{{ invoice.invoice_number }}</h5>
                <p class="text-muted mb-0">{{ invoice.appointment.appointment_date }}</p>
              </div>
              <div class="d-flex align-items-center gap-3">
                <span :class="['badge', getStatusBadgeClass(invoice.payment_mode)]">
                  {{ invoice.payment_mode }}
                </span>
                <button class="btn btn-link text-primary p-0" @click="toggleInvoice(invoice.id)">
                  <i :class="['bi', expandedInvoices.includes(invoice.id) ? 'bi-chevron-up' : 'bi-chevron-down']"></i>
                </button>
              </div>
            </div>

            <!-- Invoice Details -->
            <div v-if="expandedInvoices.includes(invoice.id)" class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <h6 class="text-primary mb-3">Customer Information</h6>
                  <p><strong>Name:</strong> {{ invoice.appointment.customer.name }}</p>
                  <p><strong>Email:</strong> {{ invoice.appointment.customer.email }}</p>
                  <p><strong>Phone:</strong> {{ invoice.appointment.customer.phone }}</p>
                </div>
                <div class="col-md-6">
                  <h6 class="text-primary mb-3">Appointment Details</h6>
                  <p><strong>Date:</strong> {{ invoice.appointment.appointment_date }}</p>
                  <p><strong>Time:</strong> {{ invoice.appointment.appointment_time }}</p>
                  <p><strong>Stylist:</strong> {{ invoice.appointment.team_member.name }}</p>
                </div>
              </div>

              <!-- Services Table -->
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Service</th>
                    <th>Duration</th>
                    <th class="text-end">Price</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="service in invoice.appointment.services" :key="service.id">
                    <td>{{ service.title }}</td>
                    <td>{{ service.duration }}</td>
                    <td class="text-end">₹{{ formatAmount(service.price) }}</td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="2" class="text-end"><strong>Subtotal</strong></td>
                    <td class="text-end">₹{{ formatAmount(invoice.subtotal) }}</td>
                  </tr>
                  <tr>
                    <td colspan="2" class="text-end"><strong>Discount</strong></td>
                    <td class="text-end">
                      {{ invoice.discount ? '₹' + formatAmount(invoice.discount) : 'N/A' }}
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" class="text-end"><strong>Tax</strong></td>
                    <td class="text-end">
                      {{ invoice.tax ? '₹' + formatAmount(invoice.tax_amount) : 'N/A' }}
                    </td>
                  </tr>
                  <tr class="table-dark">
                    <td colspan="2" class="text-end"><strong>Total</strong></td>
                    <td class="text-end"><strong>₹{{ formatAmount(invoice.total_amount) }}</strong></td>
                  </tr>
                </tfoot>
              </table>

              <!-- Invoice Actions -->
              <div class="d-flex gap-3 mt-3">
                <button class="btn btn-primary" @click="downloadInvoice(invoice)">
                  <i class="bi bi-download"></i> Download
                </button>
                <button class="btn btn-outline-primary" @click="printInvoice(invoice)">
                  <i class="bi bi-printer"></i> Print
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="d-flex justify-content-between mt-4">
        <button @click="fetchInvoices(currentPage - 1)" :disabled="currentPage === 1" class="btn btn-outline-primary">
          Prev
        </button>
        <span>Page {{ currentPage }} of {{ totalPages }}</span>
        <button @click="fetchInvoices(currentPage + 1)" :disabled="currentPage >= totalPages"
          class="btn btn-outline-primary">
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script>
// import axios from "axios";
import { debounce } from "lodash";
import Breadcrumb from "../components/Breadcrumb.vue";
import { jsPDF } from "jspdf";
import autoTable from "jspdf-autotable";


export default {
  name: "Invoice",
  components: { Breadcrumb },
  data() {
    return {
      expandedInvoices: [],
      invoices: [],
      searchQuery: "",
      currentPage: 1,
      totalPages: 1,
      loading: false,
    };
  },
  mounted() {
    this.fetchInvoices();
  },
  methods: {
    downloadInvoice(invoice) {
  const doc = new jsPDF();

  // Title
  doc.setFontSize(18);
  doc.setTextColor(40, 116, 240); // Primary blue
  doc.text("Invoice", 14, 20);

  // Basic Invoice Info
  doc.setFontSize(12);
  doc.setTextColor(0);
  doc.text(`Invoice Number: ${invoice.invoice_number}`, 14, 30);
  doc.text(`Appointment Date: ${invoice.appointment.appointment_date}`, 14, 38);
  doc.text(`Customer Name: ${invoice.appointment.customer.name}`, 14, 46);
  doc.text(`Email: ${invoice.appointment.customer.email}`, 14, 54);
  doc.text(`Phone: ${invoice.appointment.customer.phone}`, 14, 62);

  // Services Table
  const services = invoice.appointment.services.map(service => [
    service.title,
    service.duration,
    `Rs${this.formatAmount(service.price)}`
  ]);

  autoTable(doc, {
    startY: 70,
    head: [['Service', 'Duration', 'Price']],
    body: services,
    theme: 'striped',
  });

  let finalY = doc.lastAutoTable.finalY || 70;

  // Subtotal, Discount, Tax, Total
  doc.setFontSize(12);
  doc.text(`Subtotal: Rs${this.formatAmount(invoice.subtotal)}`, 14, finalY + 10);
  doc.text(`Discount: Rs${invoice.discount ? this.formatAmount(invoice.discount) : '0.00'}`, 14, finalY + 18);
  doc.text(`Tax: Rs${invoice.tax ? this.formatAmount(invoice.tax_amount) : '0.00'}`, 14, finalY + 26);
  doc.setFontSize(14);
  doc.setTextColor(40, 116, 240); // Primary blue
  doc.text(`Total: Rs${this.formatAmount(invoice.total_amount)}`, 14, finalY + 36);

  // Save the PDF
  doc.save(`Invoice_${invoice.invoice_number}.pdf`);
},

    

    printInvoice(invoice) {
      printInvoice(invoice);
    },
    formatAmount(value) {
      const num = parseFloat(value);
      return isNaN(num) ? 'N/A' : num.toFixed(2);
    },
    async fetchInvoices(page = 1) {
      this.currentPage = page;
      this.loading = true; // Show loading

      try {
        const response = await axios.get("/invoices", {
          params: { search: this.searchQuery, page: page },
        });

        this.invoices = response.data.data;
        this.totalPages = response.data.last_page;
      } catch (error) {
        console.error("Error fetching invoices:", error);
        this.invoices = [];
      } finally {
        this.loading = false; // Hide loading
      }
    },

    handleSearch: debounce(function () {
      this.currentPage = 1; // Reset page when searching
      this.fetchInvoices();
    }, 500), // Debounce search input

    toggleInvoice(id) {
      const index = this.expandedInvoices.indexOf(id);
      if (index === -1) {
        this.expandedInvoices.push(id);
      } else {
        this.expandedInvoices.splice(index, 1);
      }
    },

    getStatusBadgeClass(status) {
      switch (status.toLowerCase()) {
        case "paid":
          return "bg-success";
        case "pending":
          return "bg-warning";
        case "cancelled":
          return "bg-danger";
        default:
          return "bg-secondary";
      }
    },

    printInvoice(invoice) {
      console.log("Printing invoice:", invoice.id);
    },
  },
};
</script>


<style scoped>
.invoice-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}

.card {
  border: none;
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-2px);
}

.card-header {
  border-bottom: 1px solid rgba(0, 0, 0, .125);
}

.info-group {
  margin-bottom: 1rem;
}

.info-group label {
  display: block;
  font-size: 0.875rem;
  color: #6c757d;
  margin-bottom: 0.25rem;
}

.info-group p {
  margin-bottom: 0;
  font-weight: 500;
}

.table {
  margin-bottom: 0;
}

.total-row {
  font-size: 1.1rem;
  background-color: #f8f9fa;
}

.invoice-actions {
  display: flex;
  gap: 1rem;
}

@media print {
  .card {
    box-shadow: none !important;
    border: 1px solid #dee2e6;
  }

  .card-header {
    background-color: #f8f9fa !important;
  }

  .btn {
    display: none;
  }
}

@media (max-width: 768px) {
  .invoice-actions {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }
}
</style>