<template>
  <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
      <router-link class="navbar-brand" to="/">
        <img src="../assets/logo.png" alt="Salon Logo" height="40">
      </router-link>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <router-link class="nav-link" to="/">Home</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/services">Services</router-link>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="appointmentsDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              Appointments
            </a>
            <ul class="dropdown-menu" aria-labelledby="appointmentsDropdown">
              <li><router-link class="dropdown-item" to="/book">Book Appointment</router-link></li>
              <li><router-link class="dropdown-item" to="/status">Appointment Status</router-link></li>
              <li><router-link class="dropdown-item" to="/invoice">Invoice</router-link></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Products
            </a>
            <ul class="dropdown-menu">
              <li><router-link class="dropdown-item" to="/products">All Products</router-link></li>
              <li><router-link class="dropdown-item" to="/orders">Order History</router-link></li>
            </ul>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/gallery">Gallery</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/team">Team</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/contact">Contact</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/book">Book Now</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link position-relative" to="/cart">
              <i class="bi bi-cart3"></i>
              <span v-if="cartItemCount > 0"
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ cartItemCount }}
              </span>
            </router-link>
          </li>
          <div v-if="toast.visible" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
            <div class="toast show bg-dark text-white" role="alert">
              <div class="toast-header bg-dark text-white">
                <strong class="me-auto">{{ toast.title }}</strong>
                <button type="button" class="btn-close btn-close-white" @click="toast.visible = false"></button>
              </div>
              <div class="toast-body">
                {{ toast.message }}
              </div>
            </div>
          </div>
          <li v-if="!isAuthenticated" class="nav-item">
            <router-link class="nav-link" to="/login">Login</router-link>
          </li>
          <li v-if="!isAuthenticated" class="nav-item">
            <router-link class="nav-link" to="/register">Register</router-link>
          </li>
          <li v-if="isAuthenticated" class="nav-item dropdown">
            <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-bell fs-5"></i>
              <span v-if="notifications.length > 0"
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ notifications.length }}
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notificationDropdown"
              style="width: 300px;">
              <li v-if="notifications.length === 0" class="dropdown-item text-center text-muted py-3">
                No new notifications
              </li>
              <li v-for="(note, index) in notifications" :key="index" class="dropdown-item border-bottom small">
                <div class="d-flex align-items-center" @click="markAsRead(note.id)">
                  <!-- Dynamically load the icon for each notification -->
                  <i :class="['me-2', note.icon]"></i>
                  <div>
                    <strong>{{ note.details }}</strong><br>
                    <span class="text-muted">{{ note.content }}</span>
                  </div>
                </div>
              </li>
            </ul>
          </li>
          <li v-if="isAuthenticated" class="nav-item">
            <a href="#" class="nav-link" @click.prevent="logout">Logout</a>
          </li>

        </ul>
      </div>
    </div>
  </nav>
</template>

