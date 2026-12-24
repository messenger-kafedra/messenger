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
  username: string
  password: string
}

export interface AuthResponse {
  token: string
  user: User
}
