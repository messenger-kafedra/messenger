<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { ApiError } from '@/shared/api'
import { useAuthStore, type LoginRequest } from '@/features/auth'

const router = useRouter()
const auth = useAuthStore()

const form = ref<LoginRequest>({
  login: '',
  password: '',
})

const isLoading = ref(false)
const error = ref('')

const onSubmit = async () => {
  if (isLoading.value) return
  error.value = ''
  isLoading.value = true
  try {
    await auth.login({
      login: form.value.login.trim(),
      password: form.value.password,
    })
    await router.push('/')
  } catch (err) {
    error.value =
      err instanceof ApiError ? err.message : 'Не удалось выполнить запрос. Проверьте соединение'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen flex-col">
    <header class="flex h-20 items-center justify-between bg-surface px-10">
      <span class="text-sm">Авторизация</span>
      <button class="cursor-pointer p-2" type="button">
        <img class="size-2.5" src="@/shared/assets/images/icons/cross.svg" alt="" />
      </button>
    </header>

    <main
      class="flex flex-1 flex-col items-center justify-center gap-10 bg-page-bg px-6 py-8 lg:flex-row lg:gap-24 xl:gap-44"
    >
      <section class="order-2 flex flex-col items-center lg:order-1">
        <img
          class="h-auto w-full max-w-md xl:max-w-xl"
          src="@/shared/assets/images/orb.png"
          alt=""
        />
        <h1 class="-mt-4 text-3xl font-black lg:text-4xl">Мессенджер</h1>
      </section>

      <form
        class="order-1 flex w-full max-w-lg flex-col gap-5 lg:order-2 lg:shrink-0"
        @submit.prevent="onSubmit"
      >
        <h2 class="pb-2 text-center text-3xl font-bold">Войти в аккаунт</h2>

        <p v-if="error" class="rounded-2xl bg-red-50 px-4 py-3 text-center text-sm text-red-500">
          {{ error }}
        </p>

        <div class="flex flex-col gap-2">
          <label class="pl-4 text-sm" for="login">Номер телефона/логин</label>
          <div class="relative flex items-center">
            <input
              id="login"
              v-model="form.login"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="text"
              placeholder="Введите номер телефона/логин"
              required
            />
            <img
              class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"
              src="@/shared/assets/images/icons/chevron.svg"
              alt=""
            />
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <label class="pl-4 text-sm" for="password">Пароль</label>
          <div class="relative flex items-center">
            <input
              id="password"
              v-model="form.password"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="password"
              placeholder="Введите пароль"
              required
            />
            <img
              class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"
              src="@/shared/assets/images/icons/chevron.svg"
              alt=""
            />
          </div>
          <RouterLink class="mt-1 self-end text-sm hover:underline" to="/reset">
            Забыли пароль?
          </RouterLink>
        </div>

        <button
          class="mx-auto pt-1 h-12 w-64 cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-60"
          type="submit"
          :disabled="isLoading"
        >
          {{ isLoading ? 'Вход...' : 'Войти' }}
        </button>

        <p class="text-center text-sm">
          У меня нет аккаунта?
          <RouterLink class="hover:underline" to="/register"> Зарегистрироваться </RouterLink>
        </p>
      </form>
    </main>
  </div>
</template>
