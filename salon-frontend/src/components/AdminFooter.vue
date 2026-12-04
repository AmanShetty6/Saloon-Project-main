<template>
     <a-layout-footer class="admin-footer">
       <div>Admin Panel © {{ new Date().getFullYear() }} - All Rights Reserved</div>
     </a-layout-footer>
   </template>
   
   <script>
   export default {
     name: 'AdminFooter'
   }
   </script>
   
   <style scoped>
   .admin-footer {
     text-align: center;
     background: #f0f2f5;
     padding: 16px;
     font-size: 14px;
     color: #555;
   }
   </style>
   