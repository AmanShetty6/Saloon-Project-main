<template>
  <div class="appointment-status-page">
    <Breadcrumb :breadcrumbs="[{ name: 'Appointment Status' }]" />

    <!-- Status Hero -->
    <div class="status-hero">
      <div class="hero-content">
        <h1>Your Appointments</h1>
        <p>Track and manage your appointments</p>
      </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="search-card">
              <div class="search-filters">
                <div class="row g-3">
                  <div class="col-md-4">
                    <label>Search</label>
                    <input type="text" class="form-control" v-model="searchQuery" @input="debouncedSearch" />
                  </div>
                  <div class="col-md-4">
                    <label>Status</label>
                    <select class="form-select" v-model="statusFilter">
                      <option value="">All Status</option>
                      <option value="confirmed">Confirmed</option>
                      <option value="completed">Completed</option>
                      <option value="canceled">Cancelled</option>
                      <option value="pending">Pending</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label>Date Range</label>
                    <select class="form-select" v-model="dateFilter">
                      <option value="">All Time</option>
                      <option value="today">Today</option>
                      <option value="week">This Week</option>
                      <option value="month">This Month</option>
                      <option value="future">Future</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div v-if="loading" class="text-center my-4">
              <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
            </div>

            <div v-else>
              <div v-if="appointments.length === 0" class="alert alert-info mt-4">
                <i class="bi bi-info-circle"></i> No appointments found.
              </div>

              <div v-for="appointment in appointments" :key="appointment.id" class="status-card mb-4"
                :class="appointment.status.toLowerCase()">
                <div class="status-header">
                  <div class="status-badge">
                    <i :class="getStatusIcon(appointment.status)"></i>
                    {{ appointment.status }}
                  </div>
                  <div class="appointment-id">
                    Appointment ID:
                    <span class="badge bg-primary ms-1">#{{ appointment.appointment_id }}</span>
                  </div>
                </div>

                <div class="status-content">
                  <div class="row">
                    <div class="col-md-6">
                      <h4>Appointment Details</h4>
                      <ul class="info-list">
                        <li><i class="bi bi-calendar"></i> <span>Date:</span> {{ appointment.appointment_date }}</li>
                        <li>
                          <i class="bi bi-clock"></i>
                          <span>Time:</span> {{ formatTime(appointment.appointment_time) }}
                        </li>
                        <li><i class="bi bi-person"></i> <span>Stylist:</span> {{ appointment.team_member?.category }}
                        </li>
                      </ul>
                    </div>
                    <div class="col-md-6">
                      <h4>Services</h4>
                      <ul class="service-list">
                        <li v-for="service in appointment.services" :key="service.id">{{ service.title }}</li>
                      </ul>
                    </div>
                  </div>

                  <div class="status-actions" v-if="appointment.status === 'pending'">
                    <button class="btn btn-outline-warning" @click="openRescheduleModal(appointment)">
                      Reschedule
                    </button>
                    <button class="btn btn-outline-danger ms-2" @click="cancelAppointment(appointment.id)">
                      Cancel Appointment
                    </button>
                  </div>
                </div>
              </div>

              <!-- Pagination -->
              <div class="pagination-controls d-flex justify-content-center mt-4" v-if="totalPages > 1">
                <button class="btn btn-sm btn-secondary me-2" :disabled="currentPage === 1"
                  @click="changePage(currentPage - 1)">
                  Previous
                </button>
                <span>Page {{ currentPage }}</span>
                <button class="btn btn-sm btn-secondary ms-2" :disabled="currentPage >= totalPages"
                  @click="changePage(currentPage + 1)">
                  Next
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- Reschedule Modal -->
    <div v-if="showModal" class="modal-overlay">
      <div class="modal-content">
        <h3>Reschedule Appointment</h3>

        <label for="new-date">Select New Date</label>
        <input type="date" id="new-date" v-model="newAppointmentDate" class="form-control" />

        <label for="new-time" class="mt-2">Select New Time</label>
        <input type="time" id="new-time" v-model="newAppointmentTime" class="form-control" />

        <div class="modal-actions">
          <!-- Disable button if no date or time is selected -->
          <button class="btn btn-success" :disabled="!newAppointmentDate || !newAppointmentTime || isSaving"
            @click="rescheduleAppointment">
            {{ isSaving ? "Saving..." : "Confirm" }}
          </button>
          <button class="btn btn-secondary" @click="closeModal">Cancel</button>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
// import axios from 'axios'
import debounce from 'lodash/debounce'
import Breadcrumb from '../components/Breadcrumb.vue'

