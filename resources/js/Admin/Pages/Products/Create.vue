<script setup>
import { Head, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NForm, NFormItem, NInput, NInputNumber, NButton, NSelect, NSwitch, NGrid, NGridItem } from 'naive-ui'

const props = defineProps({
  categories: Array,
  brands: Array
})

const form = useForm({
  name: '',
  sku: '',
  category_id: null,
  brand_id: null,
  description: '',
  price: '',
  stock_quantity: 0,
  is_active: true
})

const categoryOptions = (props.categories || []).map(c => ({ label: c.name, value: c.id }))
const brandOptions = (props.brands || []).map(b => ({ label: b.name, value: b.id }))

const submit = () => {
  form.post('/admin/products')
}
</script>

<template>
  <Head title="Create Product" />

  <AdminLayout>
    <n-card title="Create New Product">
      <form @submit.prevent="submit">
        <n-form-item label="Product Name" :validation-status="form.errors.name ? 'error' : undefined" :feedback="form.errors.name">
          <n-input v-model:value="form.name" placeholder="Product name" />
        </n-form-item>

        <n-form-item label="SKU" :validation-status="form.errors.sku ? 'error' : undefined" :feedback="form.errors.sku">
          <n-input v-model:value="form.sku" placeholder="SKU" />
        </n-form-item>

        <n-grid :cols="2" :x-gap="16">
          <n-grid-item>
            <n-form-item label="Category">
              <n-select v-model:value="form.category_id" :options="categoryOptions" placeholder="Select Category" clearable />
            </n-form-item>
          </n-grid-item>
          <n-grid-item>
            <n-form-item label="Brand">
              <n-select v-model:value="form.brand_id" :options="brandOptions" placeholder="Select Brand" clearable />
            </n-form-item>
          </n-grid-item>
        </n-grid>

        <n-form-item label="Description">
          <n-input v-model:value="form.description" type="textarea" :rows="4" placeholder="Product description" />
        </n-form-item>

        <n-grid :cols="2" :x-gap="16">
          <n-grid-item>
            <n-form-item label="Price" :validation-status="form.errors.price ? 'error' : undefined" :feedback="form.errors.price">
              <n-input v-model:value="form.price" placeholder="0.00" />
            </n-form-item>
          </n-grid-item>
          <n-grid-item>
            <n-form-item label="Stock Quantity" :validation-status="form.errors.stock_quantity ? 'error' : undefined" :feedback="form.errors.stock_quantity">
              <n-input-number v-model:value="form.stock_quantity" :min="0" style="width: 100%;" />
            </n-form-item>
          </n-grid-item>
        </n-grid>

        <n-form-item label="Active">
          <n-switch v-model:value="form.is_active" />
        </n-form-item>

        <n-button type="primary" attr-type="submit" :loading="form.processing" :disabled="form.processing">
          {{ form.processing ? 'Creating...' : 'Create Product' }}
        </n-button>
      </form>
    </n-card>
  </AdminLayout>
</template>
