<script setup>
import { ref, computed } from 'vue'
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
  CBadge,
  CDropdown,
  CDropdownToggle,
  CDropdownMenu,
  CDropdownItem
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilPlus, cilSearch, cilPencil, cilTrash, cilOptions } from '@coreui/icons'

const props = defineProps({
  categories: {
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
  router.get('/admin/categories', { search: searchQuery.value }, {
    preserveState: true,
    replace: true
  })
}

const deleteCategory = (id) => {
  if (confirm('Are you sure you want to delete this category?')) {
    router.delete(`/admin/categories/${id}`)
  }
}
</script>

<template>
  <Head title="Categories" />

  <AdminLayout>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-3">
      <div>
        <h1 class="h3 h2-md mb-1">Categories</h1>
        <p class="text-muted mb-0 small">Manage your product categories</p>
      </div>
      <Link href="/admin/categories/create">
        <CButton color="primary" class="d-flex align-items-center gap-2">
          <CIcon :icon="cilPlus" />
          <span>Add Category</span>
        </CButton>
      </Link>
    </div>

    <CRow>
      <CCol cols="12">
        <CCard>
          <CCardHeader class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <strong>Categories List</strong>
            <CInputGroup style="max-width: 300px;">
              <CInputGroupText>
                <CIcon :icon="cilSearch" />
              </CInputGroupText>
              <CFormInput
                v-model="searchQuery"
                placeholder="Search categories..."
                @keyup.enter="search"
              />
            </CInputGroup>
          </CCardHeader>
          <CCardBody class="p-0">
            <div v-if="categories.data.length === 0" class="text-center text-muted py-5">
              <p class="mb-0">No categories found</p>
              <Link href="/admin/categories/create" class="text-decoration-none">
                <CButton color="primary" variant="ghost" class="mt-3">
                  Create your first category
                </CButton>
              </Link>
            </div>
            <div v-else class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="px-3">Name</th>
                    <th class="d-none d-md-table-cell">Slug</th>
                    <th class="d-none d-lg-table-cell">Parent</th>
                    <th class="text-center">Products</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="category in categories.data" :key="category.id">
                    <td class="px-3">
                      <div class="fw-semibold">{{ category.name }}</div>
                      <div class="small text-muted d-md-none">{{ category.slug }}</div>
                    </td>
                    <td class="d-none d-md-table-cell">
                      <code class="small">{{ category.slug }}</code>
                    </td>
                    <td class="d-none d-lg-table-cell">
                      <span v-if="category.parent">{{ category.parent.name }}</span>
                      <span v-else class="text-muted">—</span>
                    </td>
                    <td class="text-center">
                      <CBadge color="info">{{ category.products_count || 0 }}</CBadge>
                    </td>
                    <td class="text-center">
                      <CBadge :color="category.is_active ? 'success' : 'secondary'">
                        {{ category.is_active ? 'Active' : 'Inactive' }}
                      </CBadge>
                    </td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-2">
                        <Link :href="`/admin/categories/${category.id}/edit`">
                          <CButton color="primary" variant="ghost" size="sm">
                            <CIcon :icon="cilPencil" />
                          </CButton>
                        </Link>
                        <CButton
                          color="danger"
                          variant="ghost"
                          size="sm"
                          @click="deleteCategory(category.id)"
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

        <!-- Pagination -->
        <div v-if="categories.links.length > 3" class="d-flex justify-content-center mt-4">
          <nav>
            <ul class="pagination flex-wrap">
              <li
                v-for="(link, index) in categories.links"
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
