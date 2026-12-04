 <template>
  <div class="contact-page">
   <Breadcrumb :items="['Contact']" />
    <div class="container mt-5 pt-5">
     
      
      <div class="row g-4">
        <!-- Contact Information -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
              <h3 class="h4 mb-4">Get in Touch</h3>
              <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                  <i class="bi bi-geo-alt-fill text-primary fs-4"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h5 class="h6 mb-1">Address</h5>
                  <p class="text-muted mb-0">Kaikamba<br>City, State 12345</p>
                </div>
              </div>
              <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                  <i class="bi bi-telephone-fill text-primary fs-4"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h5 class="h6 mb-1">Phone</h5>
                  <p class="text-muted mb-0">+91 73499189557</p>
                </div>
              </div>
              <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                  <i class="bi bi-envelope-fill text-primary fs-4"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h5 class="h6 mb-1">Email</h5>
                  <p class="text-muted mb-0">amanbshetty6@salon.com</p>
                </div>
              </div>
              <div class="d-flex">
                <div class="flex-shrink-0">
                  <i class="bi bi-clock-fill text-primary fs-4"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                  <h5 class="h6 mb-1">Business Hours</h5>
                  <p class="text-muted mb-0">
                    Monday - Friday: 9:00 AM - 8:00 PM<br>
                    Saturday: 9:00 AM - 6:00 PM<br>
                    Sunday: Closed
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h3 class="h4 mb-4">Send us a Message</h3>
              <form @submit.prevent="submitForm">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input 
                      type="text" 
                      class="form-control" 
                      v-model="form.firstName"
                      required
                    >
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input 
                      type="text" 
                      class="form-control" 
                      v-model="form.lastName"
                      required
                    >
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input 
                      type="email" 
                      class="form-control" 
                      v-model="form.email"
                      required
                    >
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input 
                      type="tel" 
                      class="form-control" 
                      v-model="form.phone"
                    >
                  </div>
                  <div class="col-12">
                    <label class="form-label">Subject</label>
                    <select class="form-select" v-model="form.subject" required>
                      <option value="">Select a subject</option>
                      <option value="appointment">Appointment Inquiry</option>
                      <option value="product">Product Question</option>
                      <option value="service">Service Question</option>
                      <option value="feedback">Feedback</option>
                      <option value="other">Other</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Message</label>
                    <textarea 
                      class="form-control" 
                      rows="5" 
                      v-model="form.message"
                      required
                    ></textarea>
                  </div>
                  <div class="col-12">
                    <button 
                      type="submit" 
                      class="btn btn-primary"
                      :disabled="loading"
                    >
                      <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                      Send Message
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Map Section -->
      <div class="row mt-5">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
              <div class="map-container" style="height: 400px;">
                <!-- Replace with actual map implementation -->
                <div class="bg-light d-flex align-items-center justify-content-center h-100">
                  <p class="text-muted mb-0">Map will be displayed here</p>
                </div>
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

export default {
  name: 'Contact',
  components: {
    Breadcrumb
  },
  data() {
    return {
      loading: false,
      form: {
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        subject: '',
        message: ''
      }
    }
  },
  methods: {
    async submitForm() {
  this.loading = true;
  try {
    const response = await axios.post('/contact', this.form);

    alert(response.data.message || 'Message sent!');
    this.form = {
      firstName: '',
      lastName: '',
      email: '',
      phone: '',
      subject: '',
      message: ''
    };
  } catch (error) {
    console.error(error);
    alert(
      error.response?.data?.message || 
      'There was an error sending your message.'
    );
  } finally {
    this.loading = false;
  }
},

  }
}
</script>

<style scoped>
.contact-page {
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

.map-container {
  border-radius: 0.375rem;
  overflow: hidden;
}
</style>