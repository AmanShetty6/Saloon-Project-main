<template>
  <div class="register-page">
    <Breadcrumb :items="['Register']" />
    <div class="container mt-3 pt-3">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Create Account</h2>
                <p class="text-muted">Join our salon community</p>
              </div>

              <div v-if="successMessage" class="alert alert-success text-center">
                {{ successMessage }}
              </div>

              <form @submit.prevent="handleRegister">
                <!-- Full Name -->
                <div class="mb-3">
                  <label class="form-label">Full Name</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" v-model="form.fullName" required placeholder="Enter your full name">
                  </div>
                  <small v-if="errors.fullName" class="text-danger">{{ errors.fullName[0] }}</small>
                </div>

                <!-- Email -->
                <div class="mb-3">
                  <label class="form-label">Email Address</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" v-model="form.email" required placeholder="Enter your email">
                  </div>
                  <small v-if="errors.email" class="text-danger">{{ errors.email[0] }}</small>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                  <label class="form-label">Phone Number</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="tel" class="form-control" v-model="form.phone" required placeholder="Enter your phone number">
                  </div>
                  <small v-if="errors.phone" class="text-danger">{{ errors.phone[0] }}</small>
                </div>

                <!-- Password -->
                <div class="mb-3">
                  <label class="form-label">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input :type="showPassword ? 'text' : 'password'" class="form-control" v-model="form.password" required placeholder="Create a password">
                    <button class="btn btn-outline-secondary" type="button" @click="showPassword = !showPassword">
                      <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                  </div>
                  <small  v-if="!errors.password" class="form-text text-muted">Password must be at least 8 characters long</small>
                  <small v-if="errors.password" class="text-danger">{{ errors.password[0] }}</small>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                  <label class="form-label">Confirm Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input :type="showPassword ? 'text' : 'password'" class="form-control" v-model="form.password_confirmation" required placeholder="Confirm your password">
                  </div>
                </div>

                <!-- Terms -->
                <div class="mb-3 form-check">
                  <input type="checkbox" class="form-check-input" v-model="form.acceptTerms" id="terms" required>
                  <label class="form-check-label" for="terms">
                    I agree to the <a href="#" class="text-primary text-decoration-none">Terms</a> and 
                    <a href="#" class="text-primary text-decoration-none">Privacy Policy</a>
                  </label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary w-100" :disabled="loading">
                  <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                  Create Account
                </button>

                <!-- Link to Login -->
                <div class="text-center mt-3">
                  <p>Already have an account? 
                    <router-link to="/login" class="text-primary text-decoration-none">Sign in</router-link>
                  </p>
                </div>
              </form>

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
  name: 'Register',
  components: { Breadcrumb },
  data() {
    return {
      form: {
        fullName: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
        acceptTerms: false,
      },
      showPassword: false,
      loading: false,
      errors: {},
      successMessage: ''
    }
  },
  methods: {
    async handleRegister() {
      this.errors = {}
      this.successMessage = ''

      if (this.form.password !== this.form.password_confirmation) {
        this.errors.password = ['Passwords do not match']
        return
      }

      this.loading = true
      try {
        const response = await axios.post('/register', this.form)
        this.successMessage = response.data.message
        this.resetForm()
      } catch (error) {
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors
        } else {
          console.error(error)
        }
      } finally {
        this.loading = false
      }
    },
    resetForm() {
      this.form = {
        fullName: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: '',
        acceptTerms: false
      }
    }
  }
}
</script>

<style scoped>
.register-page {
  min-height: 100vh;
  background-color: #f8f9fa;
}
.card {
  border: none;
  border-radius: 15px;
}
.input-group-text {
  background-color: #f8f9fa;
  border-right: none;
}
.form-control {
  border-left: none;
}
.form-control:focus {
  border-color: #dee2e6;
  box-shadow: none;
}
.input-group:focus-within {
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>
