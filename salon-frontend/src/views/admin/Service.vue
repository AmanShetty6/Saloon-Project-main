<template>
     <a-layout style="min-height: 100vh">
          <a-layout-content style="margin: 24px; padding: 24px; background: #fff;">

               <!-- Tabs Section -->
               <a-tabs v-model:activeKey="activeTab">

                    <!-- Service List -->
                    <a-tab-pane key="2" tab="Service List">
                         <a-card title="Service List" style="margin-bottom: 16px;" bordered>

                              <!-- Filters and Search -->
                              <div class="filters" style="display: flex; gap: 16px; margin-bottom: 16px;">
                                   <a-input v-model:value="searchQuery" placeholder="Search by name or description"
                                        style="width: 300px;"   @input="debouncedSearch" />
                                   <a-select v-model:value="selectedFilter" placeholder="Filter by featured"
                                        style="width: 200px;" @change="fetchServices">
                                        <a-select-option value="">All</a-select-option>
                                        <a-select-option value="1">Featured</a-select-option>
                                        <a-select-option value="0">Not Featured</a-select-option>
                                   </a-select>
                              </div>

                              <!-- Table with pagination and loading -->
                              <a-table :loading="loading" :dataSource="services" :columns="columns" rowKey="id"
                                   :pagination="pagination" @change="handleTableChange" bordered>

                                   <template #bodyCell="{ column, record }">

                                        <!-- Service Image -->
                                        <template v-if="column.dataIndex === 'image'">
                                             <img :src="getImageUrl(record.image)" alt="Service Image"
                                                  style="width: 80px; height: 60px; border-radius: 8px;" />
                                        </template>

                                        <!-- Service Points -->
                                        <template v-else-if="column.dataIndex === 'points'">
                                             <div>
                                                  <a-tag v-for="(point, idx) in record.points" :key="idx" color="blue"
                                                       style="margin: 4px;">
                                                       {{ point }}
                                                  </a-tag>
                                             </div>
                                        </template>

                                        <!-- Featured Service -->
                                        <template v-else-if="column.dataIndex === 'featured'">
                                             <a-tag :color="record.featured ? 'green' : 'default'">
                                                  {{ record.featured ? 'Featured' : 'Not Featured' }}
                                             </a-tag>
                                        </template>

                                        <!-- Actions -->
                                        <template v-if="column.dataIndex === 'actions'">
                                             <a-button type="primary" size="small" @click="editService(record)"
                                                  style="margin-right: 8px;">
                                                  Edit
                                             </a-button>
                                             <a-button type="danger" size="small" @click="deleteService(record.id)">
                                                  Delete
                                             </a-button>
                                        </template>

                                   </template>
                              </a-table>
                         </a-card>
                    </a-tab-pane>

                    <!-- Create/Edit Service -->
                    <a-tab-pane :key="'1'" :tab="isEditing ? 'Edit Service' : 'Create Service'">
                         <a-card :title="isEditing ? 'Edit Service' : 'Create New Service'" bordered>
                              <a-form layout="vertical" @submit.prevent="handleSubmit" :model="serviceForm">
                                   <a-row :gutter="[16, 16]">

                                        <a-col :span="12">
                                             <a-form-item label="Service Name" :help="errors.name"
                                                  :validateStatus="errors.name ? 'error' : ''" required>
                                                  <a-input v-model:value="serviceForm.name"
                                                       placeholder="Enter service name" />
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="12">
                                             <a-form-item label="Service Price" :help="errors.price"
                                                  :validateStatus="errors.price ? 'error' : ''" required>
                                                  <a-input v-model:value="serviceForm.price" placeholder="Enter price"
                                                       type="number" />
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-form-item label="Service Description" :help="errors.description"
                                                  :validateStatus="errors.description ? 'error' : ''" required>
                                                  <a-textarea v-model:value="serviceForm.description"
                                                       placeholder="Enter service description" />
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-form-item label="Service Points" :help="errors.points"
                                                  :validateStatus="errors.points ? 'error' : ''" required>
                                                  <a-input v-model:value="newPoint" placeholder="Add point"
                                                       @keyup.enter="addPoint" />
                                                  <div v-for="(point, index) in serviceForm.points" :key="index"
                                                       class="point-item mt-2">
                                                       <a-tag closable @close="removePoint(index)">{{ point }}</a-tag>
                                                  </div>
                                             </a-form-item>
                                        </a-col>

                                        <!-- Featured Toggle -->
                                        <a-col :span="24">
                                             <a-form-item label="Featured Service">
                                                  <a-switch v-model:checked="serviceForm.featured" />
                                                  <span class="ml-2">{{ serviceForm.featured ? 'Yes' : 'No' }}</span>
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-form-item label="Service Image" :help="errors.image"
                                                  :validateStatus="errors.image ? 'error' : ''">
                                                  <input type="file" accept="image/*" @change="handleFileUpload"
                                                       ref="fileInput">
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-button type="primary" @click="handleSubmit" :loading="loading">
                                                  {{ isEditing ? 'Update Service' : 'Add Service' }}
                                             </a-button>
                                        </a-col>

                                   </a-row>
                              </a-form>
                         </a-card>
                    </a-tab-pane>

               </a-tabs>
          </a-layout-content>
     </a-layout>
