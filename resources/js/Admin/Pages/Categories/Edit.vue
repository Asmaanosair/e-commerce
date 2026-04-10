<script setup>
import { Head, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '../../Layouts/AdminLayout.vue'
import { NCard, NForm, NFormItem, NInput, NInputNumber, NButton, NSelect, NSwitch, NGrid, NGridItem, NIcon, NSpace } from 'naive-ui'
import { Icon } from '@iconify/vue'

const props = defineProps({
  category: { type: Object, required: true },
  categories: { type: Array, default: () => [] }
})

const form = useForm({
  name_en: props.category.name_en || '',
  name_ar: props.category.name_ar || '',
  slug: props.category.slug || '',
  parent_id: props.category.parent_id || null,
  description_en: props.category.description_en || '',
  description_ar: props.category.description_ar || '',
  sort_order: props.category.sort_order || 0,
  is_active: props.category.is_active ?? true,
  show_in_menu: props.category.show_in_menu ?? true,
  meta_title_en: props.category.meta_title_en || '',
  meta_title_ar: props.category.meta_title_ar || '',
  meta_description_en: props.category.meta_description_en || '',
  meta_description_ar: props.category.meta_description_ar || ''
})

const parentOptions = props.categories
  .filter(c => c.id !== props.category.id)
  .map(c => ({ label: c.name, value: c.id }))

const submit = () => {
  form.put(`/admin/categories/${props.category.id}`, { preserveScroll: true })
}
</script>

<template>
  <Head :title="`Edit ${category.name}`" />

  <AdminLayout>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
      <div>
        <h2 style="margin: 0;">Edit Category</h2>
        <p style="color: #999; margin: 4px 0 0 0; font-size: 14px;">Update category information</p>
      </div>
      <n-button secondary @click="router.visit('/admin/categories')">
        <template #icon><n-icon><Icon icon="carbon:arrow-left" /></n-icon></template>
        Back to Categories
      </n-button>
    </div>

    <form @submit.prevent="submit">
      <n-grid :cols="24" :x-gap="16" :y-gap="16">
        <n-grid-item :span="16">
          <n-card title="Category Information">
            <n-grid :cols="2" :x-gap="16">
              <n-grid-item>
                <n-form-item label="Name (English) *" :validation-status="form.errors.name_en ? 'error' : undefined" :feedback="form.errors.name_en">
                  <n-input v-model:value="form.name_en" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Name (Arabic) *" :validation-status="form.errors.name_ar ? 'error' : undefined" :feedback="form.errors.name_ar">
                  <n-input v-model:value="form.name_ar" dir="rtl" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Slug *" :validation-status="form.errors.slug ? 'error' : undefined" :feedback="form.errors.slug">
                  <n-input v-model:value="form.slug" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Parent Category">
                  <n-select v-model:value="form.parent_id" :options="parentOptions" placeholder="None (Top Level)" clearable />
                </n-form-item>
              </n-grid-item>
            </n-grid>
            <n-form-item label="Description (English)">
              <n-input v-model:value="form.description_en" type="textarea" :rows="4" />
            </n-form-item>
            <n-form-item label="Description (Arabic)">
              <n-input v-model:value="form.description_ar" type="textarea" :rows="4" dir="rtl" />
            </n-form-item>
          </n-card>
        </n-grid-item>

        <n-grid-item :span="8">
          <n-card title="Status" style="margin-bottom: 16px;">
            <n-form-item label="Active">
              <n-switch v-model:value="form.is_active" />
            </n-form-item>
            <n-form-item label="Show in Menu">
              <n-switch v-model:value="form.show_in_menu" />
            </n-form-item>
          </n-card>
          <n-card title="Display Order">
            <n-form-item label="Sort Order">
              <n-input-number v-model:value="form.sort_order" :min="0" style="width: 100%;" />
            </n-form-item>
          </n-card>
        </n-grid-item>

        <n-grid-item :span="24">
          <n-card title="SEO Settings">
            <n-grid :cols="2" :x-gap="16">
              <n-grid-item>
                <n-form-item label="Meta Title (English)">
                  <n-input v-model:value="form.meta_title_en" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Meta Title (Arabic)">
                  <n-input v-model:value="form.meta_title_ar" dir="rtl" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Meta Description (English)">
                  <n-input v-model:value="form.meta_description_en" type="textarea" :rows="3" />
                </n-form-item>
              </n-grid-item>
              <n-grid-item>
                <n-form-item label="Meta Description (Arabic)">
                  <n-input v-model:value="form.meta_description_ar" type="textarea" :rows="3" dir="rtl" />
                </n-form-item>
              </n-grid-item>
            </n-grid>
          </n-card>
        </n-grid-item>

        <n-grid-item :span="24">
          <n-space justify="end">
            <n-button secondary @click="router.visit('/admin/categories')">Cancel</n-button>
            <n-button type="primary" attr-type="submit" :loading="form.processing" :disabled="form.processing">
              <template #icon><n-icon><Icon icon="carbon:save" /></n-icon></template>
              {{ form.processing ? 'Updating...' : 'Update Category' }}
            </n-button>
          </n-space>
        </n-grid-item>
      </n-grid>
    </form>
  </AdminLayout>
</template>
