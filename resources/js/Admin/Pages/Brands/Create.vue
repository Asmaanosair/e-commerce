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
  CFormCheck
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilArrowLeft, cilSave } from '@coreui/icons'

const form = useForm({
  name_en: '',
  name_ar: '',
  slug: '',
  description_en: '',
  description_ar: '',
  is_active: true,
  is_featured: false,
  sort_order: 0,
  meta_title_en: '',
  meta_title_ar: '',
  meta_description_en: '',
  meta_description_ar: ''
})

const generateSlug = () => {
  if (form.name_en && !form.slug) {
    form.slug = form.name_en
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
  }
}

const submit = () => {
  form.post('/admin/brands', {
    preserveScroll: true,
    onSuccess: () => {
      // Redirect will be handled by Inertia
    }
  })
}
</script>

<template>
  <Head title="Create Brand" />

  <AdminLayout>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Create Brand</h1>
        <p class="text-muted mb-0 small">Add a new product brand</p>
      </div>
      <Link href="/admin/brands">
        <CButton color="secondary" variant="outline" class="d-flex align-items-center gap-2">
          <CIcon :icon="cilArrowLeft" />
          <span>Back to Brands</span>
        </CButton>
      </Link>
    </div>

    <CForm @submit.prevent="submit">
      <CRow class="g-3 g-md-4">
        <!-- Main Information -->
        <CCol cols="12" lg="8">
          <CCard>
            <CCardHeader>
              <strong>Brand Information</strong>
            </CCardHeader>
            <CCardBody>
              <CRow class="g-3">
                <!-- Name English -->
                <CCol cols="12" md="6">
                  <CFormLabel for="name_en">Name (English) *</CFormLabel>
                  <CFormInput
                    id="name_en"
                    v-model="form.name_en"
                    type="text"
                    placeholder="Enter brand name in English"
                    :invalid="!!form.errors.name_en"
                    @blur="generateSlug"
                    required
                  />
                  <div v-if="form.errors.name_en" class="invalid-feedback d-block">
                    {{ form.errors.name_en }}
                  </div>
                </CCol>

                <!-- Name Arabic -->
                <CCol cols="12" md="6">
                  <CFormLabel for="name_ar">Name (Arabic) *</CFormLabel>
                  <CFormInput
                    id="name_ar"
                    v-model="form.name_ar"
                    type="text"
                    placeholder="أدخل اسم العلامة التجارية بالعربية"
                    dir="rtl"
                    :invalid="!!form.errors.name_ar"
                    required
                  />
                  <div v-if="form.errors.name_ar" class="invalid-feedback d-block">
                    {{ form.errors.name_ar }}
                  </div>
                </CCol>

                <!-- Slug -->
                <CCol cols="12">
                  <CFormLabel for="slug">Slug *</CFormLabel>
                  <CFormInput
                    id="slug"
                    v-model="form.slug"
                    type="text"
                    placeholder="brand-slug"
                    :invalid="!!form.errors.slug"
                    required
                  />
                  <div class="form-text small">URL-friendly name (auto-generated from English name)</div>
                  <div v-if="form.errors.slug" class="invalid-feedback d-block">
                    {{ form.errors.slug }}
                  </div>
                </CCol>

                <!-- Description English -->
                <CCol cols="12">
                  <CFormLabel for="description_en">Description (English)</CFormLabel>
                  <CFormTextarea
                    id="description_en"
                    v-model="form.description_en"
                    rows="4"
                    placeholder="Enter brand description in English"
                    :invalid="!!form.errors.description_en"
                  />
                  <div v-if="form.errors.description_en" class="invalid-feedback d-block">
                    {{ form.errors.description_en }}
                  </div>
                </CCol>

                <!-- Description Arabic -->
                <CCol cols="12">
                  <CFormLabel for="description_ar">Description (Arabic)</CFormLabel>
                  <CFormTextarea
                    id="description_ar"
                    v-model="form.description_ar"
                    rows="4"
                    placeholder="أدخل وصف العلامة التجارية بالعربية"
                    dir="rtl"
                    :invalid="!!form.errors.description_ar"
                  />
                  <div v-if="form.errors.description_ar" class="invalid-feedback d-block">
                    {{ form.errors.description_ar }}
                  </div>
                </CCol>
              </CRow>
            </CCardBody>
          </CCard>
        </CCol>

        <!-- Settings Sidebar -->
        <CCol cols="12" lg="4">
          <!-- Status -->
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
              <div class="form-text small">Make this brand visible on the website</div>

              <hr class="my-3">

              <CFormCheck
                id="is_featured"
                v-model="form.is_featured"
                label="Featured"
                :value="true"
              />
              <div class="form-text small">Show in featured brands section</div>
            </CCardBody>
          </CCard>

          <!-- Sort Order -->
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
                placeholder="0"
                min="0"
                :invalid="!!form.errors.sort_order"
              />
              <div class="form-text small">Lower numbers appear first</div>
              <div v-if="form.errors.sort_order" class="invalid-feedback d-block">
                {{ form.errors.sort_order }}
              </div>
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
                <!-- Meta Title English -->
                <CCol cols="12" md="6">
                  <CFormLabel for="meta_title_en">Meta Title (English)</CFormLabel>
                  <CFormInput
                    id="meta_title_en"
                    v-model="form.meta_title_en"
                    type="text"
                    placeholder="SEO title"
                    :invalid="!!form.errors.meta_title_en"
                  />
                  <div v-if="form.errors.meta_title_en" class="invalid-feedback d-block">
                    {{ form.errors.meta_title_en }}
                  </div>
                </CCol>

                <!-- Meta Title Arabic -->
                <CCol cols="12" md="6">
                  <CFormLabel for="meta_title_ar">Meta Title (Arabic)</CFormLabel>
                  <CFormInput
                    id="meta_title_ar"
                    v-model="form.meta_title_ar"
                    type="text"
                    placeholder="عنوان SEO"
                    dir="rtl"
                    :invalid="!!form.errors.meta_title_ar"
                  />
                  <div v-if="form.errors.meta_title_ar" class="invalid-feedback d-block">
                    {{ form.errors.meta_title_ar }}
                  </div>
                </CCol>

                <!-- Meta Description English -->
                <CCol cols="12" md="6">
                  <CFormLabel for="meta_description_en">Meta Description (English)</CFormLabel>
                  <CFormTextarea
                    id="meta_description_en"
                    v-model="form.meta_description_en"
                    rows="3"
                    placeholder="SEO description"
                    :invalid="!!form.errors.meta_description_en"
                  />
                  <div v-if="form.errors.meta_description_en" class="invalid-feedback d-block">
                    {{ form.errors.meta_description_en }}
                  </div>
                </CCol>

                <!-- Meta Description Arabic -->
                <CCol cols="12" md="6">
                  <CFormLabel for="meta_description_ar">Meta Description (Arabic)</CFormLabel>
                  <CFormTextarea
                    id="meta_description_ar"
                    v-model="form.meta_description_ar"
                    rows="3"
                    placeholder="وصف SEO"
                    dir="rtl"
                    :invalid="!!form.errors.meta_description_ar"
                  />
                  <div v-if="form.errors.meta_description_ar" class="invalid-feedback d-block">
                    {{ form.errors.meta_description_ar }}
                  </div>
                </CCol>
              </CRow>
            </CCardBody>
          </CCard>
        </CCol>

        <!-- Form Actions -->
        <CCol cols="12">
          <div class="d-flex flex-column flex-md-row justify-content-end gap-2">
            <Link href="/admin/brands">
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
              <span>{{ form.processing ? 'Creating...' : 'Create Brand' }}</span>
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
