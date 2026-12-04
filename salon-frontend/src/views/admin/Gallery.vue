<template>
     <a-layout style="min-height: 100vh">
          <a-layout-content style="margin: 24px; padding: 24px; background: #fff;">

               <a-tabs v-model:activeKey="activeTab">

                    <!-- Gallery List -->
                    <a-tab-pane key="1" tab="Gallery List">
                         <a-card title="Gallery Images" bordered>

                              <!-- Search -->
                              <div style="margin-bottom: 16px; display: flex; gap: 16px; align-items: center;">
                                   <a-input v-model="searchQuery" placeholder="Search..." @input="debouncedSearch"
                                        style="width: 300px;" />
                              </div>

                              <!-- Gallery Table -->
                              <a-table :dataSource="galleries" :columns="columns" :loading="loading"
                                   :pagination="pagination" @change="handleTableChange" rowKey="id" bordered>
                                   <template #bodyCell="{ column, record }">
                                        <template v-if="column.dataIndex === 'image'">
                                             <img :src="getImageUrl(record.image)" alt="Gallery Image"
                                                  style="width: 80px; height: 60px; border-radius: 8px;" />
                                        </template>
                                        <template v-else-if="column.dataIndex === 'featured'">
                                             <a-tag :color="record.featured ? 'green' : 'default'">
                                                  {{ record.featured ? 'Featured' : 'Not Featured' }}
                                             </a-tag>
                                        </template>

                                        <template v-if="column.dataIndex === 'actions'">
                                             <a-button type="primary" size="small" @click="editGallery(record)"
                                                  style="margin-right: 8px;">
                                                  Edit
                                             </a-button>
                                             <a-button type="danger" size="small" @click="deleteGallery(record.id)">
                                                  Delete
                                             </a-button>
                                        </template>
                                   </template>
                              </a-table>

                         </a-card>
                    </a-tab-pane>

                    <!-- Create/Edit Gallery -->
                    <a-tab-pane key="2" :tab="isEditing ? 'Edit Gallery' : 'Add Gallery'">
                         <a-card :title="isEditing ? 'Edit Gallery' : 'Create New Gallery'" bordered>
                              <a-form layout="vertical" @submit.prevent="handleSubmit" :model="galleryForm">
                                   <a-row :gutter="[16, 16]">

                                        <a-col :span="24">
                                             <a-form-item label="Title" required>
                                                  <a-input v-model:value="galleryForm.title"
                                                       placeholder="Enter title" />
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-form-item label="Description" required>
                                                  <a-textarea v-model:value="galleryForm.description"
                                                       placeholder="Enter description" />
                                             </a-form-item>
                                        </a-col>
                                        <a-col :span="24">
                                             <a-form-item label="Featured Service">
                                                  <a-switch v-model:checked="galleryForm.featured" />
                                                  <span class="ml-2">{{ galleryForm.featured ? 'Yes' : 'No' }}</span>
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-form-item label="Image">
                                                  <input type="file" accept="image/*" @change="handleFileUpload" />
                                             </a-form-item>
                                        </a-col>

                                        <a-col :span="24">
                                             <a-button type="primary" @click="handleSubmit">
                                                  {{ isEditing ? 'Update Gallery' : 'Add Gallery' }}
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
      activeTab: '1',
      galleries: [],
      galleryForm: {
        title: '',
        description: '',
        image: null,
        featured: false
      },
      isEditing: false,
      editId: null,
      loading: false,
      searchQuery: '',
      pagination: {
        current: 1,
        pageSize: 10,
        total: 0
      },
      columns: [
        { title: 'Image', dataIndex: 'image', key: 'image' },
        { title: 'Title', dataIndex: 'title', key: 'title' },
        { title: 'Description', dataIndex: 'description', key: 'description' },
        { title: 'Featured', dataIndex: 'featured', key: 'featured' },
        { title: 'Actions', dataIndex: 'actions', key: 'actions' }
      ]
    }
  },

  mounted() {
    this.fetchGalleries()
    this.debouncedSearch = debounce(this.fetchGalleries, 500)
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
    async fetchGalleries() {
      this.loading = true
      try {
        const response = await axios.get('/galleries', {
          params: {
            search: this.searchQuery,
            page: this.pagination.current,
            pageSize: this.pagination.pageSize
          }
        })
        this.galleries = response.data.data
        this.pagination.total = response.data.total
      } catch (error) {
        message.error('Failed to fetch galleries')
      } finally {
        this.loading = false
      }
    },

    handleTableChange(pagination) {
      this.pagination.current = pagination.current
      this.pagination.pageSize = pagination.pageSize
      this.fetchGalleries()
    },

    handleFileUpload(event) {
      const file = event.target.files[0]
      if (file) {
        this.galleryForm.image = file
      }
    },

    getImageUrl(imagePath) {
      return `http://localhost:8000/storage/${imagePath}`
    },

    // ✅ Add Gallery Function
    async addGallery() {
      const formData = new FormData()
      formData.append('title', this.galleryForm.title)
      formData.append('description', this.galleryForm.description)
      formData.append('featured', this.galleryForm.featured ? 1 : 0)

      if (this.galleryForm.image) {
        formData.append('image', this.galleryForm.image)
      }

      try {
        await axios.post('/galleries', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        message.success('Gallery added successfully')
        this.resetForm()
        this.fetchGalleries()
        this.activeTab = '1'
      } catch (error) {
        message.error('Failed to add gallery')
      }
    },

    // ✅ Update Gallery Function
    async updateGallery() {
      const formData = new FormData()
      formData.append('title', this.galleryForm.title)
      formData.append('description', this.galleryForm.description)
      formData.append('featured', this.galleryForm.featured ? 1 : 0)

      if (this.galleryForm.image) {
        formData.append('image', this.galleryForm.image)
      }

      try {
        await axios.put(`/galleries/${this.editId}`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        message.success('Gallery updated successfully')
        this.resetForm()
        this.fetchGalleries()
        this.activeTab = '1'
      } catch (error) {
        message.error('Failed to update gallery')
      }
    },

    // ✅ Handle Form Submission
    async handleSubmit() {
      if (this.isEditing) {
        await this.updateGallery()
      } else {
        await this.addGallery()
      }
    },

    // ✅ Edit Gallery
    editGallery(gallery) {
      this.galleryForm = {
        title: gallery.title,
        description: gallery.description,
        image: null
      }
      this.isEditing = true
      this.editId = gallery.id
      this.activeTab = '2'
    },

    // ✅ Delete Gallery
    async deleteGallery(id) {
      try {
        await axios.delete(`/galleries/${id}`)
        message.success('Gallery deleted successfully')
        this.fetchGalleries()
      } catch (error) {
        message.error('Failed to delete gallery')
      }
    },

    // ✅ Reset Form
    resetForm() {
      this.galleryForm = {
        title: '',
        description: '',
        image: null,
        featured: false
      }
      this.isEditing = false
      this.editId = null
    }
  }
}

</script>   