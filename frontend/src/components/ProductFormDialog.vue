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
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Textarea } from '@/components/ui/textarea'
import type { Category, Product } from '@/types'

const props = defineProps<{
  open: boolean
  product: Product | null
  categories: Category[]
}>()

const emit = defineEmits<{
  'update:open': [value: boolean]
  saved: []
}>()

const name = ref('')
const description = ref('')
const price = ref('')
const categoryId = ref('')
const errors = ref<Record<string, string[]>>({})
const saving = ref(false)

watch(
  () => props.open,
  (isOpen) => {
    if (!isOpen) return
    errors.value = {}
    name.value = props.product?.name ?? ''
    description.value = props.product?.description ?? ''
    price.value = props.product?.price ?? ''
    categoryId.value = props.product ? String(props.product.category_id) : ''
  },
)

async function save() {
  errors.value = {}
  saving.value = true

  const data = {
    name: name.value,
    description: description.value || null,
    price: price.value,
    category_id: categoryId.value || null,
  }

  try {
    if (props.product) {
      await api.put(`/products/${props.product.id}`, data)
      toast.success('Product updated')
    } else {
      await api.post('/products', data)
      toast.success('Product created')
    }
    emit('saved')
    emit('update:open', false)
  } catch (e: any) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
    } else {
      toast.error('Could not save the product')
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
        <DialogTitle>{{ product ? 'Edit product' : 'New product' }}</DialogTitle>
        <DialogDescription>Fill in the product details and save.</DialogDescription>
      </DialogHeader>

      <form class="space-y-4" @submit.prevent="save">
        <div class="space-y-2">
          <Label for="name">Name</Label>
          <Input id="name" v-model="name" />
          <p v-if="errors.name" class="text-sm text-destructive">{{ errors.name[0] }}</p>
        </div>

        <div class="space-y-2">
          <Label for="description">Description</Label>
          <Textarea id="description" v-model="description" />
          <p v-if="errors.description" class="text-sm text-destructive">{{ errors.description[0] }}</p>
        </div>

        <div class="space-y-2">
          <Label for="price">Price</Label>
          <Input id="price" v-model="price" type="number" step="0.01" min="0" />
          <p v-if="errors.price" class="text-sm text-destructive">{{ errors.price[0] }}</p>
        </div>

        <div class="space-y-2">
          <Label>Category</Label>
          <Select v-model="categoryId">
            <SelectTrigger class="w-full">
              <SelectValue placeholder="Select a category" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem v-for="category in categories" :key="category.id" :value="String(category.id)">
                {{ category.name }}
              </SelectItem>
            </SelectContent>
          </Select>
          <p v-if="errors.category_id" class="text-sm text-destructive">{{ errors.category_id[0] }}</p>
        </div>

        <DialogFooter>
          <Button type="button" variant="outline" @click="emit('update:open', false)">Cancel</Button>
          <Button type="submit" :disabled="saving">{{ saving ? 'Saving...' : 'Save' }}</Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>
