<template>
     <div class="min-vh-100">
       <Header />
       <router-view></router-view>
       <div class="cta-section">
         <div class="container">
           <div class="cta-content">
             <h2>Ready to Transform Your Look?</h2>
             <p>Book your appointment today and experience the luxury you deserve.</p>
             <button class="btn-book-large" @click="bookAppointment">
               <i class="bi bi-calendar-check me-2"></i>Book Your Appointment
             </button>
           </div>
         </div>
       </div>
   
       <Footer />
     </div>
   </template>
   
   <script>
   import Header from '../components/Header.vue'
   import Footer from '../components/Footer.vue'
   
   export default {
     name: 'App',
     components: {
      Header, Footer
     },
     methods : {
       bookAppointment() {
         this.$router.push('/book')
       }
     }
   }
   </script>
   
   <style>
   :root {
     --bs-primary: #ff4d8d;
     --bs-primary-rgb: 255, 77, 141;
   }
   
   html {
     scroll-behavior: smooth;
   }
   
   body {
     font-family: 'Inter', sans-serif;
     -webkit-font-smoothing: antialiased;
     -moz-osx-font-smoothing: grayscale;
   }
   
   .btn-primary {
     background-color: var(--bs-primary);
     border-color: var(--bs-primary);
   }
   
   .btn-primary:hover {
     background-color: #ff3380;
     border-color: #ff3380;
   }
   
   .text-primary {
     color: var(--bs-primary) !important;
   }
   
   .bg-primary {
     background-color: var(--bs-primary) !important;
   }
   .cta-section {
     padding: 4rem 0;
     background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                 url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
     background-size: cover;
     background-position: center;
     color: white;
     text-align: center;
   }
   
   .cta-content {
     max-width: 600px;
     margin: 0 auto;
   }
   
   .cta-content h2 {
     font-size: 2.5rem;
     margin-bottom: 1rem;
   }
   
   .cta-content p {
     font-size: 1.2rem;
     margin-bottom: 2rem;
   }
   
   .btn-book-large {
     background-color: var(--bs-primary);
     color: white;
     border: none;
     padding: 1rem 2rem;
     font-size: 1.2rem;
     border-radius: 8px;
     transition: all 0.3s ease;
   }
   
   .btn-book-large:hover {
     background-color: #ff3357;
     transform: translateY(-2px);
   }
   </style> 