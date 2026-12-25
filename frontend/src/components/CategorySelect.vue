<script setup lang="ts">
import { Check, ChevronsUpDown } from '@lucide/vue'
import { computed, ref } from 'vue'
import { Button } from '@/components/ui/button'
import { Command, CommandEmpty, CommandGroup, CommandInput, CommandItem, CommandList } from '@/components/ui/command'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import type { Category } from '@/types'

const props = defineProps<{ categories: Category[] }>()

const selectedId = defineModel<string>({ required: true })
const open = ref(false)

const selectedName = computed(() => {
  return props.categories.find((category) => String(category.id) === selectedId.value)?.name
})

function choose(category: Category) {
  selectedId.value = String(category.id)
  open.value = false
}
</script>

<template>
  <Popover v-model:open="open">
    <PopoverTrigger as-child>
      <Button variant="outline" role="combobox" class="w-full justify-between font-normal">
        <span :class="selectedName ? '' : 'text-muted-foreground'">
          {{ selectedName ?? 'Select a category' }}
        </span>
        <ChevronsUpDown class="size-4 opacity-50" />
      </Button>
    </PopoverTrigger>

    <PopoverContent class="w-(--reka-popover-trigger-width) p-0" align="start">
      <Command>
        <CommandInput placeholder="Search category..." />
        <CommandList>
          <CommandEmpty>No category found.</CommandEmpty>
          <CommandGroup>
            <CommandItem
              v-for="category in categories"
              :key="category.id"
              :value="category.name"
              @select="choose(category)"
            >
              {{ category.name }}
              <Check v-if="String(category.id) === selectedId" class="ml-auto size-4" />
            </CommandItem>
          </CommandGroup>
        </CommandList>
      </Command>
    </PopoverContent>
  </Popover>
</template>
