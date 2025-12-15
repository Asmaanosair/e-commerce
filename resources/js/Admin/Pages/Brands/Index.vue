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
import { cilPlus, cilSearch, cilPencil, cilTrash } from '@coreui/icons'

const props = defineProps({
  brands: {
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
  router.get('/admin/brands', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const deleteBrand = (id) => {
  if (confirm('Are you sure you want to delete this brand?')) {
    router.delete(`/admin/brands/${id}`)
  }
}
</script>

<template>
  <Head title="Brands" />

  <AdminLayout>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Brands</h1>
        <p class="text-muted mb-0 small">Manage your product brands</p>
      </div>
      <Link href="/admin/brands/create">
        <CButton color="primary" class="d-flex align-items-center gap-2">
          <CIcon :icon="cilPlus" />
          <span>Add Brand</span>
        </CButton>
      </Link>
    </div>

    <CRow>
      <CCol cols="12">
        <CCard>
          <CCardHeader class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <strong>Brands List</strong>
            <CInputGroup style="max-width: 300px;">
              <CInputGroupText>
                <CIcon :icon="cilSearch" />
              </CInputGroupText>
              <CFormInput
                v-model="searchQuery"
                placeholder="Search brands..."
                @keyup.enter="search"
              />
            </CInputGroup>
          </CCardHeader>
          <CCardBody class="p-0">
            <div v-if="brands.data.length === 0" class="text-center text-muted py-5">
              <p class="mb-0">No brands found</p>
              <Link href="/admin/brands/create" class="text-decoration-none">
                <CButton color="primary" variant="ghost" class="mt-3">
                  Create your first brand
                </CButton>
              </Link>
            </div>
            <div v-else class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="px-3">Name</th>
                    <th class="d-none d-md-table-cell">Slug</th>
                    <th class="text-center">Products</th>
                    <th class="text-center">Featured</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="brand in brands.data" :key="brand.id">
                    <td class="px-3">
                      <div class="fw-semibold">{{ brand.name }}</div>
                      <div class="small text-muted d-md-none">{{ brand.slug }}</div>
                    </td>
                    <td class="d-none d-md-table-cell">
                      <code class="small">{{ brand.slug }}</code>
                    </td>
                    <td class="text-center">
                      <CBadge color="info">{{ brand.products_count || 0 }}</CBadge>
                    </td>
                    <td class="text-center">
                      <CBadge :color="brand.is_featured ? 'warning' : 'secondary'">
                        {{ brand.is_featured ? 'Yes' : 'No' }}
                      </CBadge>
                    </td>
                    <td class="text-center">
                      <CBadge :color="brand.is_active ? 'success' : 'secondary'">
                        {{ brand.is_active ? 'Active' : 'Inactive' }}
                      </CBadge>
                    </td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2">
                        <Link :href="`/admin/brands/${brand.id}/edit`">
                          <CButton color="primary" variant="ghost" size="sm">
                            <CIcon :icon="cilPencil" />
                          </CButton>
                        </Link>
                        <CButton
                          color="danger"
                          variant="ghost"
                          size="sm"
                          @click="deleteBrand(brand.id)"
                        >
                          <CIcon :icon="cilTrash" />
                        </CButton>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </CCardBody>
        </CCard>

        <div v-if="brands.links.length > 3" class="d-flex justify-content-center mt-4">
          <nav>
            <ul class="pagination flex-wrap">
              <li
                v-for="(link, index) in brands.links"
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
</style>
