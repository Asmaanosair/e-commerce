<script setup>
import { ref, h } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NDataTable, NButton, NTag, NSpace, NIcon, NEmpty, NInput } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  categories: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) }
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/admin/categories', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const deleteCategory = (id) => {
  if (confirm('Are you sure you want to delete this category?')) {
    router.delete(`/admin/categories/${id}`)
  }
}

const columns = [
  { title: 'Name', key: 'name', render: (row) => h('strong', row.name) },
  { title: 'Slug', key: 'slug', render: (row) => h('code', row.slug) },
  {
    title: 'Parent',
    key: 'parent',
    render: (row) => row.parent ? row.parent.name : '\u2014'
  },
  {
    title: 'Products',
    key: 'products_count',
    render: (row) => h(NTag, { type: 'info', size: 'small' }, { default: () => row.products_count || 0 })
  },
  {
    title: 'Status',
    key: 'is_active',
    render: (row) => h(NTag, {
      type: row.is_active ? 'success' : 'default',
      size: 'small'
    }, { default: () => row.is_active ? 'Active' : 'Inactive' })
  },
  {
    title: 'Actions',
    key: 'actions',
    render: (row) => h(NSpace, null, {
      default: () => [
        h(NButton, {
          size: 'small',
          type: 'info',
          secondary: true,
          onClick: () => router.visit(`/admin/categories/${row.id}/edit`)
        }, { default: () => 'Edit' }),
        h(NButton, {
          size: 'small',
          type: 'error',
          secondary: true,
          onClick: () => deleteCategory(row.id)
        }, { default: () => 'Delete' })
      ]
    })
  }
]
</script>

<template>
  <Head title="Categories" />

  <AdminLayout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <div>
        <h2 style="margin: 0;">Categories</h2>
        <p style="color: #999; margin: 4px 0 0 0; font-size: 14px;">Manage your product categories</p>
      </div>
      <n-button type="primary" @click="router.visit('/admin/categories/create')">
        <template #icon><n-icon><Icon icon="carbon:add" /></n-icon></template>
        Add Category
      </n-button>
    </div>

    <n-card>
      <template #header>
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <strong>Categories List</strong>
          <n-input
            v-model:value="searchQuery"
            placeholder="Search categories..."
            style="max-width: 300px;"
            @keyup.enter="search"
          >
            <template #prefix>
              <n-icon><Icon icon="carbon:search" /></n-icon>
            </template>
          </n-input>
        </div>
      </template>

      <n-data-table
        v-if="categories.data?.length > 0"
        :columns="columns"
        :data="categories.data"
        :bordered="false"
      />
      <n-empty v-else description="No categories found">
        <template #extra>
          <n-button type="primary" size="small" @click="router.visit('/admin/categories/create')">
            Create your first category
          </n-button>
        </template>
      </n-empty>
    </n-card>
  </AdminLayout>
</template>
