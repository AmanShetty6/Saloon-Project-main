<template>
  <a-layout class="admin-layout">
    <AdminHeader />
    <a-layout>
      <a-layout-sider
        v-model:collapsed="collapsed"
        :trigger="null"
        collapsible
        class="admin-sider"
        width="280"
        :class="{ 'sider-collapsed': collapsed }"
      >
        <div class="logo">
          <img src="../assets/logo.png" alt="Salon Logo" height="40">
          <h1 v-show="!collapsed">Salon Admin</h1>
        </div>
        <a-menu
          v-model:selectedKeys="selectedKeys"
          theme="dark"
          mode="inline"
          class="admin-menu"
        >
          <a-menu-item key="dashboard">
            <template #icon>
              <dashboard-outlined />
            </template>
            <router-link to="/admin">Dashboard</router-link>
          </a-menu-item>
          <a-menu-item key="appointments">
            <template #icon>
              <calendar-outlined />
            </template>
            <router-link to="/admin/appointments">Appointments</router-link>
          </a-menu-item>
          <a-menu-item key="services">
            <template #icon>
              <scissor-outlined />
            </template>
            <router-link to="/admin/services">Services</router-link>
          </a-menu-item>
          <a-menu-item key="products">
            <template #icon>
              <shopping-outlined />
            </template>
            <router-link to="/admin/products">Products</router-link>
          </a-menu-item>
          <a-menu-item key="orders">
            <template #icon>
              <shopping-cart-outlined />
            </template>
            <router-link to="/admin/orders">Orders</router-link>
          </a-menu-item>
          <a-menu-item key="customers">
            <template #icon>
              <user-outlined />
            </template>
            <router-link to="/admin/customers">Customers</router-link>
          </a-menu-item>
          <a-menu-item key="team">
            <template #icon>
              <team-outlined />
            </template>
            <router-link to="/admin/team">Team</router-link>
          </a-menu-item>
          <a-menu-item key="gallery">
            <template #icon>
              <picture-outlined />
            </template>
            <router-link to="/admin/gallery">Gallery</router-link>
          </a-menu-item>
          <a-menu-item key="settings">
            <template #icon>
              <setting-outlined />
            </template>
            <router-link to="/admin/settings">Settings</router-link>
          </a-menu-item>
        </a-menu>
      </a-layout-sider>
      <a-layout>
        <a-layout-content class="admin-content">
          <div class="content-wrapper">
            <router-view></router-view>
          </div>
        </a-layout-content>
        <AdminFooter />
      </a-layout>
    </a-layout>
  </a-layout>
</template>

<script>
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import AdminHeader from '../components/admin/AdminHeader.vue'
import AdminFooter from '../components/admin/AdminFooter.vue'
import {
  DashboardOutlined,
  CalendarOutlined,
  ScissorOutlined,
  ShoppingOutlined,
  ShoppingCartOutlined,
  UserOutlined,
  TeamOutlined,
  PictureOutlined,
  SettingOutlined
} from '@ant-design/icons-vue'

export default {
  name: 'AdminLayout',
  components: {
    AdminHeader,
    AdminFooter,
    DashboardOutlined,
    CalendarOutlined,
    ScissorOutlined,
    ShoppingOutlined,
    ShoppingCartOutlined,
    UserOutlined,
    TeamOutlined,
    PictureOutlined,
    SettingOutlined
  },
  setup() {
    const collapsed = ref(false)
    const selectedKeys = ref(['dashboard'])
    const route = useRoute()

    // Update selected key based on current route
    const updateSelectedKey = () => {
      const path = route.path.split('/')[2] || 'dashboard'
      selectedKeys.value = [path]
    }

    // Watch for route changes
    watch(() => route.path, updateSelectedKey, { immediate: true })

    return {
      collapsed,
      selectedKeys
    }
  }
}
</script>

<style scoped>
.admin-layout {
  min-height: 100vh;
  background: #f0f2f5;
}

.admin-sider {
  box-shadow: 2px 0 8px 0 rgba(29, 35, 41, 0.05);
  background: #001529;
  transition: all 0.3s ease;
  position: fixed;
  height: 100vh;
  left: 0;
  z-index: 10;
}

.sider-collapsed {
  width: 80px !important;
}

.logo {
  height: 64px;
  padding: 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  background: rgba(255, 255, 255, 0.1);
  margin-bottom: 8px;
  transition: all 0.3s ease;
}

.logo img {
  transition: all 0.3s ease;
}

.logo h1 {
  color: white;
  margin: 0;
  font-size: 18px;
  font-weight: 600;
  white-space: nowrap;
  opacity: 1;
  transition: opacity 0.3s ease;
}

.admin-menu {
  border-right: none;
}

.admin-content {
  margin: 24px;
  padding: 24px;
  min-height: 280px;
  transition: all 0.3s ease;
}

.content-wrapper {
  background: #fff;
  border-radius: 8px;
  padding: 24px;
  min-height: 280px;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
}

:deep(.ant-menu-item) {
  margin: 4px 0;
  border-radius: 4px;
  transition: all 0.3s ease;
}

:deep(.ant-menu-item:not(.ant-menu-item-selected):hover) {
  background: rgba(255, 255, 255, 0.08);
}

:deep(.ant-menu-item-selected) {
  background: #1890ff !important;
}

:deep(.ant-menu-item a) {
  color: rgba(255, 255, 255, 0.65);
  transition: color 0.3s ease;
}

:deep(.ant-menu-item-selected a) {
  color: #fff;
}

:deep(.ant-menu-item:hover a) {
  color: #fff;
}

:deep(.ant-layout-sider-trigger) {
  background: #001529;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

:deep(.ant-menu-item .anticon) {
  font-size: 18px;
  margin-right: 10px;
}

@media (max-width: 768px) {
  .admin-sider {
    position: fixed;
    z-index: 1000;
    height: 100vh;
  }

  .admin-content {
    margin: 16px;
    padding: 16px;
  }

  .content-wrapper {
    padding: 16px;
  }
}
</style> 