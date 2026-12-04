<template>
  <div class="services-page">
    <Breadcrumb :items="['Services']" />

    <!-- Hero Section -->
    <div class="services-hero">
      <div class="hero-content">
        <h1>Our Services</h1>
        <p>Discover our range of professional beauty services designed to enhance your natural beauty</p>
      </div>
    </div>

    <!-- Search Section -->
    <div class="search-section">
      <div class="container">
        <div class="search-box">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control border-start-0" v-model="searchQuery"
              placeholder="Search services...">
          </div>
          <div class="filter-options">
            <select class="form-select" v-model="priceFilter" @change="fetchServices">
              <option value="">All Prices</option>
              <option value="0-50">Under ₹50</option>
              <option value="50-100">₹50 - ₹100</option>
              <option value="100+">Over ₹100</option>
            </select>
            <select class="form-select" v-model="durationFilter" @change="fetchServices">
              <option value="">All Durations</option>
              <option value="short">Under 1 hour</option>
              <option value="medium">1-2 hours</option>
              <option value="long">Over 2 hours</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Services Grid -->
    <div class="services-grid">
      <div class="container">
        <!-- <Loading v-if="loading" /> -->
        <div v-if="loading" class="text-center my-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
        <div v-else-if="services.length === 0" class="no-results text-center py-5">
          <i class="bi bi-search display-1 text-muted mb-3"></i>
          <h3>No services found</h3>
          <p class="text-muted">Try adjusting your search criteria</p>
        </div>
        <div v-else class="row g-4">
          <div v-for="(service,index) in services" :key="index" class="col-md-6 col-lg-4">
            <div class="service-card" @click="navigateToService(service.id)">
              <div class="service-image">
                <img :src="$getImageUrl(service.image)" :alt="service.name">
                <div class="service-overlay">
                  <span class="service-price">From ₹{{ service.price }}</span>
                </div>
              </div>
              <div class="service-content">
                <h3>{{ service.title }}</h3>
                <p>{{ truncateText(service.description,150) }}</p>
                <div class="service-meta">
                  <span class="duration">
                    <i class="bi bi-clock"></i> {{ service.duration }}
                  </span>
                  <button class="btn-book">Book Now</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <!-- <nav v-if="totalPages > 1">
          <ul class="pagination">
            <li :class="{ 'disabled': currentPage === 1 }">
              <button @click="changePage(currentPage - 1)">Previous</button>
            </li>
            <li v-for="page in totalPages" :key="page" :class="{ 'active': currentPage === page }">
              <button @click="changePage(page)">{{ page }}</button>
            </li>
            <li :class="{ 'disabled': currentPage === totalPages }">
              <button @click="changePage(currentPage + 1)">Next</button>
            </li>
          </ul>
        </nav> -->

        <nav v-if="totalPages > 1" class="mt-5">
                <ul class="pagination justify-content-center">
                  <li class="page-item" :class="{ disabled: currentPage === 1 }">
                    <a class="page-link rounded-pill px-3" href="#"
                    @click="changePage(currentPage - 1)">
                      <i class="bi bi-chevron-left"></i> Prev
                    </a>
                  </li>

                  <li v-for="page in totalPages" :key="page" class="page-item"
                    :class="{ active: currentPage === page }">
                    <a class="page-link rounded-pill mx-1" href="#" @click="changePage(page)">
                      {{ page }}
                    </a>
                  </li>

                  <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                    <a class="page-link rounded-pill px-3" href="#"
                    @click="changePage(currentPage + 1)">
                      Next <i class="bi bi-chevron-right"></i>
                    </a>
                  </li>
                </ul>
              </nav>
      </div>
    </div>
  </div>
</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'
import Loading from '../components/Loading.vue'
import { debounce } from 'lodash'