</template>


<script>
import { message } from 'ant-design-vue'
import debounce from 'lodash/debounce'


export default {
     data() {
          return {
               activeTab: '2',
               services: [],
               loading: false,
               serviceForm: {
                    name: '',
                    price: '',
                    description: '',
                    points: [],
                    image: '',
                    featured: false
               },
               newPoint: '',
               isEditing: false,
               editId: null,
               errors: {},
               searchQuery: '',
               selectedFilter: '',
               pagination: {
                    current: 1,
                    pageSize: 10,
                    total: 0
               },
               columns: [
                    { title: 'Service Name', dataIndex: 'name', key: 'name' },
                    { title: 'Price', dataIndex: 'price', key: 'price' },
                    { title: 'Description', dataIndex: 'description', key: 'description' },
                    { title: 'Points', dataIndex: 'points', key: 'points' },
                    { title: 'Featured', dataIndex: 'featured', key: 'featured' },
                    { title: 'Image', dataIndex: 'image', key: 'image' },
                    { title: 'Actions', dataIndex: 'actions', key: 'actions' }
               ]
          }
     },
     mounted() {
          this.fetchServices();
          this.debouncedSearch = debounce(this.fetchServices, 500);
     },
     watch: {
    activeTab(newVal) {
      // Reset form when switching away from the edit page
      if (newVal !== '1') {
        this.resetForm()
      }
    }
  },

     methods: {
          resetForm() {
               this.serviceForm = {
                    name: '',
                    price: '',
                    description: '',
                    points: [],
                    image: ''
               }
               this.isEditing = false
               this.editId = null
               this.activeTab = '2'
          },
          async fetchServices() {
               this.loading = true
               try {
                    const response = await axios.get('/services', {
                         params: {
                              search: this.searchQuery,
                              featured: this.selectedFilter,
                              page: this.pagination.current,
                              pageSize: this.pagination.pageSize
                         }
                    })
                    this.services = response.data.data
                    this.pagination.total = response.data.total
               } catch (error) {
                    message.error('Failed to fetch services')
               } finally {
                    this.loading = false
               }
          },
          handleTableChange(pagination) {
               this.pagination = pagination
               this.fetchServices()
          },


          async handleSubmit() {
               const formData = new FormData()
               formData.append('name', this.serviceForm.name)
               formData.append('price', this.serviceForm.price)
               formData.append('description', this.serviceForm.description)
               formData.append('featured', this.serviceForm.featured ? 1 : 0)
               if (Array.isArray(this.serviceForm.points)) {
                    this.serviceForm.points.forEach((point) => {
                         formData.append('points[]', point)  // Use array notation
                    })
               }

               if (this.serviceForm.image && typeof this.serviceForm.image === 'object' && 'name' in this.serviceForm.image) {
                    console.log('Appending Image:', this.serviceForm.image)
                    formData.append('image', this.serviceForm.image)
               } else {
                    console.log('No image found or invalid image format')
               }


               try {
                    const config = {
                         headers: {
                              'Content-Type': 'multipart/form-data'
                         }
                    }
                    if (this.isEditing) {
                         await axios.post(`/services/${this.editId}`, formData, config)
                         message.success('Service updated successfully')
                    } else {
                         await axios.post('/services', formData, config)
                         message.success('Service added successfully')
                    }

                    this.fetchServices()
                    this.resetForm()
                    this.activeTab = '2'

               } catch (error) {
                    if (error.response && error.response.data.errors) {
                         this.errors = error.response.data.errors
                         message.error('Validation failed. Check the form fields.')
                    } else {
                         message.error(error)
                    }
               }
          },

          handleFileUpload(event) {
               const file = event.target.files[0]
               if (file) {
                    // Ensure we have a proper File object
                    this.serviceForm.image = file
                    console.log('Selected file:', file)
               }
          },

          getImageUrl(imagePath) {
               return imagePath ? `http://localhost:8000/storage/${imagePath}` : ''
          },

          addPoint() {
               if (this.newPoint) {
                    this.serviceForm.points.push(this.newPoint)
                    this.newPoint = ''
               }
          },

          removePoint(index) {
               this.serviceForm.points.splice(index, 1)
          },

          editService(service) {
               this.serviceForm = { ...service }
               this.isEditing = true
               this.editId = service.id
               this.activeTab = '1'
          },

          async deleteService(id) {
               await axios.delete(`/services/${id}`)
               this.fetchServices()
               message.success('Service deleted successfully')
          }
     }
}
</script>
<style scoped>
.point-item {
     display: inline-block;
     margin-right: 8px;
}
</style>