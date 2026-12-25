<script setup lang="ts">
import { ref, watch } from 'vue'
import { toast } from 'vue-sonner'
import api from '@/api'
import { Button } from '@/components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import type { Category } from '@/types'

const props = defineProps<{
  open: boolean
  category: Category | null
}>()

const emit = defineEmits<{
  'update:open': [value: boolean]
  saved: []
}>()

const name = ref('')
const errors = ref<Record<string, string[]>>({})
const saving = ref(false)

watch(
  () => props.open,
  (isOpen) => {
    if (!isOpen) return
    errors.value = {}
    name.value = props.category?.name ?? ''
  },
)

async function save() {
  errors.value = {}
  saving.value = true

  try {
    if (props.category) {
      await api.put(`/categories/${props.category.id}`, { name: name.value })
      toast.success('Category updated')
    } else {
      await api.post('/categories', { name: name.value })
      toast.success('Category created')
    }
    emit('saved')
    emit('update:open', false)
  } catch (e: any) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
    } else {
      toast.error('Could not save the category')
    }
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <Dialog :open="open" @update:open="emit('update:open', $event)">
    <DialogContent>
      <DialogHeader>
        <DialogTitle>{{ category ? 'Edit category' : 'Add category' }}</DialogTitle>
        <DialogDescription>Give the category a unique name.</DialogDescription>
      </DialogHeader>

      <form class="space-y-4" @submit.prevent="save">
        <div class="space-y-2">
          <Label for="category-name">Name <span class="text-destructive">*</span></Label>
          <Input id="category-name" v-model="name" />
          <p v-if="errors.name" class="text-sm text-destructive">{{ errors.name[0] }}</p>
        </div>

        <DialogFooter>
          <Button type="button" variant="outline" @click="emit('update:open', false)">Cancel</Button>
          <Button type="submit" :disabled="saving">{{ saving ? 'Saving...' : 'Save' }}</Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>
