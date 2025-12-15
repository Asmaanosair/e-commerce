<script setup>
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardHeader,
  CButton,
  CBadge,
  CFormSelect,
  CAlert
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilArrowLeft, cilPrint, cilCheckCircle } from '@coreui/icons'

const props = defineProps({
  order: {
    type: Object,
    required: true
  }
})

const statusForm = useForm({
  status: props.order.status
})

const updateStatus = () => {
  statusForm.put(`/admin/orders/${props.order.id}/status`, {
    preserveScroll: true,
    onSuccess: () => {
      // Success handled by Inertia
    }
  })
}

const printInvoice = () => {
  window.print()
}

const getPaymentStatusColor = (status) => {
  const colors = {
    'pending': 'warning',
    'paid': 'success',
    'failed': 'danger',
    'refunded': 'info'
  }
  return colors[status] || 'secondary'
}

const getOrderStatusColor = (status) => {
  const colors = {
    'pending': 'warning',
    'processing': 'info',
    'shipped': 'primary',
    'delivered': 'success',
    'cancelled': 'danger'
  }
  return colors[status] || 'secondary'
}

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD'
  }).format(amount)
}

const formatDate = (date) => {
  return new Date(date).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>

<template>
  <Head :title="`Order #${order.order_number}`" />

  <AdminLayout>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Order #{{ order.order_number }}</h1>
        <p class="text-muted mb-0 small">{{ formatDate(order.created_at) }}</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <Link href="/admin/orders">
          <CButton color="secondary" variant="outline" class="d-flex align-items-center gap-2">
            <CIcon :icon="cilArrowLeft" />
            <span class="d-none d-md-inline">Back to Orders</span>
            <span class="d-md-none">Back</span>
          </CButton>
        </Link>
        <CButton
          color="primary"
          variant="outline"
          class="d-flex align-items-center gap-2"
          @click="printInvoice"
        >
          <CIcon :icon="cilPrint" />
          <span class="d-none d-md-inline">Print Invoice</span>
          <span class="d-md-none">Print</span>
        </CButton>
      </div>
    </div>

    <CRow class="g-3 g-md-4">
      <!-- Order Status -->
      <CCol cols="12">
        <CCard>
          <CCardHeader>
            <strong>Order Status</strong>
          </CCardHeader>
          <CCardBody>
            <CRow class="align-items-end g-3">
              <CCol cols="12" md="4">
                <label class="form-label small text-muted mb-1">Payment Status</label>
                <div>
                  <CBadge :color="getPaymentStatusColor(order.payment_status)" class="text-uppercase">
                    {{ order.payment_status }}
                  </CBadge>
                </div>
              </CCol>
              <CCol cols="12" md="4">
                <label class="form-label small text-muted mb-1">Order Status</label>
                <CFormSelect
                  v-model="statusForm.status"
                  :disabled="statusForm.processing"
                >
                  <option value="pending">Pending</option>
                  <option value="processing">Processing</option>
                  <option value="shipped">Shipped</option>
                  <option value="delivered">Delivered</option>
                  <option value="cancelled">Cancelled</option>
                </CFormSelect>
              </CCol>
              <CCol cols="12" md="4">
                <CButton
                  color="success"
                  class="w-100 d-flex align-items-center justify-content-center gap-2"
                  :disabled="statusForm.processing || statusForm.status === order.status"
                  @click="updateStatus"
                >
                  <CIcon :icon="cilCheckCircle" />
                  <span>{{ statusForm.processing ? 'Updating...' : 'Update Status' }}</span>
                </CButton>
              </CCol>
            </CRow>
          </CCardBody>
        </CCard>
      </CCol>

      <!-- Customer Information -->
      <CCol cols="12" lg="6">
        <CCard class="h-100">
          <CCardHeader>
            <strong>Customer Information</strong>
          </CCardHeader>
          <CCardBody>
            <div class="mb-3">
              <div class="small text-muted mb-1">Name</div>
              <div class="fw-semibold">{{ order.customer_name }}</div>
            </div>
            <div class="mb-3">
              <div class="small text-muted mb-1">Email</div>
              <div>{{ order.customer_email }}</div>
            </div>
            <div class="mb-3">
              <div class="small text-muted mb-1">Phone</div>
              <div>{{ order.customer_phone || 'N/A' }}</div>
            </div>
            <div>
              <div class="small text-muted mb-1">Shipping Address</div>
              <div>{{ order.shipping_address }}</div>
            </div>
          </CCardBody>
        </CCard>
      </CCol>

      <!-- Order Summary -->
      <CCol cols="12" lg="6">
        <CCard class="h-100">
          <CCardHeader>
            <strong>Order Summary</strong>
          </CCardHeader>
          <CCardBody>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Subtotal</span>
              <span>{{ formatCurrency(order.subtotal) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Tax</span>
              <span>{{ formatCurrency(order.tax) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Shipping</span>
              <span>{{ formatCurrency(order.shipping_cost) }}</span>
            </div>
            <div v-if="order.discount > 0" class="d-flex justify-content-between mb-2">
              <span class="text-muted">Discount</span>
              <span class="text-success">-{{ formatCurrency(order.discount) }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total</span>
              <span class="fw-bold fs-5">{{ formatCurrency(order.total) }}</span>
            </div>
          </CCardBody>
        </CCard>
      </CCol>

      <!-- Order Items -->
      <CCol cols="12">
        <CCard>
          <CCardHeader>
            <strong>Order Items</strong>
          </CCardHeader>
          <CCardBody class="p-0">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="px-3">Product</th>
                    <th class="text-center d-none d-md-table-cell">SKU</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-end">Price</th>
                    <th class="text-end">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in order.items" :key="item.id">
                    <td class="px-3">
                      <div class="fw-semibold">{{ item.product_name }}</div>
                      <div class="small text-muted d-md-none">SKU: {{ item.sku }}</div>
                    </td>
                    <td class="text-center d-none d-md-table-cell">
                      <code class="small">{{ item.sku }}</code>
                    </td>
                    <td class="text-center">
                      <CBadge color="info">{{ item.quantity }}</CBadge>
                    </td>
                    <td class="text-end">{{ formatCurrency(item.price) }}</td>
                    <td class="text-end fw-semibold">{{ formatCurrency(item.price * item.quantity) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </CCardBody>
        </CCard>
      </CCol>

      <!-- Payment Information -->
      <CCol cols="12">
        <CCard>
          <CCardHeader>
            <strong>Payment Information</strong>
          </CCardHeader>
          <CCardBody>
            <CRow class="g-3">
              <CCol cols="12" md="4">
                <div class="small text-muted mb-1">Payment Method</div>
                <div class="fw-semibold">{{ order.payment_method || 'N/A' }}</div>
              </CCol>
              <CCol cols="12" md="4">
                <div class="small text-muted mb-1">Transaction ID</div>
                <div>
                  <code v-if="order.transaction_id">{{ order.transaction_id }}</code>
                  <span v-else class="text-muted">N/A</span>
                </div>
              </CCol>
              <CCol cols="12" md="4">
                <div class="small text-muted mb-1">Payment Date</div>
                <div>{{ order.paid_at ? formatDate(order.paid_at) : 'Not paid' }}</div>
              </CCol>
            </CRow>
          </CCardBody>
        </CCard>
      </CCol>

      <!-- Order Notes -->
      <CCol v-if="order.notes" cols="12">
        <CCard>
          <CCardHeader>
            <strong>Order Notes</strong>
          </CCardHeader>
          <CCardBody>
            <p class="mb-0">{{ order.notes }}</p>
          </CCardBody>
        </CCard>
      </CCol>
    </CRow>
  </AdminLayout>
</template>

<style scoped>
@media (min-width: 768px) {
  .h2-md {
    font-size: 2rem;
  }
}

.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

@media print {
  .no-print {
    display: none !important;
  }
}
</style>
