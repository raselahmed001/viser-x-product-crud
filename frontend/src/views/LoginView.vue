<script setup lang="ts">
import { Eye, EyeOff } from '@lucide/vue'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api'
import { setToken } from '@/auth'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

const router = useRouter()

const email = ref('admin@example.com')
const password = ref('password')
const error = ref('')
const loading = ref(false)
const showPassword = ref(false)

async function login() {
  error.value = ''
  loading.value = true

  try {
    const response = await api.post('/login', { email: email.value, password: password.value })
    setToken(response.data.access_token)
    router.push('/')
  } catch (e: any) {
    if (!e.response) {
      error.value = 'Cannot reach the server. Please check that the backend is running.'
    } else {
      error.value = e.response.data?.message ?? 'Something went wrong. Please try again.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="mx-auto mt-16 max-w-sm">
    <Card>
      <CardHeader>
        <CardTitle>Login</CardTitle>
        <CardDescription>Sign in to manage your products.</CardDescription>
      </CardHeader>
      <CardContent>
        <form class="space-y-4" @submit.prevent="login">
          <div class="space-y-2">
            <Label for="email">Email <span class="text-destructive">*</span></Label>
            <Input id="email" v-model="email" type="email" required />
          </div>

          <div class="space-y-2">
            <Label for="password">Password <span class="text-destructive">*</span></Label>
            <div class="relative">
              <Input
                id="password"
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                class="pr-10"
                required
              />
              <button
                type="button"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-muted-foreground hover:text-foreground"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                @click="showPassword = !showPassword"
              >
                <EyeOff v-if="showPassword" class="size-4" />
                <Eye v-else class="size-4" />
              </button>
            </div>
          </div>

          <p v-if="error" class="text-sm text-destructive">{{ error }}</p>

          <Button type="submit" class="w-full" :disabled="loading">
            {{ loading ? 'Signing in...' : 'Login' }}
          </Button>
        </form>
      </CardContent>
    </Card>
  </div>
</template>
