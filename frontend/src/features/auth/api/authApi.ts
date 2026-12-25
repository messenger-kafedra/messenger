import { http } from '@/shared/api'
import type {
  AuthResponse,
  LoginRequest,
  RegisterRequest,
  User,
  UsernameCheckResponse,
} from '../model/types'

export const loginRequest = (payload: LoginRequest) => {
  return http<AuthResponse>('/login', { method: 'POST', body: payload })
}

export const registerRequest = (payload: RegisterRequest) => {
  return http<AuthResponse>('/register', { method: 'POST', body: payload })
}

export const logoutRequest = () => {
  return http<void>('/logout', { method: 'POST' })
}

export const getCurrentUserRequest = () => {
  return http<User>('/user')
}

export const checkUsernameRequest = (username: string) => {
  return http<UsernameCheckResponse>(`/check-username?username=${encodeURIComponent(username)}`)
}
