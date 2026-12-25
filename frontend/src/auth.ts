import { ref } from 'vue'

const TOKEN_KEY = 'token'

const token = ref<string | null>(localStorage.getItem(TOKEN_KEY))

export function getToken(): string | null {
  return token.value
}

export function setToken(value: string) {
  localStorage.setItem(TOKEN_KEY, value)
  token.value = value
}

export function clearToken() {
  localStorage.removeItem(TOKEN_KEY)
  token.value = null
}

export function isLoggedIn(): boolean {
  return token.value !== null
}
