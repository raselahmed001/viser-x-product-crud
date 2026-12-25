<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { toast } from 'vue-sonner'
import api from '@/api'
import CategoryFormDialog from '@/components/CategoryFormDialog.vue'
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
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Table, TableBody, TableCell, TableEmpty, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import type { Category } from '@/types'

const categories = ref<Category[]>([])
const loading = ref(true)

const formOpen = ref(false)
const editingCategory = ref<Category | null>(null)

const categoryToDelete = ref<Category | null>(null)
const deleteOpen = ref(false)

async function loadCategories() {
  const response = await api.get('/categories')
  categories.value = response.data
}

function openCreate() {
  editingCategory.value = null
  formOpen.value = true
}

function openEdit(category: Category) {
  editingCategory.value = category
  formOpen.value = true
}

function askDelete(category: Category) {
  categoryToDelete.value = category
  deleteOpen.value = true
}

async function confirmDelete() {
  if (!categoryToDelete.value) return

  try {
    await api.delete(`/categories/${categoryToDelete.value.id}`)
    toast.success('Category deleted')
    await loadCategories()
  } catch (e: any) {
    toast.error(e.response?.data?.message ?? 'Could not delete the category')
  }
}

onMounted(async () => {
  try {
    await loadCategories()
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <Card>
    <CardHeader class="flex flex-row items-center justify-between">
      <CardTitle>Categories</CardTitle>
      <Button @click="openCreate">Add category</Button>
    </CardHeader>

    <CardContent>
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Name</TableHead>
            <TableHead class="text-right">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableEmpty v-if="loading" :colspan="2">Loading...</TableEmpty>
          <TableEmpty v-else-if="categories.length === 0" :colspan="2">No categories yet.</TableEmpty>

          <TableRow v-for="category in categories" :key="category.id">
            <TableCell class="font-medium">{{ category.name }}</TableCell>
            <TableCell class="space-x-2 text-right">
              <Button variant="outline" size="sm" @click="openEdit(category)">Edit</Button>
              <Button variant="destructive" size="sm" @click="askDelete(category)">Delete</Button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </CardContent>
  </Card>

  <CategoryFormDialog v-model:open="formOpen" :category="editingCategory" @saved="loadCategories" />

  <AlertDialog v-model:open="deleteOpen">
    <AlertDialogContent>
      <AlertDialogHeader>
        <AlertDialogTitle>Delete this category?</AlertDialogTitle>
        <AlertDialogDescription>
          "{{ categoryToDelete?.name }}" will be removed. A category that still has products cannot be deleted.
        </AlertDialogDescription>
      </AlertDialogHeader>
      <AlertDialogFooter>
        <AlertDialogCancel>Cancel</AlertDialogCancel>
        <AlertDialogAction @click="confirmDelete">Delete</AlertDialogAction>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>
</template>
