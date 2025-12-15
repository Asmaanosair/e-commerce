<script setup>
import { Head } from '@inertiajs/vue3'
import AdminLayout from '../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CWidgetStatsA,
  CCard,
  CCardBody,
  CCardHeader,
  CTable,
  CTableHead,
  CTableRow,
  CTableHeaderCell,
  CTableBody,
  CTableDataCell,
  CBadge
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilChart, cilPeople, cilDollar, cilBasket, cilUser } from '@coreui/icons'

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
</script>

<template>
  <Head title="Dashboard" />

  <AdminLayout>
    <CRow>
      <CCol sm="6" lg="3">
        <CWidgetStatsA
          class="mb-4"
          color="primary"
          :value="stats.totalOrders.toString()"
          title="Orders"
        >
          <template #chart>
            <CIcon :icon="cilChart" height="70" class="my-4 text-white" />
          </template>
        </CWidgetStatsA>
      </CCol>
      <CCol sm="6" lg="3">
        <CWidgetStatsA
          class="mb-4"
          color="info"
          :value="stats.totalCustomers.toString()"
          title="Customers"
        >
          <template #chart>
            <CIcon :icon="cilPeople" height="70" class="my-4 text-white" />
          </template>
        </CWidgetStatsA>
      </CCol>
      <CCol sm="6" lg="3">
        <CWidgetStatsA
          class="mb-4"
          color="warning"
          :value="`$${stats.totalRevenue.toLocaleString()}`"
          title="Revenue"
        >
          <template #chart>
            <CIcon :icon="cilDollar" height="70" class="my-4 text-white" />
          </template>
        </CWidgetStatsA>
      </CCol>
      <CCol sm="6" lg="3">
        <CWidgetStatsA
          class="mb-4"
          color="danger"
          :value="stats.totalProducts.toString()"
          title="Products"
        >
          <template #chart>
            <CIcon :icon="cilBasket" height="70" class="my-4 text-white" />
          </template>
        </CWidgetStatsA>
      </CCol>
    </CRow>

    <CCard class="mb-4">
      <CCardHeader>
        <strong>Recent Orders</strong>
      </CCardHeader>
      <CCardBody>
        <CTable v-if="recentOrders.length > 0" align="middle" class="mb-0 border" hover responsive>
          <CTableHead color="light">
            <CTableRow>
              <CTableHeaderCell class="text-center">
                <CIcon :icon="cilUser" />
              </CTableHeaderCell>
              <CTableHeaderCell>Order</CTableHeaderCell>
              <CTableHeaderCell class="text-center">Customer</CTableHeaderCell>
              <CTableHeaderCell>Total</CTableHeaderCell>
              <CTableHeaderCell class="text-center">Status</CTableHeaderCell>
              <CTableHeaderCell>Date</CTableHeaderCell>
            </CTableRow>
          </CTableHead>
          <CTableBody>
            <CTableRow v-for="order in recentOrders" :key="order.id">
              <CTableDataCell class="text-center">
                <div class="avatar avatar-md">
                  <div class="avatar-init bg-primary text-white">
                    {{ order.customer_name?.charAt(0)?.toUpperCase() || 'C' }}
                  </div>
                </div>
              </CTableDataCell>
              <CTableDataCell>
                <div class="fw-semibold">#{{ order.order_number }}</div>
              </CTableDataCell>
              <CTableDataCell class="text-center">
                <div>{{ order.customer_name }}</div>
              </CTableDataCell>
              <CTableDataCell>
                <div class="fw-semibold">${{ order.total }}</div>
              </CTableDataCell>
              <CTableDataCell class="text-center">
                <CBadge
                  :color="
                    order.status === 'completed' ? 'success' :
                    order.status === 'pending' ? 'warning' :
                    order.status === 'processing' ? 'info' : 'danger'
                  "
                >
                  {{ order.status }}
                </CBadge>
              </CTableDataCell>
              <CTableDataCell>
                <div class="small text-medium-emphasis">{{ order.created_at }}</div>
              </CTableDataCell>
            </CTableRow>
          </CTableBody>
        </CTable>
        <div v-else class="text-center py-5">
          <p class="text-medium-emphasis">No orders yet</p>
        </div>
      </CCardBody>
    </CCard>
  </AdminLayout>
</template>

<style scoped>
.avatar-init {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}
</style>
