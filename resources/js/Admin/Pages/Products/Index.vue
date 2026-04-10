<script setup>
import { h } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NDataTable, NButton, NTag, NSpace, NIcon, NEmpty } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  products: Object,
  filters: Object
})

const deleteProduct = (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    router.delete(`/admin/products/${id}`)
  }
}

const columns = [
  { title: 'Name', key: 'name' },
  { title: 'SKU', key: 'sku' },
  {
    title: 'Price',
    key: 'price',
    render: (row) => `$${row.price}`
  },
  { title: 'Stock', key: 'stock_quantity' },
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
          onClick: () => router.visit(`/admin/products/${row.id}/edit`)
        }, { default: () => 'Edit' }),
        h(NButton, {
          size: 'small',
          type: 'error',
          secondary: true,
          onClick: () => deleteProduct(row.id)
        }, { default: () => 'Delete' })
      ]
    })
  }
]
</script>

<template>
  <Head title="Products" />

  <AdminLayout>
    <n-card>
      <template #header>
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <strong>Products</strong>
          <n-button type="primary" @click="router.visit('/admin/products/create')">
            <template #icon><n-icon><Icon icon="carbon:add" /></n-icon></template>
            Add Product
          </n-button>
        </div>
      </template>

      <n-data-table
        v-if="products?.data?.length > 0"
        :columns="columns"
        :data="products.data"
        :bordered="false"
      />
      <n-empty v-else description="No products found" />
    </n-card>
  </AdminLayout>
</template>
