<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardHeader,
  CButton,
  CFormInput,
  CInputGroup,
  CInputGroupText,
  CBadge
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilSearch, cilInfo } from '@coreui/icons'

const props = defineProps({
  orders: {
    type: Object,
    required: true
  },
  filters: {
    type: Object,
    default: () => ({})
  }
})

const searchQuery = ref(props.filters.search || '')

const search = () => {
  router.get('/admin/orders', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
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
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}
</script>

<template>
  <Head title="Orders" />

  <AdminLayout>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Orders</h1>
        <p class="text-muted mb-0 small">Manage customer orders</p>
      </div>
    </div>

    <CRow>
      <CCol cols="12">
        <CCard>
          <CCardHeader class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <strong>Orders List</strong>
            <CInputGroup style="max-width: 300px;">
              <CInputGroupText>
                <CIcon :icon="cilSearch" />
              </CInputGroupText>
              <CFormInput
                v-model="searchQuery"
                placeholder="Search orders..."
                @keyup.enter="search"
              />
            </CInputGroup>
          </CCardHeader>
          <CCardBody class="p-0">
            <div v-if="orders.data.length === 0" class="text-center text-muted py-5">
              <p class="mb-0">No orders found</p>
            </div>
            <div v-else class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="px-3">Order #</th>
                    <th>Customer</th>
                    <th class="text-end d-none d-lg-table-cell">Total</th>
                    <th class="text-center d-none d-md-table-cell">Payment</th>
                    <th class="text-center">Status</th>
                    <th class="d-none d-xl-table-cell">Date</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="order in orders.data" :key="order.id">
                    <td class="px-3">
                      <div class="fw-semibold">#{{ order.order_number }}</div>
                      <div class="small text-muted d-xl-none">{{ formatDate(order.created_at) }}</div>
                    </td>
                    <td>
                      <div class="fw-semibold">{{ order.customer_name }}</div>
                      <div class="small text-muted d-none d-md-block">{{ order.customer_email }}</div>
                    </td>
                    <td class="text-end d-none d-lg-table-cell">
                      <span class="fw-semibold">{{ formatCurrency(order.total) }}</span>
                    </td>
                    <td class="text-center d-none d-md-table-cell">
                      <CBadge :color="getPaymentStatusColor(order.payment_status)">
                        {{ order.payment_status }}
                      </CBadge>
                    </td>
                    <td class="text-center">
                      <CBadge :color="getOrderStatusColor(order.status)">
                        {{ order.status }}
                      </CBadge>
                      <div class="small text-muted d-lg-none mt-1">
                        {{ formatCurrency(order.total) }}
                      </div>
                    </td>
                    <td class="d-none d-xl-table-cell">
                      {{ formatDate(order.created_at) }}
                    </td>
                    <td class="text-center">
                      <Link :href="`/admin/orders/${order.id}`">
                        <CButton color="primary" variant="ghost" size="sm">
                          <CIcon :icon="cilInfo" />
                        </CButton>
                      </Link>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </CCardBody>
        </CCard>

        <!-- Pagination -->
        <div v-if="orders.links.length > 3" class="d-flex justify-content-center mt-4">
          <nav>
            <ul class="pagination flex-wrap">
              <li
                v-for="(link, index) in orders.links"
                :key="index"
                class="page-item"
                :class="{ active: link.active, disabled: !link.url }"
              >
                <Link
                  v-if="link.url"
                  :href="link.url"
                  class="page-link"
                  v-html="link.label"
                  preserve-state
                />
                <span v-else class="page-link" v-html="link.label" />
              </li>
            </ul>
          </nav>
        </div>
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

.pagination {
  gap: 0.25rem;
}

.page-link {
  border-radius: 0.375rem;
}
</style>
