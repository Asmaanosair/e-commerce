<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardHeader,
  CButton,
  CForm,
  CFormInput,
  CFormLabel,
  CFormTextarea,
  CFormSelect,
  CFormCheck
} from '@coreui/vue'

const props = defineProps({
  product: Object,
  categories: Array,
  brands: Array
})

const form = useForm({
  name: props.product.name,
  sku: props.product.sku,
  category_id: props.product.category_id,
  brand_id: props.product.brand_id,
  description: props.product.description,
  price: props.product.price,
  stock_quantity: props.product.stock_quantity,
  is_active: props.product.is_active
})

const submit = () => {
  form.put(`/admin/products/${props.product.id}`)
}
</script>

<template>
  <Head title="Edit Product" />

  <AdminLayout>
    <CRow>
      <CCol :md="8">
        <CCard>
          <CCardHeader>
            <strong>Edit Product</strong>
          </CCardHeader>
          <CCardBody>
            <CForm @submit.prevent="submit">
              <div class="mb-3">
                <CFormLabel>Product Name</CFormLabel>
                <CFormInput v-model="form.name" required />
                <div v-if="form.errors.name" class="text-danger">{{ form.errors.name }}</div>
              </div>

              <div class="mb-3">
                <CFormLabel>SKU</CFormLabel>
                <CFormInput v-model="form.sku" required />
                <div v-if="form.errors.sku" class="text-danger">{{ form.errors.sku }}</div>
              </div>

              <CRow>
                <CCol :md="6">
                  <div class="mb-3">
                    <CFormLabel>Category</CFormLabel>
                    <CFormSelect v-model="form.category_id">
                      <option value="">Select Category</option>
                      <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                      </option>
                    </CFormSelect>
                  </div>
                </CCol>
                <CCol :md="6">
                  <div class="mb-3">
                    <CFormLabel>Brand</CFormLabel>
                    <CFormSelect v-model="form.brand_id">
                      <option value="">Select Brand</option>
                      <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                        {{ brand.name }}
                      </option>
                    </CFormSelect>
                  </div>
                </CCol>
              </CRow>

              <div class="mb-3">
                <CFormLabel>Description</CFormLabel>
                <CFormTextarea v-model="form.description" rows="4" />
              </div>

              <CRow>
                <CCol :md="6">
                  <div class="mb-3">
                    <CFormLabel>Price</CFormLabel>
                    <CFormInput v-model="form.price" type="number" step="0.01" required />
                    <div v-if="form.errors.price" class="text-danger">{{ form.errors.price }}</div>
                  </div>
                </CCol>
                <CCol :md="6">
                  <div class="mb-3">
                    <CFormLabel>Stock Quantity</CFormLabel>
                    <CFormInput v-model="form.stock_quantity" type="number" required />
                    <div v-if="form.errors.stock_quantity" class="text-danger">{{ form.errors.stock_quantity }}</div>
                  </div>
                </CCol>
              </CRow>

              <div class="mb-3">
                <CFormCheck v-model="form.is_active" label="Active" />
              </div>

              <CButton color="primary" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Updating...' : 'Update Product' }}
              </CButton>
            </CForm>
          </CCardBody>
        </CCard>
      </CCol>
    </CRow>
  </AdminLayout>
</template>
