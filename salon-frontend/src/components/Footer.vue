<template>
  <footer class="bg-dark text-white py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 class="text-white mb-4">About Us</h5>
          <p class="text">
            We are dedicated to providing the best salon services and products to our customers.
            Your satisfaction is our top priority.
          </p>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 class="text-white mb-4">Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2">
              <router-link to="/" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Home
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/services" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Services
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/gallery" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Gallery
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/team" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Team
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/book" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Book Now
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/contact" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Contact Us
              </router-link>
            </li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 class="text-white mb-4">Shop</h5>
          <ul class="list-unstyled">
            <li class="mb-2">
              <router-link to="/products" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> All Products
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/orders" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Order History
              </router-link>
            </li>
            <li class="mb-2">
              <router-link to="/cart" class="text-white text-decoration-none">
                <i class="bi bi-chevron-right me-1"></i> Shopping Cart
              </router-link>
            </li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 class="text-white mb-4">Contact Info</h5>
          <ul class="list-unstyled text">
            <li class="mb-2">
              <i class="bi bi-geo-alt me-2"></i> Kaikamba, City
            </li>
            <li class="mb-2">
              <i class="bi bi-telephone me-2"></i> +91 73499189557
            </li>
            <li class="mb-2">
              <i class="bi bi-envelope me-2"></i> amanbshetty6@salon.com
            </li>
          </ul>
          <!-- <div class="d-flex gap-3 mt-4">
            <a href="#" class="text-white">
              <i class="bi bi-facebook"></i>
            </a>
            <a href="#" class="text-white">
              <i class="bi bi-instagram"></i>
            </a>
            <a href="#" class="text-white">
              <i class="bi bi-twitter"></i>
            </a>
          </div> -->
        </div>
      </div>
      <hr class="my-4 border-secondary">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          <p class="text-white mb-0">
            © 2025 EDGE Salon. All rights reserved.
          </p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <!-- <img src="" alt="Payment Methods" height="30"> -->
        </div>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'Footer'
}
</script>

<style scoped>
footer {
  margin-top: auto;
}

.list-unstyled li a:hover {
  color: #fff !important;
  opacity: 0.8;
}

.bi-chevron-right {
  font-size: 0.8rem;
}
</style> 