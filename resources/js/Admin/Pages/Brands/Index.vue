<script setup>
import { ref, h } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NDataTable, NButton, NTag, NSpace, NIcon, NEmpty, NInput } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  brands: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) }
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/admin/brands', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const deleteBrand = (id) => {
  if (confirm('Are you sure you want to delete this brand?')) {
    router.delete(`/admin/brands/${id}`)
  }
}

const columns = [
  { title: 'Name', key: 'name', render: (row) => h('strong', row.name) },
  { title: 'Slug', key: 'slug', render: (row) => h('code', row.slug) },
  {
    title: 'Products',
    key: 'products_count',
    render: (row) => h(NTag, { type: 'info', size: 'small' }, { default: () => row.products_count || 0 })
  },
  {
    title: 'Featured',
    key: 'is_featured',
    render: (row) => h(NTag, {
      type: row.is_featured ? 'warning' : 'default',
      size: 'small'
    }, { default: () => row.is_featured ? 'Yes' : 'No' })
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
          onClick: () => router.visit(`/admin/brands/${row.id}/edit`)
        }, { default: () => 'Edit' }),
        h(NButton, {
          size: 'small',
          type: 'error',
          secondary: true,
          onClick: () => deleteBrand(row.id)
        }, { default: () => 'Delete' })
      ]
    })
  }
]
</script>

<template>
  <Head title="Brands" />

  <AdminLayout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <div>
        <h2 style="margin: 0;">Brands</h2>
        <p style="color: #999; margin: 4px 0 0 0; font-size: 14px;">Manage your product brands</p>
      </div>
      <n-button type="primary" @click="router.visit('/admin/brands/create')">
        <template #icon><n-icon><Icon icon="carbon:add" /></n-icon></template>
        Add Brand
      </n-button>
    </div>

    <n-card>
      <template #header>
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <strong>Brands List</strong>
          <n-input
            v-model:value="searchQuery"
            placeholder="Search brands..."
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
        v-if="brands.data?.length > 0"
        :columns="columns"
        :data="brands.data"
        :bordered="false"
      />
      <n-empty v-else description="No brands found">
        <template #extra>
          <n-button type="primary" size="small" @click="router.visit('/admin/brands/create')">
            Create your first brand
          </n-button>
        </template>
      </n-empty>
    </n-card>
  </AdminLayout>
</template>
