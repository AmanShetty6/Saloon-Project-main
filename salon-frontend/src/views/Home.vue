<template>
  <div class="min-vh-100">
    <main>
      <HeroSlider />
      <Services />
      <Gallery />
      <Team />
      <Testimonials />
      <FeaturedProducts />
    </main>
  </div>
</template>

<script>
import HeroSlider from '../components/HeroSlider.vue'
import Services from '../components/Services.vue'
import Gallery from '../components/Gallery.vue'
import Team from '../components/Team.vue'
import Testimonials from '../components/Testimonials.vue'
import FeaturedProducts from '../components/FeaturedProducts.vue'
import AOS from 'aos'
import 'aos/dist/aos.css'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-icons/font/bootstrap-icons.css'

export default {
  name: 'Home',
  components: {
    HeroSlider,
    Services,
    Gallery,
    Team,
    Testimonials,
    FeaturedProducts
  },
  mounted() {
    AOS.init({
      duration: 1000,
      once: true
    })
  },
  data() {
    return {
      featuredProducts: [
        {
          id: 1,
          name: 'Professional Hair Shampoo',
          description: 'Nourishing shampoo for healthy, shiny hair',
          price: 24.99,
          originalPrice: 29.99,
          discount: 17,
          image: 'https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=500'
        },
        {
          id: 2,
          name: 'Hydrating Face Cream',
          description: 'Moisturizing cream for all skin types',
          price: 29.99,
          image: 'https://images.unsplash.com/photo-1571875257727-256c39da42af?w=500'
        },
        {
          id: 3,
          name: 'Professional Hair Dryer',
          description: 'Advanced hair dryer with multiple settings',
          price: 49.98,
          originalPrice: 59.99,
          discount: 17,
          image: 'https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=500'
        }
      ]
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

.featured-products {
  background-color: #f8f9fa;
}

.card {
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card-img-top {
  height: 200px;
  object-fit: cover;
}

.badge {
  font-size: 0.8rem;
  padding: 0.5em 0.75em;
}

.btn-outline-primary {
  color: var(--bs-primary);
  border-color: var(--bs-primary);
}

.btn-outline-primary:hover {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
  color: white;
}
</style> 