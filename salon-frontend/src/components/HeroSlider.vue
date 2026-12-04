<template>
  <section id="home" class="hero-section">
    <swiper
      :modules="[SwiperAutoplay, SwiperPagination, SwiperNavigation]"
      :slides-per-view="1"
      :loop="true"
      :autoplay="{
        delay: 5000,
        disableOnInteraction: false,
      }"
      :pagination="{ clickable: true }"
      :navigation="true"
      class="hero-slider"
    >
      <swiper-slide v-for="(slide, index) in slides" :key="index">
        <div class="hero-slide" :style="{ backgroundImage: `url(${slide.image})` }">
          <div class="container h-100">
            <div class="row h-100 align-items-center">
              <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-4 fw-bold mb-4" data-aos="fade-up">{{ slide.title }}</h1>
                <p class="lead mb-5" data-aos="fade-up" data-aos-delay="200">{{ slide.description }}</p>
               <router-link to="/book">  <button class="btn btn-light btn-lg rounded-pill px-5" data-aos="fade-up" data-aos-delay="400">
                Book Now
                </button></router-link>
              </div>
            </div>
          </div>
        </div>
      </swiper-slide>
    </swiper>
   
  </section>
</template>

<script>
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination, Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';

export default {
  name: 'HeroSlider',
  components: {
    Swiper,
    SwiperSlide,
  },
  data() {
    return {
      SwiperAutoplay: Autoplay,
      SwiperPagination: Pagination,
      SwiperNavigation: Navigation,
      slides: [
        {
          image: 'https://images.unsplash.com/photo-1695173122226-3a932002ab33?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
          title: 'Discover your best look at Edge Salon',
          description: 'Where style meets sophistication. At Edge, we don’t just cut hair—we shape your identity'
        },
        {
          image: 'https://images.unsplash.com/photo-1514336937476-a5b961020a5c?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
          title: 'Professional Hair Care',
          description: 'Expert styling and treatments'
        },
        {
          image: 'https://images.unsplash.com/photo-1521490683712-35a1cb235d1c?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
          title: 'Spa & Wellness',
          description: 'Relax and rejuvenate your senses'
        }
      ]
    }
  }
}
</script>

<style scoped>
.hero-section {
  margin-top: 76px;
}

.hero-slider {
  height: calc(100vh - 76px);
}

.hero-slide {
  height: 100%;
  background-size: cover;
  background-position: center;
  position: relative;
}

.hero-slide::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
}

.hero-slide .container {
  position: relative;
  z-index: 1;
}

:deep(.swiper-button-next),
:deep(.swiper-button-prev) {
  color: white;
}

:deep(.swiper-pagination-bullet) {
  background: white;
}

:deep(.swiper-pagination-bullet-active) {
  background: var(--bs-primary);
}
</style> 