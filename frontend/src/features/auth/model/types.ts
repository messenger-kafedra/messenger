export interface User {
  id: string
  name: string
  username: string
  phone?: string
  email?: string
  avatar_url?: string
}

export interface LoginRequest {
  login: string
  password: string
}

export interface RegisterRequest {
  name: string
  phone: string
  username: string
  password: string
  confirm: string
  privacy_policy: boolean
}

export interface AuthResponse {
  token: string
  user: User
}

export interface UsernameCheckResponse {
  available: boolean
  message: string
}
