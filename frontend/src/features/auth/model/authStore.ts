import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { TOKEN_KEY } from '@/shared/api'
import {
  checkUsernameRequest,
  getCurrentUserRequest,
  loginRequest,
  logoutRequest,
  registerRequest,
} from '../api/authApi'
import type {
  AuthResponse,
  LoginRequest,
  RegisterRequest,
  User,
  UsernameCheckResponse,
} from './types'

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY))
  const user = ref<User | null>(null)
  const isAuthenticated = computed(() => Boolean(token.value))

  const saveSession = (response: AuthResponse) => {
    token.value = response.token
    user.value = response.user
    localStorage.setItem(TOKEN_KEY, response.token)
  }

  const clearSession = () => {
    token.value = null
    user.value = null
    localStorage.removeItem(TOKEN_KEY)
  }

  const login = async (payload: LoginRequest) => {
    const response = await loginRequest(payload)
    saveSession(response)
    return response
  }

  const register = async (payload: RegisterRequest) => {
    const response = await registerRequest(payload)
    saveSession(response)
    return response
  }

  const fetchCurrentUser = async () => {
    try {
      const response = await getCurrentUserRequest()
      user.value = response
      return response
    } catch (error) {
      clearSession()
      throw error
    }
  }

  const logout = async () => {
    if (token.value) await logoutRequest().catch(() => undefined)
    clearSession()
  }

  const checkUsername = (username: string): Promise<UsernameCheckResponse> => {
    return checkUsernameRequest(username)
  }

  return {
    token,
    user,
    isAuthenticated,
    login,
    register,
    fetchCurrentUser,
    logout,
    clearSession,
    checkUsername,
  }
})
