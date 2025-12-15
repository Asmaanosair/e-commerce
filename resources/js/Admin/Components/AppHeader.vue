<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
  CContainer,
  CHeader,
  CHeaderBrand,
  CHeaderNav,
  CHeaderToggler,
  CNavLink,
  CNavItem,
  CDropdown,
  CDropdownDivider,
  CDropdownHeader,
  CDropdownItem,
  CDropdownMenu,
  CDropdownToggle,
  CBadge,
  CAvatar
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import {
  cilBell,
  cilMenu,
  cilAccountLogout,
  cilSettings,
  cilUser
} from '@coreui/icons'

const emit = defineEmits(['toggle-sidebar'])

const page = usePage()
const user = computed(() => page.props.auth?.user)

const logout = () => {
  router.post('/admin/logout')
}
</script>

<template>
  <CHeader position="sticky" class="mb-4">
    <CContainer fluid>
      <CHeaderToggler class="ps-1" @click="$emit('toggle-sidebar')">
        <CIcon :icon="cilMenu" size="lg" />
      </CHeaderToggler>
      <CHeaderBrand class="mx-auto d-md-none" to="/admin/dashboard" :as="Link">
        E-Commerce
      </CHeaderBrand>
      <CHeaderNav class="d-none d-md-flex me-auto">
        <CNavItem>
          <CNavLink href="/admin/dashboard" :as="Link">Dashboard</CNavLink>
        </CNavItem>
      </CHeaderNav>
      <CHeaderNav>
        <CNavItem>
          <CNavLink href="#">
            <CIcon class="mx-2" :icon="cilBell" size="lg" />
            <CBadge shape="rounded-pill" color="danger-gradient">5</CBadge>
          </CNavLink>
        </CNavItem>
      </CHeaderNav>
      <CHeaderNav class="ms-3">
        <CDropdown variant="nav-item">
          <CDropdownToggle placement="bottom-end" class="py-0" :caret="false">
            <CAvatar color="primary" textColor="white" size="md">
              {{ user?.name?.charAt(0)?.toUpperCase() || 'A' }}
            </CAvatar>
          </CDropdownToggle>
          <CDropdownMenu class="pt-0" placement="bottom-end">
            <CDropdownHeader class="bg-light fw-semibold py-2">Account</CDropdownHeader>
            <CDropdownItem href="#" :as="Link">
              <CIcon :icon="cilUser" class="me-2" />
              Profile
            </CDropdownItem>
            <CDropdownItem href="#" :as="Link">
              <CIcon :icon="cilSettings" class="me-2" />
              Settings
            </CDropdownItem>
            <CDropdownDivider />
            <CDropdownItem @click="logout">
              <CIcon :icon="cilAccountLogout" class="me-2" />
              Logout
            </CDropdownItem>
          </CDropdownMenu>
        </CDropdown>
      </CHeaderNav>
    </CContainer>
  </CHeader>
</template>
