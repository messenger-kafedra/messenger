const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8080/api'

export const TOKEN_KEY = 'auth_token'

export class ApiError extends Error {
  status: number
  errors: Record<string, string[]>

  constructor(message: string, status: number, errors: Record<string, string[]> = {}) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.errors = errors
  }
}

interface RequestOptions {
  method?: string
  body?: unknown
}

interface ErrorPayload {
  message?: string
  errors?: Record<string, string[]>
}

export const http = async <T>(path: string, options: RequestOptions = {}): Promise<T> => {
  const headers: Record<string, string> = { Accept: 'application/json' }

  if (options.body !== undefined) headers['Content-Type'] = 'application/json'

  const token = localStorage.getItem(TOKEN_KEY)
  if (token) headers.Authorization = `Bearer ${token}`

  const response = await fetch(`${API_BASE_URL}${path}`, {
    method: options.method ?? 'GET',
    headers,
    body: options.body !== undefined ? JSON.stringify(options.body) : undefined,
  })

  if (!response.ok) {
    let payload: ErrorPayload = {}
    try {
      payload = await response.json()
    } catch {
      payload = {}
    }

    throw new ApiError(
      payload.message ?? 'Не удалось выполнить запрос',
      response.status,
      payload.errors,
    )
  }

  if (response.status === 204) return undefined as T

  return response.json() as Promise<T>
}
