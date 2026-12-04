<template>
  <div class="booking-page">
    <Breadcrumb :breadcrumbs="[{ name: 'Book Appointment' }]" />

    <!-- Booking Hero -->
    <div class="booking-hero">
      <div class="hero-content">
        <h1>Book Your Appointment</h1>
        <p>Schedule your beauty transformation with our experts</p>
      </div>
    </div>

    <!-- Booking Form -->
    <div class="booking-form">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="form-card">
              <form @submit.prevent="submitBooking">
                <!-- Steps 1-4 (same as your original code) -->
                <!-- Step 1: Service Selection -->
                <div class="form-section" v-if="currentStep === 1">
                  <h3>Select Services</h3>

                  <div v-if="loadingServices" class="mb-3 text-primary">
                    <i class="spinner-border spinner-border-sm"></i> Loading services...
                  </div>

                  <div v-else class="row">
                    <div class="col-12">
                      <div class="form-group">
                        <label>Choose Services</label>
                        <div class="list-group">
                          <div v-for="service in services" :key="service.id"
                            class="list-group-item d-flex justify-content-between align-items-center"
                            :class="{ 'active text-white': selectedServices.includes(service.id) }"
                            @click="toggleService(service.id)" style="cursor: pointer;">
                            <div>
                              {{ service.title }} - ₹{{ service.price }} ({{ service.duration }})
                            </div>
                            <input type="checkbox" :checked="selectedServices.includes(service.id)" readonly />
                          </div>
                        </div>
                        <small class="text-muted">Click to select/unselect services</small>
                      </div>
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="button" class="btn btn-primary" @click="handleNextStep(1)">
                      Next: Select Stylist
                    </button>
                  </div>
                </div>

                <!-- Step 2: Stylist Selection -->
                <div class="form-section" v-if="currentStep === 2">
                  <h3>Choose Your Stylist</h3>
                  <div v-if="loadingTeams" class="mb-3 text-primary">
                    <i class="spinner-border spinner-border-sm"></i> Loading stylists...
                  </div>
                  <div v-else class="row g-3">
                    <div v-for="member in teamMembers" :key="member.id" class="col-md-4">
                      <div class="stylist-option" :class="{ 'selected': selectedStylist === member.id }"
                        @click="selectStylist(member.id)">
                        <img :src="$getImageUrl(member.image)" :alt="member.name">
                        <h4>{{ member.name }}</h4>
                        <p>{{ member.category }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="form-actions">
                    <button type="button" class="btn btn-outline-primary me-2" @click="prevStep">Back</button>
                    <button type="button" class="btn btn-primary" @click="handleNextStep(2)">
                      Next: Select Date & Time
                    </button>
                  </div>
                </div>

                <!-- Step 3: Date & Time Selection -->
                <div class="form-section" v-if="currentStep === 3">
                  <h3>Select Date & Time</h3>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Date</label>
                        <input type="date" class="form-control" v-model="bookingDate" :min="minDate">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Time</label>
                        <select class="form-select" v-model="bookingTime">
                          <option value="">Select a time</option>
                          <option v-for="time in availableTimes" :key="time" :value="time">{{ time }}</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="form-actions">
                    <button type="button" class="btn btn-outline-primary me-2" @click="prevStep">Back</button>
                    <button type="button" class="btn btn-primary" @click="handleNextStep(3)">
                      Next: Your Information
                    </button>
                  </div>
                </div>

                <!-- Step 4: Customer Information -->
                <div class="form-section" v-if="currentStep === 4">
                  <h3>Your Information</h3>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" v-model="customerInfo.name" disabled>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" v-model="customerInfo.email" disabled>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" class="form-control" v-model="customerInfo.phone" disabled>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="form-group">
                        <label>Special Requests</label>
                        <textarea class="form-control" v-model="customerInfo.specialRequests" rows="3"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="button" class="btn btn-outline-primary me-2" @click="prevStep">Back</button>
                    <button type="submit" class="btn btn-primary" :disabled="isSubmitting">
                      <span v-if="isSubmitting">
                        <i class="spinner-border spinner-border-sm me-1"></i> Submitting...
                      </span>
                      <span v-else>
                        Confirm Booking
                      </span>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Modal -->
    <div v-if="showSuccessModal" class="modal-backdrop">
      <div class="modal fade show d-block" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header bg-success text-white">
              <h5 class="modal-title">Appointment Confirmed</h5>
            </div>
            <div class="modal-body">
              Your appointment has been successfully booked!
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-success" @click="goHome">
                Go to Home
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Error Modal -->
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
// import * as bootstrap from 'bootstrap'
export default {
  name: 'Booking',
  components: { Breadcrumb },
  data() {
    return {
      currentStep: 1,
      selectedServices: [],
      selectedStylist: null,
      bookingDate: '',
      bookingTime: '',
      services: [],
      teamMembers: [],
      loadingServices: false,
      loadingTeams: false,
      isSubmitting: false,
      showSuccessModal: false,
      showErrorModal: false,
      errorMessage: '',
      customerInfo: {
        id: null,
        name: '',
        email: '',
        phone: '',
        specialRequests: ''
      },
      availableTimes: ['09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM',
        '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM']
    }
  },
  computed: {
    minDate() {
      return new Date().toISOString().split('T')[0]
    }
  },
  mounted() {
    this.fetchServices()
    this.fetchTeamMembers()
    this.setCustomerInfoFromStorage()
  },
  methods: {
    goHome() {
      this.showSuccessModal = false
      this.$router.push('/')
    },
    toggleService(serviceId) {
      const index = this.selectedServices.indexOf(serviceId)
      index > -1
        ? this.selectedServices.splice(index, 1)
        : this.selectedServices.push(serviceId)
    },
    handleNextStep(step) {
      if (step === 1 && this.selectedServices.length === 0) {
        alert('Please select at least one service before proceeding.')
        return
      }
      if (step === 2 && !this.selectedStylist) {
        alert('Please select a stylist before proceeding.')
        return
      }
      if (step === 3 && (!this.bookingDate || !this.bookingTime)) {
        alert('Please select date and time before proceeding.')
        return
      }
      this.nextStep()
    },
    nextStep() {
      if (this.currentStep < 4) this.currentStep++
    },
    prevStep() {
      if (this.currentStep > 1) this.currentStep--
    },
    setCustomerInfoFromStorage() {
      const user = JSON.parse(localStorage.getItem('user'))
      if (user) {
        this.customerInfo = {
          ...this.customerInfo,
          id: user.id,
          name: user.name,
          email: user.email,
          phone: user.phone
        }
      }
    },
    selectStylist(id) {
      this.selectedStylist = id
    },
    fetchServices() {
      this.loadingServices = true
      axios.get('/list-services')
        .then(res => {
          this.services = res.data
        }).catch(err => {
          console.error(err)
        }).finally(() => {
          this.loadingServices = false
        })
    },
    fetchTeamMembers() {
      this.loadingTeams = true
      axios.get('/team-members')
        .then(res => {
          this.teamMembers = res.data
        }).catch(err => {
          console.error(err)
        }).finally(() => {
          this.loadingTeams = false
        })
    },
    submitBooking() {
      this.isSubmitting = true
      const bookingData = {
        service_ids: this.selectedServices,
        team_member_id: this.selectedStylist,
        appointment_date: this.bookingDate,
        appointment_time: this.bookingTime,
        customer_id: this.customerInfo.id,
        special_requests: this.customerInfo.specialRequests
      }

      axios.post('/store-appointment', bookingData)
        .then(() => {
          this.showSuccessModal = true
        })
        .catch(error => {
          this.errorMessage = error.response?.data?.message || 'Something went wrong!'
          this.showErrorModal = true
        })
        .finally(() => {
          this.isSubmitting = false
          // this.isSubmitting = false
        })
    }
  }
}
</script>


<style scoped>
.booking-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.booking-hero {
  background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
              url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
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

.form-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  padding: 2rem;
}

.form-section h3 {
  margin-bottom: 2rem;
  color: #333;
}

.service-option {
  border: 2px solid #eee;
  border-radius: 10px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
}

.service-option.selected {
  border-color: var(--bs-primary);
}

.service-image {
  height: 150px;
  overflow: hidden;
}

.service-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.service-info {
  padding: 1rem;
}

.service-info h4 {
  margin-bottom: 0.5rem;
  color: #333;
}

.service-info .price {
  color: var(--bs-primary);
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.service-info .duration {
  color: #666;
  font-size: 0.9rem;
  margin: 0;
}

.service-check {
  position: absolute;
  top: 1rem;
  right: 1rem;
  color: var(--bs-primary);
  font-size: 1.5rem;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.service-option.selected .service-check {
  opacity: 1;
}

.stylist-option {
  text-align: center;
  padding: 1rem;
  border: 2px solid #eee;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.stylist-option.selected {
  border-color: var(--bs-primary);
}

.stylist-option img {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 1rem;
}

.stylist-option h4 {
  margin-bottom: 0.5rem;
  color: #333;
}

.stylist-option p {
  color: #666;
  margin: 0;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  color: #333;
  font-weight: 500;
}

.form-control, .form-select {
  border: 2px solid #eee;
  border-radius: 8px;
  padding: 0.8rem;
  transition: border-color 0.3s ease;
}

.form-control:focus, .form-select:focus {
  border-color: var(--bs-primary);
  box-shadow: none;
}

.form-actions {
  margin-top: 2rem;
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}

.btn-primary {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
  padding: 0.8rem 2rem;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  background-color: #ff3357;
  border-color: #ff3357;
  transform: translateY(-2px);
}

.btn-outline-primary {
  border-color: var(--bs-primary);
  color: var(--bs-primary);
  padding: 0.8rem 2rem;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.btn-outline-primary:hover {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
  color: white;
  transform: translateY(-2px);
}

@media (max-width: 768px) {
  .booking-hero {
    height: 200px;
  }

  .hero-content h1 {
    font-size: 2rem;
  }

  .hero-content p {
    font-size: 1rem;
  }

  .form-card {
    padding: 1rem;
  }
}

.form-select[multiple] {
  height: auto;
  max-height: 300px;
  padding: 0.5rem;
}

.form-select[multiple] option {
  padding: 0.75rem;
  margin-bottom: 0.5rem;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.form-select[multiple] option:checked {
  background-color: var(--bs-primary);
  color: white;
}

.form-select[multiple] option:hover {
  background-color: #f8f9fa;
}

.form-select[multiple] option:checked:hover {
  background-color: #ff3357;
}
</style> 