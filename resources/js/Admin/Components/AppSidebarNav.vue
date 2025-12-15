<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import {
  CSidebarNav,
  CNavItem,
  CNavGroup,
  CNavTitle,
  CBadge
} from '@coreui/vue'
import CIcon from '@coreui/icons-vue'
import * as icons from '@coreui/icons'
import navigation from '../navigation.js'

const page = usePage()

// Get user permissions from page props
const userPermissions = computed(() => {
  return page.props.auth?.user?.permissions || []
})

// Check if user has permission
const hasPermission = (permission) => {
  if (!permission) return true
  return userPermissions.value.includes(permission)
}

// Filter navigation items based on permissions
const filteredNavigation = computed(() => {
  return navigation.filter(item => {
    if (item.permission && !hasPermission(item.permission)) {
      return false
    }
    if (item.items) {
      item.items = item.items.filter(subItem => {
        return !subItem.permission || hasPermission(subItem.permission)
      })
      return item.items.length > 0
    }
    return true
  })
})
</script>

<template>
  <CSidebarNav>
    <template v-for="(item, index) in filteredNavigation" :key="index">
      <!-- Nav Title -->
      <CNavTitle v-if="item.component === 'CNavTitle'">
        {{ item.name }}
      </CNavTitle>

      <!-- Nav Group (with children) -->
      <CNavGroup
        v-else-if="item.component === 'CNavGroup'"
        :visible="false"
      >
        <template #togglerContent>
          <CIcon v-if="item.icon" :icon="icons[item.icon]" customClassName="nav-icon" />
          {{ item.name }}
        </template>
        <CNavItem
          v-for="(subItem, subIndex) in item.items"
          :key="subIndex"
          :href="subItem.to"
          :as="Link"
        >
          {{ subItem.name }}
        </CNavItem>
      </CNavGroup>

      <!-- Nav Item (single link) -->
      <CNavItem
        v-else
        :href="item.to"
        :as="Link"
      >
        <CIcon v-if="item.icon" :icon="icons[item.icon]" customClassName="nav-icon" />
        {{ item.name }}
        <CBadge
          v-if="item.badge"
          :color="item.badge.color"
          class="ms-auto"
        >
          {{ item.badge.text }}
        </CBadge>
      </CNavItem>
    </template>
  </CSidebarNav>
</template>

