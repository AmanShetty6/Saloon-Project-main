<template>
  <div class="team-category">
    <div class="page-header">
      <h2>Team Categories</h2>
    </div>

    <a-tabs v-model:activeKey="activeTab" class="category-tabs">
      <a-tab-pane key="list" tab="Category List">
        <a-table
          :columns="columns"
          :data-source="categories"
          :loading="loading"
          :pagination="{ pageSize: 10 }"
          class="category-table"
        >
          <template #bodyCell="{ column, record }">
            <template v-if="column.key === 'action'">
              <a-space>
                <a-button type="link" @click="editCategory(record)">
                  <template #icon><edit-outlined /></template>
                  Edit
                </a-button>
                <a-popconfirm
                  title="Are you sure you want to delete this category?"
                  @confirm="deleteCategory(record.id)"
                >
                  <a-button type="link" danger>
                    <template #icon><delete-outlined /></template>
                    Delete
                  </a-button>
                </a-popconfirm>
              </a-space>
            </template>
          </template>
        </a-table>
      </a-tab-pane>

      <a-tab-pane key="create" tab="Create Category">
        <div class="create-form-container">
          <a-form
            :model="formState"
            :rules="rules"
            ref="formRef"
            layout="vertical"
            class="create-form"
          >
            <a-form-item
              label="Category Name"
              name="name"
              :rules="[{ required: true, message: 'Please input category name!' }]"
            >
              <a-input v-model:value="formState.name" placeholder="Enter category name" />
            </a-form-item>
            <a-form-item
              label="Description"
              name="description"
            >
              <a-textarea
                v-model:value="formState.description"
                placeholder="Enter category description"
                :rows="4"
              />
            </a-form-item>
            <a-form-item>
              <a-space>
                <a-button type="primary" @click="handleSubmit" :loading="submitLoading">
                  <template #icon><save-outlined /></template>
                  Save Category
                </a-button>
                <a-button @click="resetForm">
                  <template #icon><reload-outlined /></template>
                  Reset
                </a-button>
              </a-space>
            </a-form-item>
          </a-form>
        </div>
      </a-tab-pane>
    </a-tabs>

    <a-modal
      v-model:visible="modalVisible"
      title="Edit Category"
      @ok="handleOk"
      @cancel="handleCancel"
      :confirmLoading="confirmLoading"
    >
      <a-form
        :model="formState"
        :rules="rules"
        ref="formRef"
        layout="vertical"
      >
        <a-form-item
          label="Category Name"
          name="name"
          :rules="[{ required: true, message: 'Please input category name!' }]"
        >
          <a-input v-model:value="formState.name" placeholder="Enter category name" />
        </a-form-item>
        <a-form-item
          label="Description"
          name="description"
        >
          <a-textarea
            v-model:value="formState.description"
            placeholder="Enter category description"
            :rows="4"
          />
        </a-form-item>
      </a-form>
    </a-modal>
  </div>
</template>

<script>
import { message } from 'ant-design-vue'
import {
  EditOutlined,
  DeleteOutlined,
  SaveOutlined,
  ReloadOutlined
} from '@ant-design/icons-vue'

export default {
  name: 'TeamCategory',
  components: {
    EditOutlined,
    DeleteOutlined,
    SaveOutlined,
    ReloadOutlined
  },
  data() {
    return {
      loading: false,
      submitLoading: false,
      modalVisible: false,
      confirmLoading: false,
      isEditing: false,
      currentId: null,
      activeTab: 'list',
      formState: {
        name: '',
        description: ''
      },
      rules: {
        name: [{ required: true, message: 'Please input category name!' }]
      },
      columns: [
        {
          title: 'Name',
          dataIndex: 'name',
          key: 'name',
        },
        {
          title: 'Description',
          dataIndex: 'description',
          key: 'description',
        },
        {
          title: 'Action',
          key: 'action',
          width: 200,
        },
      ],
      categories: [
        {
          id: 1,
          name: 'Hair Stylists',
          description: 'Professional hair styling team'
        },
        {
          id: 2,
          name: 'Nail Artists',
          description: 'Expert nail care specialists'
        }
      ]
    }
  },
  methods: {
    editCategory(record) {
      this.isEditing = true
      this.currentId = record.id
      this.formState.name = record.name
      this.formState.description = record.description
      this.modalVisible = true
    },

    async handleOk() {
      try {
        await this.$refs.formRef.validate()
        this.confirmLoading = true
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000))
        
        // Update existing category
        const index = this.categories.findIndex(cat => cat.id === this.currentId)
        if (index !== -1) {
          this.categories[index] = {
            ...this.categories[index],
            ...this.formState
          }
        }
        message.success('Category updated successfully')
        this.modalVisible = false
      } catch (error) {
        console.error('Validation failed:', error)
      } finally {
        this.confirmLoading = false
      }
    },

    handleCancel() {
      this.modalVisible = false
      this.$refs.formRef?.resetFields()
    },

    async handleSubmit() {
      try {
        await this.$refs.formRef.validate()
        this.submitLoading = true
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000))
        
        // Add new category
        const newCategory = {
          id: this.categories.length + 1,
          ...this.formState
        }
        this.categories.push(newCategory)
        message.success('Category added successfully')
        
        // Reset form and switch to list tab
        this.resetForm()
        this.activeTab = 'list'
      } catch (error) {
        console.error('Validation failed:', error)
      } finally {
        this.submitLoading = false
      }
    },

    resetForm() {
      this.$refs.formRef?.resetFields()
    },

    async deleteCategory(id) {
      try {
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1000))
        this.categories = this.categories.filter(cat => cat.id !== id)
        message.success('Category deleted successfully')
      } catch (error) {
        message.error('Failed to delete category')
      }
    }
  }
}
</script>

<style scoped>
.team-category {
  padding: 24px;
}

.page-header {
  margin-bottom: 24px;
}

.page-header h2 {
  margin: 0;
  color: rgba(0, 0, 0, 0.85);
  font-weight: 600;
}

.category-tabs {
  background: #fff;
  padding: 24px;
  border-radius: 8px;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
}

.category-table {
  margin-top: 16px;
}

.create-form-container {
  max-width: 600px;
  margin: 24px auto;
}

.create-form {
  background: #fff;
  padding: 24px;
  border-radius: 8px;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
}

:deep(.ant-tabs-nav) {
  margin-bottom: 24px;
}

:deep(.ant-tabs-tab) {
  padding: 12px 24px;
  font-size: 16px;
}

:deep(.ant-table-thead > tr > th) {
  background: #fafafa;
  font-weight: 600;
}

:deep(.ant-table-tbody > tr:hover > td) {
  background: #f5f5f5;
}

:deep(.ant-btn-link) {
  padding: 4px 8px;
}

:deep(.ant-form-item-label > label) {
  font-weight: 500;
}

:deep(.ant-tabs-content-holder) {
  background: #fff;
  border-radius: 0 0 8px 8px;
}

:deep(.ant-tabs-tab-active) {
  background: #e6f7ff;
  border-radius: 4px;
}

:deep(.ant-tabs-ink-bar) {
  display: none;
}

@media (max-width: 768px) {
  .team-category {
    padding: 16px;
  }

  .category-tabs {
    padding: 16px;
  }

  .create-form-container {
    margin: 16px auto;
  }

  .create-form {
    padding: 16px;
  }
}
</style> 