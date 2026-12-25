<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { toast } from 'vue-sonner'
import api from '@/api'
import ProductFormDialog from '@/components/ProductFormDialog.vue'
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from '@/components/ui/alert-dialog'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Table, TableBody, TableCell, TableEmpty, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import type { Category, Product } from '@/types'

const products = ref<Product[]>([])
const categories = ref<Category[]>([])
const loading = ref(true)

const formOpen = ref(false)
const editingProduct = ref<Product | null>(null)

const productToDelete = ref<Product | null>(null)
const deleteOpen = ref(false)

async function loadProducts() {
  const response = await api.get('/products')
  products.value = response.data
}

async function loadCategories() {
  const response = await api.get('/categories')
  categories.value = response.data
}

function openCreate() {
  editingProduct.value = null
  formOpen.value = true
}

function openEdit(product: Product) {
  editingProduct.value = product
  formOpen.value = true
}

function askDelete(product: Product) {
  productToDelete.value = product
  deleteOpen.value = true
}

async function confirmDelete() {
  if (!productToDelete.value) return

  try {
    await api.delete(`/products/${productToDelete.value.id}`)
    toast.success('Product deleted')
    await loadProducts()
  } catch {
    toast.error('Could not delete the product')
  }
}

onMounted(async () => {
  try {
    await Promise.all([loadProducts(), loadCategories()])
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <Card>
    <CardHeader class="flex flex-row items-center justify-between">
      <CardTitle>Products</CardTitle>
      <Button @click="openCreate">Add product</Button>
    </CardHeader>

    <CardContent>
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Name</TableHead>
            <TableHead>Category</TableHead>
            <TableHead class="text-right">Price</TableHead>
            <TableHead class="text-right">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableEmpty v-if="loading" :colspan="4">Loading...</TableEmpty>
          <TableEmpty v-else-if="products.length === 0" :colspan="4">No products yet.</TableEmpty>

          <TableRow v-for="product in products" :key="product.id">
            <TableCell>
              <div class="font-medium">{{ product.name }}</div>
              <div class="text-sm text-muted-foreground">{{ product.description }}</div>
            </TableCell>
            <TableCell><Badge variant="secondary">{{ product.category.name }}</Badge></TableCell>
            <TableCell class="text-right">${{ Number(product.price).toFixed(2) }}</TableCell>
            <TableCell class="space-x-2 text-right">
              <Button variant="outline" size="sm" @click="openEdit(product)">Edit</Button>
              <Button variant="destructive" size="sm" @click="askDelete(product)">Delete</Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </CardContent>
  </Card>

  <ProductFormDialog
    v-model:open="formOpen"
    :product="editingProduct"
    :categories="categories"
    @saved="loadProducts"
  />

  <AlertDialog v-model:open="deleteOpen">
    <AlertDialogContent>
      <AlertDialogHeader>
        <AlertDialogTitle>Delete this product?</AlertDialogTitle>
        <AlertDialogDescription>
          "{{ productToDelete?.name }}" will be removed. This cannot be undone.
        </AlertDialogDescription>
      </AlertDialogHeader>
      <AlertDialogFooter>
        <AlertDialogCancel>Cancel</AlertDialogCancel>
        <AlertDialogAction @click="confirmDelete">Delete</AlertDialogAction>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>
</template>
