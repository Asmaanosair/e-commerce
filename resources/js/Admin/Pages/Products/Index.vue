<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardHeader,
  CButton,
  CTable,
  CTableHead,
  CTableRow,
  CTableHeaderCell,
  CTableBody,
  CTableDataCell,
  CBadge
} from '@coreui/vue'

const props = defineProps({
  products: Object,
  filters: Object
})

const deleteProduct = (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    router.delete(`/admin/products/${id}`)
  }
}
</script>

<template>
  <Head title="Products" />

  <AdminLayout>
    <CRow>
      <CCol>
        <CCard>
          <CCardHeader class="d-flex justify-content-between align-items-center">
            <strong>Products</strong>
            <Link :href="route('admin.products.create')">
              <CButton color="primary">Add Product</CButton>
            </Link>
          </CCardHeader>
          <CCardBody>
            <CTable hover>
              <CTableHead>
                <CTableRow>
                  <CTableHeaderCell>Name</CTableHeaderCell>
                  <CTableHeaderCell>SKU</CTableHeaderCell>
                  <CTableHeaderCell>Price</CTableHeaderCell>
                  <CTableHeaderCell>Stock</CTableHeaderCell>
                  <CTableHeaderCell>Status</CTableHeaderCell>
                  <CTableHeaderCell>Actions</CTableHeaderCell>
                </CTableRow>
              </CTableHead>
              <CTableBody>
                <CTableRow v-for="product in products.data" :key="product.id">
                  <CTableDataCell>{{ product.name }}</CTableDataCell>
                  <CTableDataCell>{{ product.sku }}</CTableDataCell>
                  <CTableDataCell>${{ product.price }}</CTableDataCell>
                  <CTableDataCell>{{ product.stock_quantity }}</CTableDataCell>
                  <CTableDataCell>
                    <CBadge :color="product.is_active ? 'success' : 'secondary'">
                      {{ product.is_active ? 'Active' : 'Inactive' }}
                    </CBadge>
                  </CTableDataCell>
                  <CTableDataCell>
                    <Link :href="route('admin.products.edit', product.id)">
                      <CButton color="info" size="sm" class="me-2">Edit</CButton>
                    </Link>
                    <CButton color="danger" size="sm" @click="deleteProduct(product.id)">
                      Delete
                    </CButton>
                  </CTableDataCell>
                </CTableRow>
              </CTableBody>
            </CTable>
          </CCardBody>
        </CCard>
      </CCol>
    </CRow>
  </AdminLayout>
</template>
