<template>
     <a-layout style="min-height: 100vh">
       <a-layout-content style="margin: 24px; padding: 24px; background: #fff">
         
         <!-- Header with Stats -->
         <a-row :gutter="[16, 16]">
           <a-col :xs="24" :sm="12" :md="8" :lg="6">
             <a-card>
               <a-statistic title="Total Users" :value="totalUsers" />
             </a-card>
           </a-col>
           <a-col :xs="24" :sm="12" :md="8" :lg="6">
             <a-card>
               <a-statistic title="Total Orders" :value="totalOrders" />
             </a-card>
           </a-col>
           <a-col :xs="24" :sm="12" :md="8" :lg="6">
             <a-card>
               <a-statistic title="Revenue" prefix="$" :value="revenue" />
             </a-card>
           </a-col>
           <a-col :xs="24" :sm="12" :md="8" :lg="6">
             <a-card>
               <a-statistic title="Products Sold" :value="productsSold" />
             </a-card>
           </a-col>
         </a-row>
   
         <!-- Charts and Recent Activity -->
         <a-row :gutter="[16, 16]" style="margin-top: 24px">
           <!-- Sales Chart -->
           <a-col :xs="24" :md="16">
             <a-card title="Sales Overview">
               <div ref="chart" style="height: 300px"></div>
             </a-card>
           </a-col>
   
           <!-- Recent Activity -->
           <a-col :xs="24" :md="8">
             <a-card title="Recent Activity">
               <a-list>
                 <a-list-item v-for="(activity, index) in recentActivity" :key="index">
                   <a-avatar shape="square" icon="user" />
                   <a-list-item-meta :title="activity.title" :description="activity.description" />
                   <template #actions>
                     <a-tag color="blue">{{ activity.time }}</a-tag>
                   </template>
                 </a-list-item>
               </a-list>
             </a-card>
           </a-col>
         </a-row>
   
       </a-layout-content>
     </a-layout>
   </template>
   
   <script>
   import * as echarts from 'echarts';  // For charts
   
   export default {
     data() {
       return {
         totalUsers: 1340,
         totalOrders: 256,
         revenue: 12450,
         productsSold: 980,
         recentActivity: [
           { title: 'New User', description: 'John Doe registered', time: '2 mins ago' },
           { title: 'New Order', description: 'Order #1234 placed', time: '15 mins ago' },
           { title: 'Product Added', description: 'New product added: iPhone 13', time: '1 hour ago' }
         ]
       };
     },
     mounted() {
       this.initChart();
     },
     methods: {
       initChart() {
         const chart = echarts.init(this.$refs.chart);
         chart.setOption({
           tooltip: { trigger: 'axis' },
           legend: { data: ['Revenue', 'Orders'] },
           xAxis: {
             type: 'category',
             data: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']
           },
           yAxis: { type: 'value' },
           series: [
             {
               name: 'Revenue',
               type: 'line',
               data: [1200, 2000, 1800, 3500, 4200, 4800, 5200],
               smooth: true,
               color: '#40a9ff'
             },
             {
               name: 'Orders',
               type: 'bar',
               data: [150, 240, 300, 500, 680, 720, 800],
               color: '#fadb14'
             }
           ]
         });
       }
     }
   };
   </script>
   
   <style scoped>
   .a-card {
     box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
   }
   </style>
   