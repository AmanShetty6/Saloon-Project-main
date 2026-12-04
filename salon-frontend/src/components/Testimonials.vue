<template>
  <section id="testimonials" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="display-4 fw-bold" data-aos="fade-up">What Our Clients Say</h2>
        <p class="lead text-muted" data-aos="fade-up" data-aos-delay="200">
          Read testimonials from our satisfied customers
        </p>
      </div>
      <swiper
        :modules="[SwiperAutoplay, SwiperPagination]"
        :slides-per-view="1"
        :space-between="30"
        :loop="true"
        :autoplay="{
          delay: 5000,
          disableOnInteraction: false,
        }"
        :pagination="{ clickable: true }"
        class="testimonials-slider"
        data-aos="fade-up"
      >
        <swiper-slide v-for="(testimonial, index) in testimonials" :key="index">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-5 text-center">
              <div class="mb-4">
                <img :src="testimonial.image" :alt="testimonial.name" class="rounded-circle" width="80" height="80">
              </div>
              <p class="card-text lead mb-4">{{ testimonial.text }}</p>
              <h3 class="card-title h5 mb-1">{{ testimonial.name }}</h3>
              <p class="text-primary">{{ testimonial.position }}</p>
            </div>
          </div>
        </swiper-slide>
      </swiper>
     
    </div>
  </section>
</template>

<script>
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';

export default {
  name: 'Testimonials',
  components: {
    Swiper,
    SwiperSlide,
  },
  data() {
    return {
      SwiperAutoplay: Autoplay,
      SwiperPagination: Pagination,
      testimonials: [
        {
          name: 'Jennifer Smith',
          position: 'Regular Client',
          text: 'The best salon experience I\'ve ever had! The staff is professional and friendly, and the results are always amazing.',
          image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'
        },
        {
          name: 'Robert Johnson',
          position: 'VIP Client',
          text: 'I\'ve been coming here for years, and they never disappoint. The attention to detail and customer service is outstanding.',
          image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'
        },
        {
          name: 'Emily Brown',
          position: 'New Client',
          text: 'I was nervous about trying a new salon, but they made me feel comfortable right away. The results exceeded my expectations!',
          image: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'
        }
      ]
    }
  }
}
</script>

<style scoped>
.testimonials-slider {
  padding-bottom: 50px;
}

:deep(.swiper-pagination-bullet) {
  background: var(--bs-primary);
}

:deep(.swiper-pagination-bullet-active) {
  background: var(--bs-primary);
}
</style> 