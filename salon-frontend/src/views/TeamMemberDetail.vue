<template>
  <div class="team-member-detail">
    <!-- <div v-if="!loading && Object.values(member).length === 0" class="text-center text-muted py-5">
  No Members Found
</div> -->
    <div class="container" v-if="!loading ">
      <Breadcrumb :items="['Team', member.name]" />

      <div class="row align-items-center">
        <div class="col-lg-4">
          <img :src="$getImageUrl(member.image)" :alt="member.name" class="img-fluid rounded" />
        </div>
        <div class="col-lg-8 member-info">
          <h1>{{ member.name }}</h1>
          <p class="position">{{ member.category }}</p>

          <div class="social-links">
            <a v-if="member.instagram" :href="member.instagram" class="text-primary" target="_blank">
              <i class="bi bi-instagram"></i>
            </a>
            <a v-if="member.facebook" :href="member.facebook" class="text-primary" target="_blank">
              <i class="bi bi-facebook"></i>
            </a>
            <a v-if="member.linkedin" :href="member.linkedin" class="text-primary" target="_blank">
              <i class="bi bi-linkedin"></i>
            </a>
          </div>

          <p class="bio">{{ member.description }}</p>

          <div class="expertise" v-if="member.expertise?.length">
            <h3>Expertise</h3>
            <ul>
              <li v-for="(skill, index) in member.expertise" :key="index">
                <i class="bi bi-check-circle-fill text-primary me-2"></i> {{ skill.point }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Loader -->
    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <!-- Recent Work -->
    <div class="recent-work" v-if="!loading">
      <div class="container">
        <h2>Recent Work</h2>
        <div class="row g-4 justify-content-center text-center"
          v-if="!member.recent_works || member.recent_works.length === 0">
          <div class="col-12">
            <h4 class="text-muted">No Recent Works Found</h4>
          </div>
        </div>
        <div class="row g-4" v-else>
          <div v-for="(work, index) in member.recent_works" :key="index" class="col-md-6 col-lg-4">
            <div class="work-card">
              <img :src="$getImageUrl(work.image)" :alt="work.title" class="img-fluid" />
              <div class="work-info">
                <h4>{{ work.title }}</h4>
                <p>{{ work.description }}</p>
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
  name: 'TeamMemberDetail',
  components: { Breadcrumb },
  data() {
    return {
      member: {},
      loading: true,
    }
  },
  mounted() {
    const memberId = this.$route.params.id;
    this.fetchMember(memberId);
  },
  methods: {
    async fetchMember(id) {
      this.loading = true;
      try {
        const response = await axios.get(`/team/${id}`);
        this.member = response.data.data;
      } catch (error) {
        console.error('Error fetching member:', error);
      } finally {
        this.loading = false;
      }
    }
  }
}
</script>


<style scoped>
.team-member-detail {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.member-hero {
  padding: 6rem 0 4rem;
  background-color: #f8f9fa;
}

.member-image {
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.member-image img {
  width: 100%;
  height: auto;
  display: block;
}

.member-info {
  padding: 2rem;
}

.member-info h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
  color: #333;
}

.member-info .position {
  color: var(--bs-primary);
  font-size: 1.2rem;
  margin-bottom: 1rem;
}

.social-links {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.social-links a {
  font-size: 1.5rem;
  transition: transform 0.3s ease;
}

.social-links a:hover {
  transform: translateY(-3px);
}

.member-info .bio {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #666;
  margin-bottom: 2rem;
}

.expertise h3 {
  font-size: 1.4rem;
  margin-bottom: 1rem;
  color: #333;
}

.expertise ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.expertise li {
  margin-bottom: 0.8rem;
  font-size: 1.1rem;
  color: #666;
}

.recent-work {
  padding: 4rem 0;
  background-color: white;
}

.recent-work h2 {
  text-align: center;
  margin-bottom: 3rem;
  color: #333;
}

.work-card {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.work-card:hover {
  transform: translateY(-5px);
}

.work-card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.work-info {
  padding: 1.5rem;
}

.work-info h4 {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
  color: #333;
}

.work-info p {
  color: #666;
  margin: 0;
}


@media (max-width: 768px) {
  .member-hero {
    padding: 4rem 0 2rem;
  }

  .member-info {
    padding: 1rem;
    text-align: center;
  }

  .member-info h1 {
    font-size: 2rem;
  }

  .social-links {
    justify-content: center;
  }

  .book-content h2 {
    font-size: 2rem;
  }
}
</style> 