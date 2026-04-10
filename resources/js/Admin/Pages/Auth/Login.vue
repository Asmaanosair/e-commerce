<script setup>
import { useForm } from '@inertiajs/vue3'
import { NCard, NForm, NFormItem, NInput, NButton, NCheckbox, NSpace, NAlert, NIcon, NGrid, NGridItem } from 'naive-ui'
import { Icon } from '@iconify/vue'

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
  <div class="login-container">
    <div class="login-wrapper">
      <div class="login-card">
        <div class="login-form-section">
          <n-card>
            <form @submit.prevent="submit">
              <h1 style="font-size: 24px; margin-bottom: 4px;">Admin Login</h1>
              <p style="color: #999; margin-bottom: 24px;">Sign in to your admin account</p>

              <n-alert v-if="form.errors.email || form.errors.password" type="error" style="margin-bottom: 16px;">
                {{ form.errors.email || form.errors.password }}
              </n-alert>

              <n-form-item label="Email">
                <n-input
                  v-model:value="form.email"
                  type="text"
                  placeholder="Email"
                  :disabled="form.processing"
                >
                  <template #prefix>
                    <n-icon><Icon icon="carbon:user" /></n-icon>
                  </template>
                </n-input>
              </n-form-item>

              <n-form-item label="Password">
                <n-input
                  v-model:value="form.password"
                  type="password"
                  placeholder="Password"
                  show-password-on="click"
                  :disabled="form.processing"
                >
                  <template #prefix>
                    <n-icon><Icon icon="carbon:locked" /></n-icon>
                  </template>
                </n-input>
              </n-form-item>

              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <n-checkbox v-model:checked="form.remember">Remember me</n-checkbox>
              </div>

              <n-button
                type="primary"
                block
                attr-type="submit"
                :loading="form.processing"
                :disabled="form.processing"
              >
                {{ form.processing ? 'Logging in...' : 'Login' }}
              </n-button>
            </form>
          </n-card>
        </div>

        <div class="login-info-section">
          <n-card style="background: #18a058; height: 100%; border: none;">
            <div style="color: white; text-align: center; padding: 40px 20px;">
              <n-icon :size="48" color="white" style="margin-bottom: 16px;">
                <Icon icon="carbon:shopping-cart" />
              </n-icon>
              <h2 style="color: white; margin-bottom: 12px;">E-Commerce Admin</h2>
              <p style="color: rgba(255,255,255,0.85);">
                Manage your online store with our powerful admin dashboard.
              </p>
              <p style="color: rgba(255,255,255,0.85); margin-top: 24px;">
                <strong>Default Credentials:</strong><br>
                Email: admin@ecommerce.com<br>
                Password: password
              </p>
            </div>
          </n-card>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f5f5;
  padding: 16px;
}

.login-wrapper {
  width: 100%;
  max-width: 800px;
}

.login-card {
  display: flex;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
}

.login-form-section {
  flex: 1;
}

.login-info-section {
  width: 44%;
}

@media (max-width: 768px) {
  .login-card {
    flex-direction: column;
  }
  .login-info-section {
    width: 100%;
  }
}
</style>
