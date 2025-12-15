<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import {
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardHeader,
  CButton,
  CForm,
  CFormLabel,
  CFormInput,
  CFormTextarea,
  CFormSelect,
  CFormCheck
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilArrowLeft, cilSave } from '@coreui/icons'

const props = defineProps({
  category: {
    type: Object,
    required: true
  },
  categories: {
    type: Array,
    default: () => []
  }
})

const form = useForm({
  name_en: props.category.name_en || '',
  name_ar: props.category.name_ar || '',
  slug: props.category.slug || '',
  parent_id: props.category.parent_id || null,
  description_en: props.category.description_en || '',
  description_ar: props.category.description_ar || '',
  sort_order: props.category.sort_order || 0,
  is_active: props.category.is_active ?? true,
  show_in_menu: props.category.show_in_menu ?? true,
  meta_title_en: props.category.meta_title_en || '',
  meta_title_ar: props.category.meta_title_ar || '',
  meta_description_en: props.category.meta_description_en || '',
  meta_description_ar: props.category.meta_description_ar || ''
})

const submit = () => {
  form.put(`/admin/categories/${props.category.id}`, {
    preserveScroll: true
  })
}
</script>

<template>
  <Head :title="`Edit ${category.name}`" />

  <AdminLayout>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Edit Category</h1>
        <p class="text-muted mb-0 small">Update category information</p>
      </div>
      <Link href="/admin/categories">
        <CButton color="secondary" variant="outline" class="d-flex align-items-center gap-2">
          <CIcon :icon="cilArrowLeft" />
          <span>Back to Categories</span>
        </CButton>
      </Link>
    </div>

    <CForm @submit.prevent="submit">
      <CRow class="g-3 g-md-4">
        <!-- Main Information -->
        <CCol cols="12" lg="8">
          <CCard>
            <CCardHeader>
              <strong>Category Information</strong>
            </CCardHeader>
            <CCardBody>
              <CRow class="g-3">
                <CCol cols="12" md="6">
                  <CFormLabel for="name_en">Name (English) *</CFormLabel>
                  <CFormInput
                    id="name_en"
                    v-model="form.name_en"
                    type="text"
                    :invalid="!!form.errors.name_en"
                    required
                  />
                  <div v-if="form.errors.name_en" class="invalid-feedback d-block">
                    {{ form.errors.name_en }}
                  </div>
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="name_ar">Name (Arabic) *</CFormLabel>
                  <CFormInput
                    id="name_ar"
                    v-model="form.name_ar"
                    type="text"
                    dir="rtl"
                    :invalid="!!form.errors.name_ar"
                    required
                  />
                  <div v-if="form.errors.name_ar" class="invalid-feedback d-block">
                    {{ form.errors.name_ar }}
                  </div>
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="slug">Slug *</CFormLabel>
                  <CFormInput
                    id="slug"
                    v-model="form.slug"
                    type="text"
                    :invalid="!!form.errors.slug"
                    required
                  />
                  <div v-if="form.errors.slug" class="invalid-feedback d-block">
                    {{ form.errors.slug }}
                  </div>
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="parent_id">Parent Category</CFormLabel>
                  <CFormSelect
                    id="parent_id"
                    v-model="form.parent_id"
                    :invalid="!!form.errors.parent_id"
                  >
                    <option :value="null">None (Top Level)</option>
                    <option
                      v-for="cat in categories.filter(c => c.id !== category.id)"
                      :key="cat.id"
                      :value="cat.id"
                    >
                      {{ cat.name }}
                    </option>
                  </CFormSelect>
                  <div v-if="form.errors.parent_id" class="invalid-feedback d-block">
                    {{ form.errors.parent_id }}
                  </div>
                </CCol>

                <CCol cols="12">
                  <CFormLabel for="description_en">Description (English)</CFormLabel>
                  <CFormTextarea
                    id="description_en"
                    v-model="form.description_en"
                    rows="4"
                    :invalid="!!form.errors.description_en"
                  />
                </CCol>

                <CCol cols="12">
                  <CFormLabel for="description_ar">Description (Arabic)</CFormLabel>
                  <CFormTextarea
                    id="description_ar"
                    v-model="form.description_ar"
                    rows="4"
                    dir="rtl"
                    :invalid="!!form.errors.description_ar"
                  />
                </CCol>
              </CRow>
            </CCardBody>
          </CCard>
        </CCol>

        <!-- Settings Sidebar -->
        <CCol cols="12" lg="4">
          <CCard class="mb-3 mb-md-4">
            <CCardHeader>
              <strong>Status</strong>
            </CCardHeader>
            <CCardBody>
              <CFormCheck
                id="is_active"
                v-model="form.is_active"
                label="Active"
                :value="true"
              />
              <div class="form-text small">Make this category visible</div>

              <hr class="my-3">

              <CFormCheck
                id="show_in_menu"
                v-model="form.show_in_menu"
                label="Show in Menu"
                :value="true"
              />
              <div class="form-text small">Display in navigation</div>
            </CCardBody>
          </CCard>

          <CCard>
            <CCardHeader>
              <strong>Display Order</strong>
            </CCardHeader>
            <CCardBody>
              <CFormLabel for="sort_order">Sort Order</CFormLabel>
              <CFormInput
                id="sort_order"
                v-model.number="form.sort_order"
                type="number"
                min="0"
                :invalid="!!form.errors.sort_order"
              />
              <div class="form-text small">Lower numbers appear first</div>
            </CCardBody>
          </CCard>
        </CCol>

        <!-- SEO Section -->
        <CCol cols="12">
          <CCard>
            <CCardHeader>
              <strong>SEO Settings</strong>
            </CCardHeader>
            <CCardBody>
              <CRow class="g-3">
                <CCol cols="12" md="6">
                  <CFormLabel for="meta_title_en">Meta Title (English)</CFormLabel>
                  <CFormInput
                    id="meta_title_en"
                    v-model="form.meta_title_en"
                    type="text"
                  />
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="meta_title_ar">Meta Title (Arabic)</CFormLabel>
                  <CFormInput
                    id="meta_title_ar"
                    v-model="form.meta_title_ar"
                    type="text"
                    dir="rtl"
                  />
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="meta_description_en">Meta Description (English)</CFormLabel>
                  <CFormTextarea
                    id="meta_description_en"
                    v-model="form.meta_description_en"
                    rows="3"
                  />
                </CCol>

                <CCol cols="12" md="6">
                  <CFormLabel for="meta_description_ar">Meta Description (Arabic)</CFormLabel>
                  <CFormTextarea
                    id="meta_description_ar"
                    v-model="form.meta_description_ar"
                    rows="3"
                    dir="rtl"
                  />
                </CCol>
              </CRow>
            </CCardBody>
          </CCard>
        </CCol>

        <!-- Form Actions -->
        <CCol cols="12">
          <div class="d-flex flex-column flex-md-row justify-content-end gap-2">
            <Link href="/admin/categories">
              <CButton color="secondary" variant="outline" class="w-100 w-md-auto">
                Cancel
              </CButton>
            </Link>
            <CButton
              color="primary"
              type="submit"
              :disabled="form.processing"
              class="d-flex align-items-center justify-content-center gap-2 w-100 w-md-auto"
            >
              <CIcon :icon="cilSave" />
              <span>{{ form.processing ? 'Updating...' : 'Update Category' }}</span>
            </CButton>
          </div>
        </CCol>
      </CRow>
    </CForm>
  </AdminLayout>
</template>

<style scoped>
@media (min-width: 768px) {
  .h2-md {
    font-size: 2rem;
  }

  .w-md-auto {
    width: auto !important;
  }
}
</style>
