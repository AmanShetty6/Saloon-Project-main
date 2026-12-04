<template>
  <section id="services" class="py-5 bg-light">
    <div class="container">
      <!-- <Loading v-if="loading" /> -->
      <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
      <div v-else>
        <div class="text-center mb-5">
          <h2 class="display-4 fw-bold" data-aos="fade-up">Our Services</h2>
          <p class="lead text-muted" data-aos="fade-up" data-aos-delay="200">
            Discover our range of professional beauty services
          </p>
        </div>
        <div class="row g-4">
          <div v-for="(service, index) in services" :key="index" class="col-md-6 col-lg-4" data-aos="fade-up"
            :data-aos-delay="index * 100">
            <div class="card h-100 border-0 shadow-sm">
              <img :src="$getImageUrl(service.image)" class="card-img-top" :alt="service.title">
              <div class="card-body p-4">
                <h3 class="card-title h5 mb-3">{{ service.title }}</h3>
                <p class="card-text text-muted mb-4">
                  {{ truncateText(service.description, 100) }}
                </p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-primary fw-bold">₹{{ service.price }}</span>
                  <button class="btn btn-outline-primary rounded-pill">Book Now</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-5">
          <router-link to="/services" class="btn btn-primary">
            View All Services
          </router-link>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
// import axios from 'axios';
import Loading from './Loading.vue';

export default {
  name: 'Services',
  components: { Loading },
  data() {
    return {
      services: [],
      loading: true,
      error: null,
    };
  },
  async mounted() {
    await this.fetchServices();
  },
  methods: {
    async fetchServices() {
      this.loading = true;
      this.error = null;
      
      try {
        const response = await axios.get('/featured-services');
        this.services = response.data.data;
      } catch (err) {
        this.error = 'Failed to load services. Please try again.';
      } finally {
        this.loading = false;
      }
    },
    truncateText(text, length) {
      if (!text) return '';
      return text.length > length ? text.substring(0, length) + '...' : text;
    }
  }
};
</script>
