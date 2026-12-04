<template>
  <div class="service-details">
    <Breadcrumb :items="['Services', service?.name]" />

    <!-- <div v-if="loading">
      <Loading />
    </div> -->
    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <div v-else-if="service!=null">
      <div class="service-hero">
        <img :src="$getImageUrl(service.image)" :alt="service.name">
        <div class="hero-content">
          <div class="container">
            <h1>{{ service.title }}</h1>
            <p class="price">Starting from ₹{{ service.price }}</p>
          </div>
        </div>
      </div>

      <div class="service-content">
        <div class="container">
          <div class="row">
            <div class="col-lg-8">
              <div class="description mb-5">
                <h2>About This Service</h2>
                <p>{{ service.description }}</p>
              </div>

              <div class="details mb-5">
                <h2>What's Included</h2>
                <ul>
                  <li v-for="(item, index) in service.includes" :key="index">
                    {{ item.point }}
                  </li>
                </ul>
              </div>

              <div class="duration mb-5">
                <h2>Duration</h2>
                <p>{{ service.duration }}</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="booking-section">
                <h2>Book This Service</h2>
                <p>Ready to experience this service? Book your appointment now!</p>
                <button class="btn-book" @click="bookAppointment">
                  <i class="bi bi-calendar-check me-2"></i>Book Appointment
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else class="text-center py-5">
      <i class="bi bi-book-x display-1 text-muted mb-3"></i>
      <h3 class="h5 mb-3">Service not found</h3>
      <!-- <router-link to="/products" class="btn btn-primary">
        Continue Shopping
      </router-link> -->
    </div>

  </div>
</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'
import Loading from '../components/Loading.vue'

export default {
  name: 'ServiceDetails',
  components: {
    Breadcrumb,
    Loading
  },
  props: {
    id: {
      type: [String, Number],
      required: true
    }
  },
  data() {
    return {
      service: null,
      loading: true
    }
  },
  mounted() {
    this.fetchServiceDetails(this.$route.params.id),
    console.log('Route ID:', this.$route.params.id)
  },
  methods: {
    async fetchServiceDetails(id) {
      this.loading = true
      try {
        const response = await axios.get(`/services/${id}`)
        this.service = response.data
      } catch (error) {
        console.error('Error fetching service details:', error)
      } finally {
        this.loading = false
      }
    },
    bookAppointment() {
      this.$router.push('/book');
    }
  }
}
</script>

<style scoped>
.service-details {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.service-hero {
  position: relative;
  height: 500px;
  margin-bottom: 3rem;
  overflow: hidden;
}

.service-hero img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.hero-content {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 4rem 0;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
  color: white;
}

.hero-content h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
  font-weight: 700;
}

.price {
  font-size: 1.8rem;
  font-weight: 600;
  margin: 0;
}

.service-content {
  padding: 4rem 0;
  background-color: #f8f9fa;
  flex: 1;
}

.service-content h2 {
  font-size: 1.8rem;
  color: #333;
  margin-bottom: 1.5rem;
  font-weight: 600;
}

.description p {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #666;
}

.details ul {
  list-style: none;
  padding: 0;
}

.details li {
  padding: 0.8rem 0;
  color: #666;
  position: relative;
  padding-left: 2rem;
  font-size: 1.1rem;
}

.details li::before {
  content: '✓';
  color: var(--bs-primary);
  position: absolute;
  left: 0;
  font-weight: bold;
}

.duration p {
  font-size: 1.2rem;
  color: #666;
  margin: 0;
}

.booking-section {
  background-color: white;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 100px;
}

.booking-section h2 {
  font-size: 1.5rem;
  margin-bottom: 1rem;
}

.booking-section p {
  color: #666;
  margin-bottom: 1.5rem;
}

.btn-book {
  width: 100%;
  background-color: var(--bs-primary);
  color: white;
  border: none;
  padding: 1rem;
  font-size: 1.1rem;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-book:hover {
  background-color: #ff3357;
  transform: translateY(-2px);
}

@media (max-width: 768px) {
  .service-hero {
    height: 400px;
  }

  .hero-content h1 {
    font-size: 2.5rem;
  }

  .price {
    font-size: 1.5rem;
  }

  .service-content {
    padding: 2rem 0;
  }

  .booking-section {
    position: static;
    margin-top: 2rem;
  }
}
</style> 