export default {
  name: 'AppointmentStatus',
  components: { Breadcrumb },
  data() {
    return {
      appointments: [],
      searchQuery: '',
      statusFilter: '',
      dateFilter: '',
      currentPage: 1,
      perPage: 5,
      totalPages: 1,
      totalItems: 0,
      loading: false,
      debouncedSearch: null,
      selectedAppointmentId: null,
      newAppointmentDate: '',
      newAppointmentTime: '',
      showModal: false,
      isSaving: false,
    }
  },
  computed: {
    // already set totalPages in fetchAppointments but keeping for consistency
    totalPagesComputed() {
      return Math.ceil(this.totalItems / this.perPage)
    }
  },
  watch: {
    statusFilter() {
      this.currentPage = 1
      this.fetchAppointments()
    },
    dateFilter() {
      this.currentPage = 1
      this.fetchAppointments()
    }
  },
  created() {
    this.debouncedSearch = debounce(this.onSearchInput, 500)
  },
  mounted() {
    this.fetchAppointments()
  },
  methods: {
    openRescheduleModal(appointment) {
    this.selectedAppointmentId = appointment.id;
    this.newAppointmentDate = appointment.appointment_date || "";
    this.newAppointmentTime = appointment.appointment_time || "";
    this.showModal = true;
    this.isSaving = false;
  },
    async rescheduleAppointment() {
      if (!this.newAppointmentDate || !this.newAppointmentTime) {
        alert('Please select a new date and time')
        return
      }

      try {
        this.isSaving = true;
        const formattedTime = this.formatTimeData(this.newAppointmentTime);
        await axios.post(`/appointments/${this.selectedAppointmentId}/reschedule`, {
          appointment_date: this.newAppointmentDate,
          appointment_time: formattedTime,
        })
        this.showModal = false;
        this.isSaving = false;
        this.newAppointmentDate = "";
        this.newAppointmentTime = "";
        this.fetchAppointments()
      } catch (error) {
        console.error('Error rescheduling appointment:', error);
        this.isSaving = false;
      }
    },
    closeModal() {
    this.showModal = false;
    this.newAppointmentDate = "";
    this.newAppointmentTime = "";
  },
    formatTime(timeStr) {
      if (!timeStr) return ''
      const [hour, minute] = timeStr.split(':')
      const h = parseInt(hour)
      const period = h >= 12 ? 'PM' : 'AM'
      const formattedHour = h % 12 || 12
      return `${formattedHour}:${minute} ${period}`
    },
    formatTimeData(time) {
    // Ensure time is in HH:mm format
    const date = new Date(`1970-01-01T${time}`);
    return date.toTimeString().slice(0, 5); // Extracts HH:mm
  },
    getStatusIcon(status) {
      const icons = {
        Confirmed: 'bi bi-check-circle',
        Completed: 'bi bi-check-circle-fill',
        Canceled: 'bi bi-x-circle',
        Pending: 'bi bi-clock'
      }
      return icons[status] || 'bi bi-question-circle'
    },
    onSearchInput() {
      this.currentPage = 1
      this.fetchAppointments()
    },
    changePage(page) {
      this.currentPage = page
      this.fetchAppointments()
    },
    async fetchAppointments() {
      this.loading = true
      try {
        const response = await axios.get('/appointments', {
          params: {
            search: this.searchQuery,
            status: this.statusFilter,
            date: this.dateFilter,
            page: this.currentPage,
            per_page: this.perPage
          }
        })
        this.appointments = response.data.data
        this.totalItems = response.data.total
        this.totalPages = response.data.last_page
      } catch (error) {
        console.error('Failed to fetch appointments:', error)
      } finally {
        this.loading = false
      }
    },
    async cancelAppointment(id) {
      if (confirm('Are you sure you want to cancel this appointment?')) {
        try {
          await axios.post(`/appointments/${id}/cancel`)
          this.fetchAppointments()
        } catch (error) {
          console.error('Error cancelling appointment:', error)
        }
      }
    }
  }
}
</script>

<style scoped>
.appointment-status-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.status-hero {
  background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
              url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
  background-size: cover;
  background-position: center;
  height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  margin-bottom: 4rem;
}

.hero-content h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.hero-content p {
  font-size: 1.2rem;
  opacity: 0.9;
}

.search-section {
  margin-bottom: 2rem;
}
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.modal-content {
  background: white;
  padding: 20px;
  border-radius: 8px;
  width: 500px;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.modal-actions {
  margin-top: 15px;
  display: flex;
  justify-content: space-between;
}

.search-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  padding: 2rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  color: #333;
  font-weight: 500;
}

.status-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.status-card.confirmed {
  border-left: 4px solid #28a745;
}

.status-card.completed {
  border-left: 4px solid #17a2b8;
}

.status-card.cancelled {
  border-left: 4px solid #dc3545;
}

.status-card.pending {
  border-left: 4px solid #ffc107;
}

.status-header {
  padding: 1.5rem;
  background: #f8f9fa;
  border-bottom: 1px solid #eee;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-weight: 500;
}

.status-badge i {
  font-size: 1.2rem;
}

.confirmed .status-badge {
  background: #d4edda;
  color: #155724;
}

.completed .status-badge {
  background: #d1ecf1;
  color: #0c5460;
}

.cancelled .status-badge {
  background: #f8d7da;
  color: #721c24;
}

.pending .status-badge {
  background: #fff3cd;
  color: #856404;
}

.appointment-id {
  color: #666;
  font-size: 0.9rem;
}
.appointment-id span {
  background-color: #f0ad4e;
  color: #fff;
  padding: 4px 8px;
  border-radius: 8px;
  font-weight: bold;
}
.status-content {
  padding: 2rem;
}

.info-section {
  margin-bottom: 2rem;
}

.info-section h4 {
  color: #333;
  margin-bottom: 1rem;
}

.info-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.info-list li {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 0.75rem;
  color: #666;
}

.info-list li i {
  color: var(--bs-primary);
}

.info-list li span {
  font-weight: 500;
  color: #333;
}

.service-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.service-list li {
  padding: 0.5rem 0;
  color: #666;
  border-bottom: 1px solid #eee;
}

.service-list li:last-child {
  border-bottom: none;
}

.status-actions {
  display: flex;
  gap: 1rem;
  margin-top: 2rem;
  padding-top: 1rem;
  border-top: 1px solid #eee;
}

.no-results {
  padding: 2rem 0;
}

.alert {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem;
  border-radius: 8px;
}

.alert i {
  font-size: 1.2rem;
}

@media (max-width: 768px) {
  .status-hero {
    height: 200px;
  }

  .hero-content h1 {
    font-size: 2rem;
  }

  .hero-content p {
    font-size: 1rem;
  }

  .status-actions {
    flex-direction: column;
  }
}
</style> 