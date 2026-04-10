<script setup>
import { Head } from '@inertiajs/vue3'
import { h } from 'vue'
import AdminLayout from '../Layouts/AdminLayout.vue'
import { NCard, NGrid, NGridItem, NStatistic, NDataTable, NTag, NSpace, NIcon, NEmpty } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  stats: {
    type: Object,
    default: () => ({
      totalOrders: 0,
      totalCustomers: 0,
      totalRevenue: 0,
      totalProducts: 0
    })
  },
  recentOrders: {
    type: Array,
    default: () => []
  }
})

const orderColumns = [
  {
    title: 'Order',
    key: 'order_number',
    render: (row) => `#${row.order_number}`
  },
  {
    title: 'Customer',
    key: 'customer_name',
    render: (row) => h('div', { class: 'customer-cell' }, [
      h('div', {
        class: 'customer-avatar',
        style: {
          display: 'inline-flex',
          alignItems: 'center',
          justifyContent: 'center',
          width: '32px',
          height: '32px',
          borderRadius: '50%',
          backgroundColor: '#18a058',
          color: 'white',
          marginRight: '8px'
        }
      }, row.customer_name?.charAt(0)?.toUpperCase() || 'C'),
      h('span', row.customer_name)
    ])
  },
  {
    title: 'Total',
    key: 'total',
    render: (row) => `$${Number(row.total).toLocaleString()}`
  },
  {
    title: 'Status',
    key: 'status',
    render: (row) => {
      const statusMap = {
        completed: 'success',
        pending: 'warning',
        processing: 'info',
        cancelled: 'error'
      }
      return h(NTag, {
        type: statusMap[row.status] || 'default',
        size: 'small'
      }, { default: () => row.status })
    }
  },
  {
    title: 'Date',
    key: 'created_at'
  }
]
</script>

<template>
  <Head title="Dashboard" />

  <AdminLayout>
    <n-grid :x-gap="16" :y-gap="16" :cols="4" responsive="screen">
      <n-grid-item>
        <n-card>
          <n-statistic label="Orders" :value="stats.totalOrders">
            <template #prefix>
              <n-icon :size="24" color="#18a058">
                <Icon icon="carbon:shopping-cart" />
              </n-icon>
            </template>
          </n-statistic>
        </n-card>
      </n-grid-item>

      <n-grid-item>
        <n-card>
          <n-statistic label="Customers" :value="stats.totalCustomers">
            <template #prefix>
              <n-icon :size="24" color="#2080f0">
                <Icon icon="carbon:user-multiple" />
              </n-icon>
            </template>
          </n-statistic>
        </n-card>
      </n-grid-item>

      <n-grid-item>
        <n-card>
          <n-statistic label="Revenue" :value="`$${stats.totalRevenue.toLocaleString()}`">
            <template #prefix>
              <n-icon :size="24" color="#f0a020">
                <Icon icon="carbon:currency-dollar" />
              </n-icon>
            </template>
          </n-statistic>
        </n-card>
      </n-grid-item>

      <n-grid-item>
        <n-card>
          <n-statistic label="Products" :value="stats.totalProducts">
            <template #prefix>
              <n-icon :size="24" color="#d03050">
                <Icon icon="carbon:product" />
              </n-icon>
            </template>
          </n-statistic>
        </n-card>
      </n-grid-item>
    </n-grid>

    <n-card title="Recent Orders" style="margin-top: 16px;">
      <n-data-table
        v-if="recentOrders.length > 0"
        :columns="orderColumns"
        :data="recentOrders"
        :bordered="false"
      />
      <n-empty v-else description="No orders yet" />
    </n-card>
  </AdminLayout>
</template>

<style scoped>
.customer-cell {
  display: flex;
  align-items: center;
}
</style>
