<template>
  <div class="team-page">
    <Breadcrumb :items="['Team']" />

    <!-- Team Hero -->
    <div class="team-hero">
      <div class="hero-content">
        <h1>Our Team</h1>
        <p>Meet our talented team of beauty experts</p>
      </div>
    </div>

    <!-- Loading State -->
    <div class="text-center my-5" v-if="isLoading">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <!-- Team Grid -->
    <div class="team-grid" v-else>
      <div class="container">
        <div class="row g-4">
          <div v-for="(member, index) in teamMembers" 
               :key="member.id" 
               class="col-md-6 col-lg-4">
            <div class="team-card" 
                 @click="navigateToMember(member.id)"
                 :class="{ 'animate-in': true }"
                 :style="{ animationDelay: index * 0.1 + 's' }">
              <div class="member-image">
                <img :src="$getImageUrl(member.image)" :alt="member.name">
                <div class="member-overlay">
                  <div class="social-links">
                    <a v-if="member.instagram" :href="member.instagram" @click.prevent="navigateToMember(member.id)">
                      <i class="bi bi-instagram"></i>
                    </a>
                    <a v-if="member.facebook" :href="member.facebook" @click.prevent="navigateToMember(member.id)">
                      <i class="bi bi-facebook"></i>
                    </a>
                    <a v-if="member.linkedin" :href="member.linkedin" @click.prevent="navigateToMember(member.id)">
                      <i class="bi bi-linkedin"></i>
                    </a>
                  </div>
                </div>
              </div>
              <div class="member-info">
                <h3>{{ member.name }}</h3>
                <p class="position">{{ member.category }}</p>
                <p class="bio">{{ member.description }}</p>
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
  name: 'Team',
  components: {
    Breadcrumb
  },
  data() {
    return {
      teamMembers: [],
      isLoading: true
    }
  },
  methods: {
    async fetchTeamMembers() {
      try {
        const response = await axios.get('/team-members')
        this.teamMembers = response.data
      } catch (error) {
        console.error('Error fetching team members:', error)
      } finally {
        this.isLoading = false
      }
    },
    navigateToMember(id) {
      this.$router.push(`/team/${id}`)
    }
  },
  mounted() {
    this.fetchTeamMembers()
  }
}
</script>

<style scoped>
.team-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.team-hero {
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

.team-grid {
  padding: 4rem 0;
  background-color: #f8f9fa;
}

.team-card {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  opacity: 0;
  transform: translateY(20px);
}

.team-card.animate-in {
  animation: fadeInUp 0.5s ease forwards;
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.team-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.member-image {
  position: relative;
  height: 350px;
  overflow: hidden;
}

.member-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.team-card:hover .member-image img {
  transform: scale(1.05);
}

.member-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.team-card:hover .member-overlay {
  opacity: 1;
}

.social-links {
  display: flex;
  gap: 1rem;
}

.social-links a {
  color: white;
  font-size: 1.5rem;
  transition: transform 0.3s ease;
}

.social-links a:hover {
  transform: translateY(-3px);
  color: var(--bs-primary);
}

.member-info {
  padding: 1.5rem;
  text-align: center;
}

.member-info h3 {
  font-size: 1.4rem;
  margin-bottom: 0.5rem;
  color: #333;
}

.member-info .position {
  color: var(--bs-primary);
  font-weight: 500;
  margin-bottom: 0.8rem;
}

.member-info .bio {
  color: #666;
  font-size: 0.9rem;
  margin: 0;
}

@media (max-width: 768px) {
  .team-hero {
    height: 300px;
  }

  .hero-content h1 {
    font-size: 2.5rem;
  }

  .hero-content p {
    font-size: 1rem;
  }

  .member-image {
    height: 300px;
  }
}
</style> 