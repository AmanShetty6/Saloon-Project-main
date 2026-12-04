<template>
  <div class="login-page">
    <Breadcrumb :items="['Login']" />

    <div class="container mt-5 pt-5">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Welcome Back</h2>
                <p class="text-muted">Sign in to your account</p>
              </div>

              <!-- Alerts -->
              <div v-if="errorMessage" class="alert alert-danger" role="alert">
                {{ errorMessage }}
              </div>
              <div v-if="successMessage" class="alert alert-success" role="alert">
                {{ successMessage }}
              </div>

              <!-- Login Form -->
              <form @submit.prevent="handleLogin">
                <!-- Email -->
                <div class="mb-3">
                  <label for="email" class="form-label">Email Address</label>
                  <div class="input-group">
                    <span class="input-group-text">
                      <i class="bi bi-envelope"></i>
                    </span>
                    <input 
                      type="email" 
                      class="form-control" 
                      id="email" 
                      v-model="form.email"
                      required
                      placeholder="Enter your email"
                    >
                  </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <div class="input-group">
                    <span class="input-group-text">
                      <i class="bi bi-lock"></i>
                    </span>
                    <input 
                      :type="showPassword ? 'text' : 'password'" 
                      class="form-control" 
                      id="password" 
                      v-model="form.password"
                      required
                      placeholder="Enter your password"
                    >
                    <button 
                      class="btn btn-outline-secondary" 
                      type="button"
                      @click="showPassword = !showPassword"
                    >
                      <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                  </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                  <div class="form-check">
                    <input 
                      type="checkbox" 
                      class="form-check-input" 
                      id="remember" 
                      v-model="form.remember"
                    >
                    <label class="form-check-label" for="remember">Remember me</label>
                  </div>
                  <router-link to="/forgot-password" class="text-primary text-decoration-none">
                    Forgot Password?
                  </router-link>
                </div>

                <!-- Submit Button -->
                <button 
                  type="submit" 
                  class="btn btn-primary w-100 mb-3"
                  :disabled="loading"
                >
                  <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                  Sign In
                </button>

                <!-- Social Login -->
                <!-- <div class="text-center mb-4">
                  <p class="text-muted mb-3">Or continue with</p>
                  <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-primary">
                      <i class="bi bi-google"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary">
                      <i class="bi bi-facebook"></i>
                    </button>
                  </div>
                </div> -->

                <!-- Register Link -->
                <div class="text-center">
                  <p class="mb-0">
                    Don't have an account? 
                    <router-link to="/register" class="text-primary text-decoration-none">
                      Sign up
                    </router-link>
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
import emitter from '../event-bus'


export default {
  name: 'Login',
  components: {
    Breadcrumb
  },
  data() {
    return {
      form: {
        email: '',
        password: '',
        remember: false
      },
      showPassword: false,
      loading: false,
      errorMessage: '',
      successMessage: ''
    }
  },
  methods: {
    async handleLogin() {
      this.loading = true
      this.errorMessage = ''
      this.successMessage = ''

      try {
        const response = await axios.post('/login', {
          email: this.form.email,
          password: this.form.password,
          remember: this.form.remember
        })

        const token = response.data.token
        const user = response.data.user

        // Store token in localStorage
        localStorage.setItem('auth_token', token)
        localStorage.setItem('user', JSON.stringify(user))

        // Optional: Set Axios default for future requests
        // axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

        this.successMessage = 'Login successful! Redirecting...'
        emitter.emit('login');

        setTimeout(() => {
          this.$router.push('/')
        }, 1000)

      } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
          this.errorMessage = error.response.data.message
        } else {
          this.errorMessage = 'Something went wrong. Please try again.'
        }
      } finally {
        this.loading = false
      }
    }
  }
}
</script>

<style scoped>
.login-page {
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

.btn-outline-primary {
  width: 40px;
  height: 40px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
}

.btn-outline-primary i {
  font-size: 1.2rem;
}
</style>
