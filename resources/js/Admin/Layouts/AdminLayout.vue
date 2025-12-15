<script setup>
import { ref } from 'vue'
import AppHeader from '../Components/AppHeader.vue'
import AppSidebar from '../Components/AppSidebar.vue'
import AppFooter from '../Components/AppFooter.vue'

const sidebarVisible = ref(true)
const sidebarUnfoldable = ref(false)

const toggleSidebar = () => {
  sidebarVisible.value = !sidebarVisible.value
}

const toggleUnfoldable = () => {
  sidebarUnfoldable.value = !sidebarUnfoldable.value
}
</script>

<template>
  <div>
    <AppSidebar
      :visible="sidebarVisible"
      :unfoldable="sidebarUnfoldable"
      @update:visible="sidebarVisible = $event"
      @update:unfoldable="sidebarUnfoldable = $event"
    />
    <div class="wrapper d-flex flex-column min-vh-100">
      <AppHeader @toggle-sidebar="toggleSidebar" />
      <div class="body flex-grow-1 px-3">
        <slot />
      </div>
      <AppFooter />
    </div>
  </div>
</template>
