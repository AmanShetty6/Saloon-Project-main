<template>
     <div class="forgot-password">
          <Breadcrumb :items="['Forgot Paassword']" />
   <div class="container mt-5 pt-5">
       <div class="card shadow p-4 border-0" style="max-width: 500px; margin: auto;">
         <h3 class="text-center text-white bg-pink p-2 rounded mb-4">Forgot Password</h3>
   
         <div v-if="step === 1">
           <div class="form-group mb-3">
             <label>Email</label>
             <input v-model="email" type="email" class="form-control" placeholder="Enter your email" />
           </div>
           <button class="btn btn-pink w-100" @click="sendOtp" :disabled="loading">
             {{ loading ? 'Sending...' : 'Send OTP' }}
           </button>
         </div>
   
         <div v-if="step === 2">
           <div class="form-group mb-3">
             <label>Enter OTP</label>
             <input v-model="otp" type="text" maxlength="6" class="form-control" placeholder="Enter 6-digit OTP" />
           </div>
           <button class="btn btn-pink w-100" @click="verifyOtp" :disabled="loading">
             {{ loading ? 'Verifying...' : 'Verify OTP' }}
           </button>
         </div>
   
         <div v-if="step === 3">
           <div class="form-group mb-3">
             <label>New Password</label>
             <input v-model="password" type="password" class="form-control" placeholder="Enter new password" />
           </div>
           <div class="form-group mb-3">
             <label>Confirm Password</label>
             <input v-model="confirmPassword" type="password" class="form-control" placeholder="Confirm password" />
           </div>
           <button class="btn btn-pink w-100" @click="resetPassword" :disabled="loading">
             {{ loading ? 'Resetting...' : 'Reset Password' }}
           </button>
         </div>
   
         <div v-if="message" class="alert alert-info mt-3">{{ message }}</div>
       </div>
     </div>
</div>
   </template>
   
   <script>
import Breadcrumb from '../components/Breadcrumb.vue'
   
   export default {
     data() {
       return {
         step: 1,
         email: '',
         otp: '',
         password: '',
         confirmPassword: '',
         loading: false,
         message: ''
       }
     },
     components: {
       Breadcrumb
     },
     methods: {
       async sendOtp() {
         this.loading = true
         this.message = ''
         try {
           await axios.post('/forgot-password/request-otp', { email: this.email })
           this.step = 2
           this.message = 'OTP sent to your email.'
         } catch (error) {
           this.message = error.response?.data?.message || 'Error sending OTP.'
         } finally {
           this.loading = false
         }
       },
       async verifyOtp() {
         this.loading = true
         this.message = ''
         try {
           await axios.post('/forgot-password/verify-otp', {
             email: this.email,
             otp: this.otp
           })
           this.step = 3
           this.message = 'OTP verified. Please enter your new password.'
         } catch (error) {
           this.message = error.response?.data?.message || 'OTP verification failed.'
         } finally {
           this.loading = false
         }
       },
       async resetPassword() {
         if (this.password !== this.confirmPassword) {
           this.message = 'Passwords do not match.'
           return
         }
         this.loading = true
         this.message = ''
         try {
           await axios.post('/forgot-password/reset', {
             email: this.email,
             otp: this.otp,
             password: this.password,
             password_confirmation: this.confirmPassword
           })
           this.message = 'Password successfully reset.'
           this.step = 1
           this.email = this.otp = this.password = this.confirmPassword = ''
         } catch (error) {
           this.message = error.response?.data?.message || 'Reset failed.'
         } finally {
           this.loading = false
         }
       }
     }
   }
   </script>
   
   <style scoped>
   .forgot-password {
  min-height: 100vh;
  background-color: #f8f9fa;
}
   .bg-pink {
     background-color: #ff69b4;
   }
   .btn-pink {
     background-color: #ff69b4;
     color: white;
   }
   .btn-pink:hover {
     background-color: #ff1493;
   }
   </style>
   