<script setup>
import { Link } from '@inertiajs/vue3'
import {
  CSidebar,
  CSidebarBrand,
  CSidebarFooter,
  CSidebarToggler
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import { cilSpeedometer } from '@coreui/icons'
import AppSidebarNav from './AppSidebarNav.vue'

const props = defineProps({
  visible: {
    type: Boolean,
    default: true
  },
  unfoldable: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:visible', 'update:unfoldable'])

const toggleVisible = (value) => {
  emit('update:visible', value)
}

const toggleUnfoldable = () => {
  emit('update:unfoldable', !props.unfoldable)
}
</script>

<template>
  <CSidebar
    position="fixed"
    :unfoldable="unfoldable"
    :visible="visible"
    @visible-change="toggleVisible"
  >
    <CSidebarBrand class="d-none d-md-flex" :to="'/admin/dashboard'" :as="Link">
      <svg class="sidebar-brand-full" xmlns="http://www.w3.org/2000/svg" width="118" height="46" viewBox="0 0 118 46">
        <title>E-Commerce Admin</title>
        <g>
          <text x="10" y="30" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="currentColor">
            E-Commerce
          </text>
        </g>
      </svg>
      <CIcon class="sidebar-brand-narrow" :icon="cilSpeedometer" :height="32" />
    </CSidebarBrand>

    <AppSidebarNav />

    <CSidebarFooter>
      <CSidebarToggler @click="toggleUnfoldable" />
    </CSidebarFooter>
  </CSidebar>
</template>
