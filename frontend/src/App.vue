<script setup lang="ts">
import { useRoute, useRouter } from 'vue-router'
import api from '@/api'
import { clearToken, isLoggedIn } from '@/auth'
import { Button } from '@/components/ui/button'
import { Toaster } from '@/components/ui/sonner'

const route = useRoute()
const router = useRouter()

async function logout() {
  try {
    await api.post('/logout')
  } finally {
    clearToken()
    router.push('/login')
  }
}
</script>

<template>
  <div class="min-h-screen bg-muted/40">
    <header v-if="isLoggedIn() && route.name !== 'login'" class="border-b bg-background">
      <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-4">
        <nav class="flex items-center gap-6 text-sm">
          <span class="font-semibold">Product Manager</span>
          <router-link
            to="/"
            class="text-muted-foreground hover:text-foreground"
            active-class="font-medium !text-foreground"
            exact-active-class="font-medium !text-foreground"
          >
            Products
          </router-link>
          <router-link
            to="/categories"
            class="text-muted-foreground hover:text-foreground"
            active-class="font-medium !text-foreground"
          >
            Categories
          </router-link>
        </nav>
        <Button variant="outline" size="sm" @click="logout">Logout</Button>
      </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
      <router-view />
    </main>

    <Toaster position="top-right" />
  </div>
</template>
