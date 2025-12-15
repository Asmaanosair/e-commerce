<script setup>
import { CFooter } from '@coreui/vue'

const currentYear = new Date().getFullYear()
</script>

<template>
  <CFooter>
    <div>
      <span class="ms-1">&copy; {{ currentYear }} E-Commerce Platform. All rights reserved.</span>
    </div>
    <div class="ms-auto">
      <span class="me-1">Powered by</span>
      <a href="https://laravel.com" target="_blank">Laravel</a>
      <span class="mx-1">&</span>
      <a href="https://coreui.io/vue" target="_blank">CoreUI</a>
    </div>
  </CFooter>
</template>
