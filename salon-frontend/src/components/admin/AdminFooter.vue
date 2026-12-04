<template>
  <a-layout-footer class="admin-footer">
    <div class="footer-content">
      <div class="footer-left">
        <p>© 2024 Salon Admin. All rights reserved.</p>
      </div>
      <div class="footer-right">
        <a-space>
          <a href="#" class="footer-link">Privacy Policy</a>
          <a-divider type="vertical" />
          <a href="#" class="footer-link">Terms of Service</a>
          <a-divider type="vertical" />
          <a href="#" class="footer-link">Help Center</a>
        </a-space>
      </div>
    </div>
  </a-layout-footer>
</template>

<script>
export default {
  name: 'AdminFooter'
}
</script>

<style scoped>
.admin-footer {
  background: #fff;
  padding: 16px 24px;
  box-shadow: 0 -1px 4px rgba(0, 21, 41, 0.08);
}

.footer-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: 0 auto;
}

.footer-left {
  color: rgba(0, 0, 0, 0.45);
}

.footer-right {
  display: flex;
  align-items: center;
}

.footer-link {
  color: rgba(0, 0, 0, 0.45);
  transition: color 0.3s;
}

.footer-link:hover {
  color: #1890ff;
}

:deep(.ant-divider-vertical) {
  margin: 0 16px;
  height: 14px;
}

@media (max-width: 768px) {
  .footer-content {
    flex-direction: column;
    gap: 16px;
    text-align: center;
  }

  .footer-right {
    flex-wrap: wrap;
    justify-content: center;
  }
}
</style> 