<script>
import emitter from '../event-bus';
import echo from '@/plugins/echo';
export default {
  name: 'Header',
  data() {
    return {
      cartItemCount: 0,
      hasInteracted: false,
      notificationSound: new Audio('/notification.mp3'),
      isAuthenticated: false,
      user: null,
      notifications: [],
      audioUnlocked: false,
      toast: {
      visible: false,
      title: '',
      message: ''
    }
    }
  },
  mounted() {
    window.addEventListener('click', this.enableSoundPlayback, { once: true });
  window.addEventListener('keydown', this.enableSoundPlayback, { once: true });
  this.preloadAudio();

    emitter.on('login', () => {
      const token = localStorage.getItem('auth_token')
      if (token) {
        this.isAuthenticated = true;
        this.fetchNotifications();
        this.setupWebSocket();
        this.requestNotificationPermission();
        this.fetchCartCount();
      }

    });
    emitter.on('cart',()=>{
      const token = localStorage.getItem('auth_token')
      if (token) {
        this.fetchCartCount();
      }
    });
    const token = localStorage.getItem('auth_token')
    // const user = localStorage.getItem('user')

    if (token) {
      this.isAuthenticated = true;
      this.fetchNotifications();
      this.setupWebSocket();
      this.requestNotificationPermission();
      this.fetchCartCount();
      // console.log(this.isAuthenticated)
      // this.user = JSON.parse(user)
    }

  },
  methods: {
    handleUserInteraction() {
    this.hasInteracted = true;
    console.log('fsdcs')
  },
    showToast(title, message) {
    this.toast.title = title;
    this.toast.message = message;
    this.toast.visible = true;

    setTimeout(() => {
      this.toast.visible = false;
    }, 3000); // auto-close after 3 seconds
  },
    fetchNotifications() {
      axios.get('/user/notifications')
        .then(response => {
          this.notifications = response.data.notifications
        })
        .catch(error => {
          console.error('Error fetching notifications:', error)
        })
    },

    markAsRead(id) {
      axios.post(`/user/notifications/${id}/read`)
        .then(response => {
          if (response.data.success) {
            const notification = this.notifications.find(n => n.id === id)
            if (notification) {
              notification.read_at = new Date().toISOString() // Mark as read on the frontend
            }
          }
        })
        .catch(error => {
          console.error('Error marking notification as read:', error)
        })
    },
    preloadAudio() {
      // Create and load audio element silently
      //this.notificationSound = new Audio('/notification.mp3');
      // this.notificationSound.load().catch(err => {
      //   console.warn('Audio preload failed:', err);
      // });
    },
    enableSoundPlayback() {
      // Verify we have an audio element
      if (!this.notificationSound) {
        this.preloadAudio();
      }
      
      // Play silent audio to prime the audio context
      const playPromise = this.notificationSound.play();
      
      if (playPromise !== undefined) {
        playPromise
          .then(() => {
            this.audioUnlocked = true;
            console.log('🔊 Audio playback enabled');
            this.notificationSound.pause();
            this.notificationSound.currentTime = 0;
          })
          .catch(err => {
            console.warn('Audio priming failed:', err);
          });
      }
    },

    // playNotificationSound() {
    //   if (!this.audioUnlocked || !this.notificationSound) {
    //     console.log('🔇 Audio not ready or user hasn’t interacted');
    //     return;
    //   }

    //   this.notificationSound.currentTime = 0;
    //   // this.notificationSound.play().catch(err => {
    //   //   console.warn('⚠️ Failed to play sound:', err);
    //   //   this.audioUnlocked = false;
    //   // });
    // },

    setupWebSocket() {
    const customer = JSON.parse(localStorage.getItem('user'));
    const userId = customer?.id;

    if (userId) {
      console.log('🔌 Setting up WebSocket...');

      echo.private(`notifications.${userId}`)
        .listen('.new-notification', (data) => {
          const notification = data.notification;
          console.log('📬 WebSocket Event Received:', notification);

          this.notifications.unshift(notification);
          this.showToast(notification.details, notification.content);
          this.triggerSystemNotification(notification.details, notification.content);
        })
        .error((err) => {
          console.error('❌ WebSocket error:', err);
        });
    }
  },
    requestNotificationPermission() {
      if ("Notification" in window && Notification.permission !== "granted") {
        Notification.requestPermission().then((permission) => {
          console.log("Notification permission:", permission);
        });
      }
    },
    triggerSystemNotification(title, message) {
      if ("Notification" in window && Notification.permission === "granted") {
        new Notification(title, {
          body: message,
        });
        this.playNotificationSound();
      }
    },
    async fetchCartCount()
    {
        try{
          const response=await axios.get('/cart-count');
          console.log(response.data.count)
          this.cartItemCount = response.data.count;
        }catch(error)
        {
          console.log(error);
        }
       
    },

    logout() {
      const token = localStorage.getItem('auth_token')
      console.log(token)

      axios.post('/customer/logout', {},)
        .then(response => {
          alert(response.data.message)
          localStorage.removeItem('auth_token')
          localStorage.removeItem('user')
          this.isAuthenticated = false
          this.$router.push('/login')
        })
        .catch(error => {
          console.error('Logout failed:', error)
          alert('Failed to logout. Please try again.')
        })
    }
  }
}

</script>

<style scoped>
.dropdown-menu {
  max-height: 300px;
  overflow-y: auto;
}

.dropdown-item:hover {
  background-color: #f8f9fa;
}

.navbar {
  padding: 1rem 0;
}

.nav-link {
  font-weight: 500;
  color: #333;
  transition: color 0.3s ease;
}

.nav-link:hover {
  color: var(--bs-primary);
}

.btn-primary {
  background-color: #ff4d8d;
  border-color: #ff4d8d;
}

.btn-primary:hover {
  background-color: #ff3380;
  border-color: #ff3380;
}
</style>