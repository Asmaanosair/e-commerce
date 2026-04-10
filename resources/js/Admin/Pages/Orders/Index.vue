<script setup>
import { ref, h } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NDataTable, NButton, NTag, NSpace, NIcon, NEmpty, NInput } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  orders: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) }
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/admin/orders', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const getPaymentStatusType = (status) => {
  const map = { pending: 'warning', paid: 'success', failed: 'error', refunded: 'info' }
  return map[status] || 'default'
}

const getOrderStatusType = (status) => {
  const map = { pending: 'warning', processing: 'info', shipped: 'default', delivered: 'success', cancelled: 'error' }
  return map[status] || 'default'
}

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount)
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

const columns = [
  {
    title: 'Order #',
    key: 'order_number',
    render: (row) => h('strong', `#${row.order_number}`)
  },
  {
    title: 'Customer',
    key: 'customer_name',
    render: (row) => h('div', [
      h('div', { style: { fontWeight: '600' } }, row.customer_name),
      h('div', { style: { fontSize: '12px', color: '#999' } }, row.customer_email)
    ])
  },
  {
    title: 'Total',
    key: 'total',
    render: (row) => h('strong', formatCurrency(row.total))
  },
  {
    title: 'Payment',
    key: 'payment_status',
    render: (row) => h(NTag, { type: getPaymentStatusType(row.payment_status), size: 'small' }, { default: () => row.payment_status })
  },
  {
    title: 'Status',
    key: 'status',
    render: (row) => h(NTag, { type: getOrderStatusType(row.status), size: 'small' }, { default: () => row.status })
  },
  {
    title: 'Date',
    key: 'created_at',
    render: (row) => formatDate(row.created_at)
  },
  {
    title: 'Actions',
    key: 'actions',
    render: (row) => h(NButton, {
      size: 'small',
      type: 'info',
      secondary: true,
      onClick: () => router.visit(`/admin/orders/${row.id}`)
    }, { default: () => 'View' })
  }
]
</script>

<template>
  <Head title="Orders" />

  <AdminLayout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <div>
        <h2 style="margin: 0;">Orders</h2>
        <p style="color: #999; margin: 4px 0 0 0; font-size: 14px;">Manage customer orders</p>
      </div>
    </div>

    <n-card>
      <template #header>
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <strong>Orders List</strong>
          <n-input
            v-model:value="searchQuery"
            placeholder="Search orders..."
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
        v-if="orders.data?.length > 0"
        :columns="columns"
        :data="orders.data"
        :bordered="false"
      />
      <n-empty v-else description="No orders found" />
    </n-card>
  </AdminLayout>
</template>