export default {
  name: 'Services',
  components: { Breadcrumb, Loading },
  data() {
    return {
      searchQuery: '',
      priceFilter: '',
      durationFilter: '',
      services: [],
      loading: false,
      currentPage: 1,
      totalPages: 1
    }
  },
  mounted() {
    this.fetchServices()
  },
  created() {
    // Debounce the fetchServices method to optimize API calls
    this.debouncedFetchServices = debounce(this.fetchServices, 1000)
  },
  methods: {
    truncateText(text, length) {
      if (!text) return '';
      return text.length > length ? text.substring(0, length) + '...' : text;
    },
    async fetchServices() {
      this.loading = true
      try {
        const response = await axios.get('/services', {
          params: {
            search: this.searchQuery,
            price: this.priceFilter,
            duration: this.durationFilter,
            page: this.currentPage
          }
        })
        this.services = response.data.data
        this.totalPages = response.data.last_page
      } catch (error) {
        console.error('Error fetching services:', error)
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page > 0 && page <= this.totalPages) {
        this.currentPage = page
        this.fetchServices()
      }
    },
    navigateToService(id) {
      this.$router.push(`/services/${id}`)
    }
  },
  watch: {
    searchQuery() {
      this.debouncedFetchServices(); // Use the debounced function
    },
    // priceFilter() {
    //   this.fetchServices();
    // },
    // durationFilter() {
    //   this.fetchServices();
    // }
  }
}
</script>

<style scoped>
.pagination .page-link {
  color: #0d6efd;
  border: 1px solid #dee2e6;
  background-color: #fff;
  transition: background-color 0.2s, color 0.2s;
}

.pagination .page-link:hover {
  background-color: #e9f3ff;
}

.pagination .page-item.active .page-link {
  background-color: #0d6efd;
  border-color: #0d6efd;
  color: white;
}

.pagination .page-item.disabled .page-link {
  color: #adb5bd;
  background-color: #f8f9fa;
  border-color: #dee2e6;
  pointer-events: none;
}
.services-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.services-hero {
  background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
              url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
  background-size: cover;
  background-position: center;
  height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
  margin-bottom: 4rem;
}

.hero-content h1 {
  font-size: 3.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.hero-content p {
  font-size: 1.2rem;
  max-width: 600px;
  margin: 0 auto;
}

.search-section {
  padding: 2rem 0;
  background-color: #f8f9fa;
  margin-bottom: 4rem;
}

.search-box {
  max-width: 800px;
  margin: 0 auto;
}

.input-group {
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
  overflow: hidden;
}

.input-group-text {
  border: none;
  color: #666;
}

.form-control {
  border: none;
  padding: 1rem;
}

.form-control:focus {
  box-shadow: none;
}

.filter-options {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.filter-options .form-select {
  flex: 1;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 0.5rem 1rem;
}

.services-grid {
  padding: 4rem 0;
  background-color: #f8f9fa;
}

.service-card {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.service-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.service-image {
  position: relative;
  height: 250px;
  overflow: hidden;
}

.service-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.service-card:hover .service-image img {
  transform: scale(1.05);
}

.service-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 1rem;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
  color: white;
}

.service-price {
  font-size: 1.2rem;
  font-weight: 600;
}

.service-content {
  padding: 1.5rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.service-content h3 {
  font-size: 1.4rem;
  margin-bottom: 0.8rem;
  color: #333;
}

.service-content p {
  color: #666;
  margin-bottom: 1rem;
  flex: 1;
}

.service-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
}

.duration {
  color: #666;
  font-size: 0.9rem;
}

.duration i {
  margin-right: 0.5rem;
  color: var(--bs-primary);
}

.btn-book {
  background-color: var(--bs-primary);
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

.btn-book:hover {
  background-color: #ff3357;
}

.features-section {
  padding: 4rem 0;
  background-color: white;
}

.feature-card {
  text-align: center;
  padding: 2rem;
  border-radius: 10px;
  background-color: #f8f9fa;
  transition: transform 0.3s ease;
}

.feature-card:hover {
  transform: translateY(-5px);
}

.feature-card i {
  font-size: 2.5rem;
  color: var(--bs-primary);
  margin-bottom: 1rem;
}

.feature-card h4 {
  font-size: 1.2rem;
  margin-bottom: 1rem;
  color: #333;
}

.feature-card p {
  color: #666;
  margin: 0;
}

.no-results {
  color: #666;
}

.no-results i {
  color: #ddd;
}

@media (max-width: 768px) {
  .services-hero {
    height: 300px;
  }

  .hero-content h1 {
    font-size: 2.5rem;
  }

  .hero-content p {
    font-size: 1rem;
  }

  .filter-options {
    flex-direction: column;
  }
}
</style> 