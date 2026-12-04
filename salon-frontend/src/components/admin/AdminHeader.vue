<template>
  <a-layout-header class="admin-header">
    <div class="header-left">
      <menu-unfold-outlined
        v-if="collapsed"
        class="trigger"
        @click="toggleCollapsed"
      />
      <menu-fold-outlined
        v-else
        class="trigger"
        @click="toggleCollapsed"
      />
    </div>
    <div class="header-right">
      <a-space>
        <a-badge :count="5">
          <bell-outlined class="header-icon" />
        </a-badge>
        <a-dropdown>
          <a class="user-dropdown" @click.prevent>
            <a-avatar :size="32" icon={<user-outlined />} />
            <span class="username">Admin User</span>
            <down-outlined />
          </a>
          <template #overlay>
            <a-menu>
              <a-menu-item key="profile">
                <user-outlined />
                Profile
              </a-menu-item>
              <a-menu-item key="settings">
                <setting-outlined />
                Settings
              </a-menu-item>
              <a-menu-divider />
              <a-menu-item key="logout">
                <logout-outlined />
                Logout
              </a-menu-item>
            </a-menu>
          </template>
        </a-dropdown>
      </a-space>
    </div>
  </a-layout-header>
</template>

<script>
import { ref } from 'vue'
import {
  MenuUnfoldOutlined,
  MenuFoldOutlined,
  BellOutlined,
  UserOutlined,
  DownOutlined,
  SettingOutlined,
  LogoutOutlined
} from '@ant-design/icons-vue'

export default {
  name: 'AdminHeader',
  components: {
    MenuUnfoldOutlined,
    MenuFoldOutlined,
    BellOutlined,
    UserOutlined,
    DownOutlined,
    SettingOutlined,
    LogoutOutlined
  },
  setup() {
    const collapsed = ref(false)

    const toggleCollapsed = () => {
      collapsed.value = !collapsed.value
    }

    return {
      collapsed,
      toggleCollapsed
    }
  }
}
</script>

<style scoped>
.admin-header {
  background: #fff;
  padding: 0 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 1px 4px rgba(0, 21, 41, 0.08);
  z-index: 1;
}

.header-left {
  display: flex;
  align-items: center;
}

.trigger {
  font-size: 18px;
  cursor: pointer;
  transition: color 0.3s;
  padding: 0 24px;
}

.trigger:hover {
  color: #1890ff;
}

.header-right {
  display: flex;
  align-items: center;
}

.header-icon {
  font-size: 16px;
  padding: 4px 12px;
  cursor: pointer;
  transition: all 0.3s;
}

.header-icon:hover {
  background: rgba(0, 0, 0, 0.025);
}

.user-dropdown {
  display: flex;
  align-items: center;
  padding: 0 12px;
  cursor: pointer;
  transition: all 0.3s;
}

.user-dropdown:hover {
  background: rgba(0, 0, 0, 0.025);
}

.username {
  margin: 0 8px;
  color: rgba(0, 0, 0, 0.85);
}

:deep(.ant-badge-count) {
  background: #ff4d4f;
}

:deep(.ant-dropdown-trigger) {
  display: flex;
  align-items: center;
}
</style> 