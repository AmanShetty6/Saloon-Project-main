<template>
     <a-layout style="min-height: 100vh">
   
       <!-- Sidebar -->
       <a-layout-sider v-model:collapsed="collapsed" collapsible>
         <div class="logo">Admin Panel</div>
         <a-menu v-model:selectedKeys="selectedKeys" theme="dark" mode="inline">
           <a-menu-item key="1">
             <template #icon><HomeOutlined /></template>
             <router-link to="/admin/dashboard">Dashboard</router-link>
           </a-menu-item>
           <a-menu-item key="2">
             <template #icon><UserOutlined /></template>
             <router-link to="/admin/service">Services</router-link>
           </a-menu-item> 
           <a-menu-item key="3">
             <template #icon><SettingOutlined /></template>
             <router-link to="/admin/gallery">Gallery</router-link>
           </a-menu-item>
         </a-menu>
       </a-layout-sider>
   
       <!-- Main Content -->
       <a-layout>
         
         <!-- Admin Header -->
         <AdminHeader />
   
         <!-- Breadcrumb -->
         <a-layout-content style="margin: 24px 16px; padding: 24px; background: #fff;">
           
           <a-breadcrumb style="margin-bottom: 16px">
             <a-breadcrumb-item v-for="(item, index) in breadcrumbs" :key="index">
               <router-link v-if="item.path" :to="item.path">{{ item.label }}</router-link>
               <span v-else>{{ item.label }}</span>
             </a-breadcrumb-item>
           </a-breadcrumb>
   
           <!-- Router View -->
           <router-view />
           
         </a-layout-content>
   
         <!-- Admin Footer -->
         <AdminFooter />
   
       </a-layout>
       
     </a-layout>
   </template>
   
   <script>
   import {
     MenuUnfoldOutlined,
     MenuFoldOutlined,
     HomeOutlined,
     UserOutlined,
     SettingOutlined
   } from '@ant-design/icons-vue'
   
   import AdminHeader from './AdminHeader.vue'
   import AdminFooter from './AdminFooter.vue'
   
   export default {
     components: {
       MenuUnfoldOutlined,
       MenuFoldOutlined,
       HomeOutlined,
       UserOutlined,
       SettingOutlined,
       AdminHeader,
       AdminFooter
     },
     data() {
       return {
         collapsed: false,
         selectedKeys: ['1']
       }
     },
     computed: {
       breadcrumbs() {
         const matched = this.$route.matched
         return matched.map((route) => ({
           label: route.meta.title || route.name,
           path: route.path !== this.$route.path ? route.path : null
         }))
       }
     }
   }
   </script>
   
   <style scoped>
   .logo {
     height: 32px;
     margin: 16px;
     color: #fff;
     font-size: 18px;
     text-align: center;
     line-height: 32px;
   }
   </style>
   