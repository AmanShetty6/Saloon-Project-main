<template>
  <div class="gallery-page">
    <Breadcrumb :items="['Gallery']" />

    <!-- Gallery Hero -->
    <div class="gallery-hero">
      <div class="hero-content">
        <h1>Our Gallery</h1>
        <p>Explore our collection of stunning transformations and beautiful moments</p>
      </div>
    </div>

    <!-- Loader -->
    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <!-- Gallery Grid -->
    <div v-else class="gallery-grid">
      <div class="container">
        <div class="row g-4">
          <div
            v-for="(image, index) in galleryImages"
            :key="index"
            class="col-md-4 col-lg-3"
          >
            <div
              class="gallery-item animate-in"
              @click="openLightbox(index)"
              :style="{ animationDelay: index * 0.1 + 's' }"
            >
              <img :src="$getImageUrl(image.image)" :alt="image.title" />
              <div class="gallery-overlay">
                <h4>{{ image.title }}</h4>
                <p>{{ image.description }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Lightbox -->
    <div v-if="lightboxOpen" class="lightbox" @click.self="closeLightbox">
      <div class="lightbox-content">
        <button class="close-btn" @click="closeLightbox">&times;</button>
        <button
          class="nav-btn prev"
          @click.stop="prevImage"
          v-if="currentImageIndex > 0"
        >
          <i class="bi bi-chevron-left"></i>
        </button>
        <img :src="$getImageUrl(currentImage.image)" :alt="currentImage.title" />
        <button
          class="nav-btn next"
          @click.stop="nextImage"
          v-if="currentImageIndex < galleryImages.length - 1"
        >
          <i class="bi bi-chevron-right"></i>
        </button>
        <div class="lightbox-caption">
          <h3>{{ currentImage.title }}</h3>
          <p>{{ currentImage.description }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Breadcrumb from '../components/Breadcrumb.vue'


export default {
  name: 'Gallery',
  components: {
    Breadcrumb
  },
  data() {
    return {
      loading: true,
      lightboxOpen: false,
      currentImageIndex: 0,
      galleryImages: []
    }
  },
  computed: {
    currentImage() {
      return this.galleryImages[this.currentImageIndex]
    }
  },
  mounted() {
    this.fetchGalleryImages()
  },
  methods: {
    async fetchGalleryImages() {
      try {
        const response = await axios.get('/gallery-images')
        this.galleryImages = response.data
      } catch (error) {
        console.error('Failed to fetch gallery images:', error)
      } finally {
        this.loading = false
      }
    },
    openLightbox(index) {
      this.currentImageIndex = index
      this.lightboxOpen = true
      document.body.style.overflow = 'hidden'
    },
    closeLightbox() {
      this.lightboxOpen = false
      document.body.style.overflow = ''
    },
    prevImage() {
      if (this.currentImageIndex > 0) {
        this.currentImageIndex--
      }
    },
    nextImage() {
      if (this.currentImageIndex < this.galleryImages.length - 1) {
        this.currentImageIndex++
      }
    }
  }
}
</script>

<style scoped>
.gallery-page {
  min-height: 100vh;
}

.gallery-hero {
  background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
    url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e');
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

.gallery-grid {
  padding: 4rem 0;
  background-color: #f8f9fa;
}

.gallery-item {
  position: relative;
  border-radius: 10px;
  overflow: hidden;
  cursor: pointer;
  aspect-ratio: 1;
  opacity: 0;
  transform: translateY(20px);
}

.gallery-item.animate-in {
  animation: fadeInUp 0.5s ease forwards;
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.gallery-item:hover img {
  transform: scale(1.05);
}

.gallery-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 1.5rem;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
  color: white;
  transform: translateY(100%);
  transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
  transform: translateY(0);
}

.gallery-overlay h4 {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
}

.gallery-overlay p {
  font-size: 0.9rem;
  margin: 0;
  opacity: 0.9;
}

/* Lightbox */
.lightbox {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.9);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.lightbox-content {
  position: relative;
  max-width: 90%;
  max-height: 90vh;
}

.lightbox-content img {
  max-width: 100%;
  max-height: 90vh;
  object-fit: contain;
}

.close-btn {
  position: absolute;
  top: -40px;
  right: 0;
  background: none;
  border: none;
  color: white;
  font-size: 2rem;
  cursor: pointer;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: white;
  font-size: 2rem;
  cursor: pointer;
  padding: 1rem;
}

.nav-btn.prev {
  left: -60px;
}

.nav-btn.next {
  right: -60px;
}

.lightbox-caption {
  position: absolute;
  bottom: -40px;
  left: 0;
  right: 0;
  text-align: center;
  color: white;
}

.lightbox-caption h3 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
}

.lightbox-caption p {
  font-size: 1rem;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .gallery-hero {
    height: 300px;
  }

  .hero-content h1 {
    font-size: 2.5rem;
  }

  .hero-content p {
    font-size: 1rem;
  }

  .nav-btn {
    font-size: 1.5rem;
  }

  .nav-btn.prev {
    left: -40px;
  }

  .nav-btn.next {
    right: -40px;
  }
}
</style>
