<script setup>
import { ref, h, computed } from 'vue'
import { NLayout, NLayoutHeader, NLayoutSider, NLayoutContent, NMenu, NIcon, NSpace, NDropdown, NAvatar, NBadge, NButton } from 'naive-ui'
import { Icon } from '@iconify/vue'
import { usePage, router } from '@inertiajs/vue3'
import navigation from '../navigation.js'

const page = usePage()
const collapsed = ref(false)
const activeKey = ref(null)

// Get current route to set active menu item
const currentRoute = computed(() => page.url)

// Convert navigation items to Naive UI menu format
const menuOptions = computed(() => {
  return navigation
    .filter(item => item.component !== 'CNavTitle')
    .map(item => convertToMenuOption(item))
})

function convertToMenuOption(item) {
  if (item.component === 'CNavGroup') {
    return {
      label: item.name,
      key: item.to,
      icon: () => h(NIcon, null, { default: () => h(Icon, { icon: convertIcon(item.icon) }) }),
      children: item.items?.map(child => convertToMenuOption(child))
    }
  }

  return {
    label: item.name,
    key: item.to,
    icon: item.icon ? () => h(NIcon, null, { default: () => h(Icon, { icon: convertIcon(item.icon) }) }) : undefined
  }
}

function convertIcon(iconName) {
  const iconMap = {
    'cil-speedometer': 'carbon:dashboard',
    'cil-tags': 'carbon:tag-group',
    'cil-cart': 'carbon:shopping-cart',
    'cil-people': 'carbon:user-multiple',
    'cil-gift': 'carbon:gift',
    'cil-truck': 'carbon:delivery-truck',
    'cil-credit-card': 'carbon:purchase',
    'cil-star': 'carbon:star',
    'cil-file': 'carbon:document',
    'cil-chart': 'carbon:analytics',
    'cil-settings': 'carbon:settings'
  }
  return iconMap[iconName] || 'carbon:dot-mark'
}

function handleMenuClick(key) {
  window.location.href = key
}

const userMenuOptions = [
  {
    label: 'Profile',
    key: 'profile',
    icon: () => h(NIcon, null, { default: () => h(Icon, { icon: 'carbon:user' }) })
  },
  {
    label: 'Settings',
    key: 'settings',
    icon: () => h(NIcon, null, { default: () => h(Icon, { icon: 'carbon:settings' }) })
  },
  {
    type: 'divider'
  },
  {
    label: 'Logout',
    key: 'logout',
    icon: () => h(NIcon, null, { default: () => h(Icon, { icon: 'carbon:logout' }) })
  }
]

function handleUserMenuClick(key) {
  if (key === 'logout') {
    router.post('/admin/logout')
  }
}
</script>

<template>
  <n-layout has-sider position="absolute" style="height: 100vh">
    <n-layout-sider
      bordered
      collapse-mode="width"
      :collapsed-width="64"
      :width="240"
      :collapsed="collapsed"
      show-trigger
      @collapse="collapsed = true"
      @expand="collapsed = false"
      :native-scrollbar="false"
    >
      <div class="logo-container" :class="{ collapsed: collapsed }">
        <Icon icon="carbon:shopping-cart" :width="collapsed ? 24 : 32" />
        <span v-if="!collapsed" class="logo-text">E-Commerce</span>
      </div>
      <n-menu
        :collapsed="collapsed"
        :collapsed-width="64"
        :collapsed-icon-size="22"
        :options="menuOptions"
        :value="currentRoute"
        @update:value="handleMenuClick"
      />
    </n-layout-sider>

    <n-layout>
      <n-layout-header bordered style="height: 64px; padding: 0 24px; display: flex; align-items: center; justify-content: space-between;">
        <n-space>
          <n-button text @click="collapsed = !collapsed">
            <template #icon>
              <n-icon>
                <Icon :icon="collapsed ? 'carbon:menu' : 'carbon:close'" />
              </n-icon>
            </template>
          </n-button>
        </n-space>

        <n-space align="center" :size="20">
          <n-button text>
            <template #icon>
              <n-icon :size="20">
                <Icon icon="carbon:search" />
              </n-icon>
            </template>
          </n-button>

          <n-badge :value="5" :max="9">
            <n-button text>
              <template #icon>
                <n-icon :size="20">
                  <Icon icon="carbon:notification" />
                </n-icon>
              </template>
            </n-button>
          </n-badge>

          <n-dropdown :options="userMenuOptions" @select="handleUserMenuClick">
            <n-space align="center" style="cursor: pointer">
              <n-avatar round :size="36" src="https://07akioni.oss-cn-beijing.aliyuncs.com/07akioni.jpeg" />
              <span v-if="page.props.auth?.user">{{ page.props.auth.user.name }}</span>
            </n-space>
          </n-dropdown>
        </n-space>
      </n-layout-header>

      <n-layout-content
        content-style="padding: 24px;"
        :native-scrollbar="false"
        style="height: calc(100vh - 64px)"
      >
        <slot />
      </n-layout-content>
    </n-layout>
  </n-layout>
</template>

<style scoped>
.logo-container {
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 0 24px;
  border-bottom: 1px solid var(--n-border-color);
  transition: all 0.3s;
}

.logo-container.collapsed {
  padding: 0;
}

.logo-text {
  font-size: 18px;
  font-weight: 600;
  white-space: nowrap;
}
</style>
