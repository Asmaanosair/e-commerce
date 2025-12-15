<script setup>
import { useForm } from '@inertiajs/vue3'
import {
  CContainer,
  CRow,
  CCol,
  CCard,
  CCardBody,
  CCardGroup,
  CForm,
  CFormInput,
  CInputGroup,
  CInputGroupText,
  CButton,
  CAlert
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilLockLocked, cilUser } from '@coreui/icons'
import '@coreui/coreui/dist/css/coreui.min.css'

const form = useForm({
  email: '',
  password: '',
  remember: false
})

const submit = () => {
  form.post('/admin/login', {
    onSuccess: () => {
      // Redirect will be handled automatically by Inertia
    },
    onError: (errors) => {
      console.log('Login errors:', errors)
    }
  })
}
</script>

<template>
  <div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center">
    <CContainer>
      <CRow class="justify-content-center">
        <CCol :md="8">
          <CCardGroup>
            <CCard class="p-4">
              <CCardBody>
                <CForm @submit.prevent="submit">
                  <h1>Admin Login</h1>
                  <p class="text-body-secondary">Sign in to your admin account</p>

                  <!-- Display errors -->
                  <CAlert v-if="form.errors.email || form.errors.password" color="danger" class="d-flex align-items-center">
                    <div>
                      {{ form.errors.email || form.errors.password }}
                    </div>
                  </CAlert>

                  <CInputGroup class="mb-3">
                    <CInputGroupText>
                      <CIcon :icon="cilUser" />
                    </CInputGroupText>
                    <CFormInput
                      v-model="form.email"
                      type="email"
                      placeholder="Email"
                      autocomplete="email"
                      required
                      :disabled="form.processing"
                    />
                  </CInputGroup>

                  <CInputGroup class="mb-4">
                    <CInputGroupText>
                      <CIcon :icon="cilLockLocked" />
                    </CInputGroupText>
                    <CFormInput
                      v-model="form.password"
                      type="password"
                      placeholder="Password"
                      autocomplete="current-password"
                      required
                      :disabled="form.processing"
                    />
                  </CInputGroup>

                  <CRow>
                    <CCol :xs="6">
                      <CButton
                        color="primary"
                        class="px-4"
                        type="submit"
                        :disabled="form.processing"
                      >
                        {{ form.processing ? 'Logging in...' : 'Login' }}
                      </CButton>
                    </CCol>
                    <CCol :xs="6" class="text-right">
                      <CButton color="link" class="px-0">
                        Forgot password?
                      </CButton>
                    </CCol>
                  </CRow>
                </CForm>
              </CCardBody>
            </CCard>
            <CCard class="text-white bg-primary py-5" style="width: 44%">
              <CCardBody class="text-center">
                <div>
                  <h2>E-Commerce Admin</h2>
                  <p>
                    Manage your online store with our powerful admin dashboard.
                  </p>
                  <p class="mt-4">
                    <strong>Default Credentials:</strong><br>
                    Email: admin@ecommerce.com<br>
                    Password: password
                  </p>
                </div>
              </CCardBody>
            </CCard>
          </CCardGroup>
        </CCol>
      </CRow>
    </CContainer>
  </div>
</template>
