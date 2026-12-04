<template>
     <a-layout-header class="admin-header">
       <div class="admin-header-content">
         <a-button @click="$emit('toggleSidebar')" style="margin-right: 16px;">
           <MenuUnfoldOutlined v-if="collapsed" />
           <MenuFoldOutlined v-else />
         </a-button>
         <div class="header-right">
           <a-avatar src="https://i.pravatar.cc/150?img=3" />
           <span class="username">Admin</span>
           <a-button type="primary" @click="logout">Logout</a-button>
         </div>
       </div>
     </a-layout-header>
   </template>
   
   <script>
   import { MenuUnfoldOutlined, MenuFoldOutlined } from '@ant-design/icons-vue'
   
   export default {
     components: {
       MenuUnfoldOutlined,
       MenuFoldOutlined
     },
     props: {
       collapsed: Boolean
     },
     methods: {
       logout() {
         console.log('Logging out...')
         // Add logout logic here
       }
     }
   }
   </script>
   
   <style scoped>
   .admin-header {
     display: flex;
     justify-content: space-between;
     align-items: center;
     padding: 0 20px;
     background: #001529;
     color: #fff;
   }
   
   .admin-header-content {
     display: flex;
     align-items: center;
     justify-content: space-between;
     width: 100%;
   }
   
   .header-right {
     display: flex;
     align-items: center;
     gap: 16px;
   }
   
   .username {
     color: #fff;
     margin: 0 10px;
   }
   </style>
   