<script setup>
import { h } from 'vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NButton, NTag, NSpace, NIcon, NGrid, NGridItem, NSelect, NDataTable, NDescriptions, NDescriptionsItem } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  order: { type: Object, required: true }
})

const statusForm = useForm({
  status: props.order.status
})

const updateStatus = () => {
  statusForm.patch(`/admin/orders/${props.order.id}/status`, {
    preserveScroll: true
  })
}

const printInvoice = () => {
  window.print()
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
  return new Date(date).toLocaleString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
  })
}

const statusOptions = [
  { label: 'Pending', value: 'pending' },
  { label: 'Processing', value: 'processing' },
  { label: 'Shipped', value: 'shipped' },
  { label: 'Delivered', value: 'delivered' },
  { label: 'Cancelled', value: 'cancelled' }
]

const itemColumns = [
  { title: 'Product', key: 'product_name' },
  { title: 'SKU', key: 'sku', render: (row) => h('code', row.sku) },
  {
    title: 'Quantity',
    key: 'quantity',
    render: (row) => h(NTag, { type: 'info', size: 'small' }, { default: () => row.quantity })
  },
  { title: 'Price', key: 'price', render: (row) => formatCurrency(row.price) },
  {
    title: 'Total',
    key: 'total',
    render: (row) => h('strong', formatCurrency(row.price * row.quantity))
  }
]
</script>

<template>
  <Head :title="`Order #${order.order_number}`" />

  <AdminLayout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <div>
        <h2 style="margin: 0;">Order #{{ order.order_number }}</h2>
        <p style="color: #999; margin: 4px 0 0 0; font-size: 14px;">{{ formatDate(order.created_at) }}</p>
      </div>
      <n-space>
        <n-button secondary @click="router.visit('/admin/orders')">
          <template #icon><n-icon><Icon icon="carbon:arrow-left" /></n-icon></template>
          Back to Orders
        </n-button>
        <n-button secondary @click="printInvoice">
          <template #icon><n-icon><Icon icon="carbon:printer" /></n-icon></template>
          Print Invoice
        </n-button>
      </n-space>
    </div>

    <n-grid :cols="1" :y-gap="16">
      <!-- Order Status -->
      <n-grid-item>
        <n-card title="Order Status">
          <n-grid :cols="3" :x-gap="16" style="align-items: flex-end;">
            <n-grid-item>
              <div style="margin-bottom: 4px; font-size: 12px; color: #999;">Payment Status</div>
              <n-tag :type="getPaymentStatusType(order.payment_status)" size="large" style="text-transform: uppercase;">
                {{ order.payment_status }}
              </n-tag>
            </n-grid-item>
            <n-grid-item>
              <div style="margin-bottom: 4px; font-size: 12px; color: #999;">Order Status</div>
              <n-select v-model:value="statusForm.status" :options="statusOptions" :disabled="statusForm.processing" />
            </n-grid-item>
            <n-grid-item>
              <n-button
                type="success"
                block
                :loading="statusForm.processing"
                :disabled="statusForm.processing || statusForm.status === order.status"
                @click="updateStatus"
              >
                <template #icon><n-icon><Icon icon="carbon:checkmark-filled" /></n-icon></template>
                Update Status
              </n-button>
            </n-grid-item>
          </n-grid>
        </n-card>
      </n-grid-item>

      <!-- Customer + Summary -->
      <n-grid-item>
        <n-grid :cols="2" :x-gap="16">
          <n-grid-item>
            <n-card title="Customer Information" style="height: 100%;">
              <n-descriptions :column="1" label-placement="top">
                <n-descriptions-item label="Name">{{ order.customer_name }}</n-descriptions-item>
                <n-descriptions-item label="Email">{{ order.customer_email }}</n-descriptions-item>
                <n-descriptions-item label="Phone">{{ order.customer_phone || 'N/A' }}</n-descriptions-item>
                <n-descriptions-item label="Shipping Address">{{ order.shipping_address }}</n-descriptions-item>
              </n-descriptions>
            </n-card>
          </n-grid-item>
          <n-grid-item>
            <n-card title="Order Summary" style="height: 100%;">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #999;">Subtotal</span>
                <span>{{ formatCurrency(order.subtotal) }}</span>
              </div>
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #999;">Tax</span>
                <span>{{ formatCurrency(order.tax) }}</span>
              </div>
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #999;">Shipping</span>
                <span>{{ formatCurrency(order.shipping_cost) }}</span>
              </div>
              <div v-if="order.discount > 0" style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #999;">Discount</span>
                <span style="color: #18a058;">-{{ formatCurrency(order.discount) }}</span>
              </div>
              <hr style="margin: 12px 0;">
              <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 18px;">
                <span>Total</span>
                <span>{{ formatCurrency(order.total) }}</span>
              </div>
            </n-card>
          </n-grid-item>
        </n-grid>
      </n-grid-item>

      <!-- Order Items -->
      <n-grid-item>
        <n-card title="Order Items">
          <n-data-table :columns="itemColumns" :data="order.items || []" :bordered="false" />
        </n-card>
      </n-grid-item>

      <!-- Payment Information -->
      <n-grid-item>
        <n-card title="Payment Information">
          <n-descriptions :column="3">
            <n-descriptions-item label="Payment Method">{{ order.payment_method || 'N/A' }}</n-descriptions-item>
            <n-descriptions-item label="Transaction ID">
              <code v-if="order.transaction_id">{{ order.transaction_id }}</code>
              <span v-else style="color: #999;">N/A</span>
            </n-descriptions-item>
            <n-descriptions-item label="Payment Date">{{ order.paid_at ? formatDate(order.paid_at) : 'Not paid' }}</n-descriptions-item>
          </n-descriptions>
        </n-card>
      </n-grid-item>

      <!-- Order Notes -->
      <n-grid-item v-if="order.notes">
        <n-card title="Order Notes">
          <p style="margin: 0;">{{ order.notes }}</p>
        </n-card>
      </n-grid-item>
    </n-grid>
  </AdminLayout>
</template>
