<template>
  <section id="team" class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="display-4 fw-bold" data-aos="fade-up">Our Team</h2>
        <p class="lead text-muted" data-aos="fade-up" data-aos-delay="200">
          Meet our talented professionals
        </p>
      </div>

      <!-- Loading Component -->
      <!-- <div v-if="loading" class="text-center">
        <Loading />
      </div> -->
      <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

      <!-- Error Message -->
      <!-- <div v-else-if="error" class="alert alert-danger text-center">
        {{ error }}
      </div> -->

      <!-- Team Members -->
      <div v-else class="row g-4">
        <div v-for="(member, index) in teamMembers" :key="index" 
             class="col-md-6 col-lg-3"
             data-aos="fade-up" :data-aos-delay="index * 100">
          <div class="card border-0 shadow-sm h-100">
            <img :src="$getImageUrl(member.image)" :alt="member.name" class="card-img-top">
            <div class="card-body text-center p-4">
              <h3 class="card-title h5 mb-1">{{ member.name }}</h3>
              <p class="text-primary mb-4">{{ member.category }}</p>
              
              <!-- Social Media Links -->
              <div class="d-flex justify-content-center gap-3">
                <a v-if="member.facebook" :href="member.facebook" target="_blank" class="text-muted text-decoration-none">
                  <i class="bi bi-facebook"></i>
                </a>
                <a v-if="member.instagram" :href="member.instagram" target="_blank" class="text-muted text-decoration-none">
                  <i class="bi bi-instagram"></i>
                </a>
                <a v-if="member.linkedin" :href="member.linkedin" target="_blank" class="text-muted text-decoration-none">
                  <i class="bi bi-linkedin"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-5">
        <router-link to="/team" class="btn btn-primary">
          View All Team Members
        </router-link>
      </div>
    </div>
  </section>
</template>

<script>
import Loading from './Loading.vue';

export default {
  name: 'Team',
  components: { Loading },
  data() {
    return {
      teamMembers: [],
      loading: false,
      error: null
    };
  },
  mounted() {
    this.fetchTeam();
  },
  methods: {
    async fetchTeam() {
      this.loading = true;
      this.error = null;

      try {
        const response = await axios.get('/featured-teams');
        this.teamMembers = response.data.data;
      } catch (err) {
        this.error = 'Failed to load team members';
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>

<style scoped>
.card {
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card-img-top {
  height: 300px;
  object-fit: cover;
}

.bi {
  font-size: 1.2rem;
  transition: color 0.3s ease;
}

.bi:hover {
  color: var(--bs-primary);
}
</style>
