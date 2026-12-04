<template>
  <section id="gallery" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="display-4 fw-bold" data-aos="fade-up">Our Gallery</h2>
        <p class="lead text-muted" data-aos="fade-up" data-aos-delay="200">
          Take a look at our beautiful work
        </p>
      </div>

      <!-- <div v-if="loading" class="text-center">
        <Loading />
      </div> -->
      <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

      <!-- <div v-else-if="error" class="text-center text-danger">
        {{ error }}
      </div> -->

      <div v-else class="row g-4">
        <div v-for="(image, index) in galleryImages" :key="index" 
             class="col-md-6 col-lg-3"
             data-aos="fade-up" :data-aos-delay="index * 100">
          <div class="gallery-item position-relative overflow-hidden rounded-3">
            <img :src="$getImageUrl(image.image)" :alt="image.title" class="img-fluid w-100">
            <div class="gallery-overlay">
              <h3 class="text-white h5 mb-0">{{ image.title }}</h3>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-5">
        <router-link to="/gallery" class="btn btn-primary">
          View All Gallery
        </router-link>
      </div>
    </div>
  </section>
</template>

<script>
import Loading from './Loading.vue';

export default {
  name: 'Gallery',
  components: { Loading },
  data() {
    return {
      galleryImages: [],
      loading: false,
      error: null,
    };
  },
  mounted() {
    this.fetchGallery();
  },
  methods: {
    async fetchGallery() {
      this.loading = true;
      this.error = null;
      try {
        const response = await axios.get('/featured-gallery'); 
        this.galleryImages = response.data.data;
      } catch (err) {
        this.error = 'Failed to load gallery. Please try again.';
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>

<style scoped>
.gallery-item {
  aspect-ratio: 1;
  cursor: pointer;
}

.gallery-item img {
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.gallery-overlay {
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

.gallery-item:hover img {
  transform: scale(1.1);
}

.gallery-item:hover .gallery-overlay {
  opacity: 1;
}
</style>
