<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { ApiError } from '@/shared/api'
import { useAuthStore, type RegisterRequest } from '@/features/auth'

const router = useRouter()
const auth = useAuthStore()

const form = ref<RegisterRequest>({
  name: '',
  phone: '',
  username: '',
  password: '',
  confirm: '',
  privacy_policy: false,
})

const isLoading = ref(false)
const error = ref('')
const usernameMessage = ref('')
const usernameAvailable = ref<boolean | null>(null)

const onUsernameInput = () => {
  usernameMessage.value = ''
  usernameAvailable.value = null
}

const checkUsernameAvailability = async () => {
  const username = form.value.username.trim()
  if (!username) {
    usernameMessage.value = ''
    usernameAvailable.value = null
    return
  }

  try {
    const result = await auth.checkUsername(username)
    usernameMessage.value = result.message
    usernameAvailable.value = result.available
  } catch (err) {
    usernameMessage.value = err instanceof ApiError ? err.message : 'Не удалось проверить username'
    usernameAvailable.value = null
  }
}

const onSubmit = async () => {
  if (isLoading.value) return
  error.value = ''

  if (form.value.password !== form.value.confirm) {
    error.value = 'Пароли не совпадают.'
    return
  }

  if (usernameAvailable.value === false) {
    error.value = usernameMessage.value
    return
  }

  isLoading.value = true
  try {
    await auth.register({
      name: form.value.name.trim(),
      phone: form.value.phone.trim(),
      username: form.value.username.trim(),
      password: form.value.password,
      confirm: form.value.confirm,
      privacy_policy: form.value.privacy_policy,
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
      <span class="text-sm">Регистрация</span>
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
        <h2 class="pb-2 text-center text-3xl font-bold">Создать аккаунт</h2>

        <p v-if="error" class="rounded-2xl bg-red-50 px-4 py-3 text-center text-sm text-red-500">
          {{ error }}
        </p>

        <div class="flex flex-col gap-2">
          <label class="pl-4 text-sm" for="name">Имя</label>
          <div class="relative flex items-center">
            <input
              id="name"
              v-model="form.name"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="text"
              placeholder="Введите имя"
              maxlength="50"
              autocomplete="given-name"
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
          <label class="pl-4 text-sm" for="phone">Телефон</label>
          <div class="relative flex items-center">
            <input
              id="phone"
              v-model="form.phone"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="tel"
              placeholder="Введите номер телефона"
              autocomplete="tel"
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
          <label class="pl-4 text-sm" for="username">Username</label>
          <div class="relative flex items-center">
            <input
              id="username"
              v-model="form.username"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="text"
              placeholder="Введите уникальный username"
              minlength="2"
              maxlength="50"
              autocomplete="username"
              required
              @input="onUsernameInput"
              @blur="checkUsernameAvailability"
            />
            <img
              class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"
              src="@/shared/assets/images/icons/chevron.svg"
              alt=""
            />
          </div>
          <p
            v-if="usernameMessage"
            class="pl-4 text-xs"
            :class="usernameAvailable ? 'text-online' : 'text-red-500'"
          >
            {{ usernameMessage }}
          </p>
        </div>

        <div class="flex flex-col gap-2">
          <label class="pl-4 text-sm" for="password">Пароль</label>
          <div class="relative flex items-center">
            <input
              id="password"
              v-model="form.password"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="password"
              placeholder="Придумайте надёжный пароль"
              minlength="15"
              maxlength="128"
              autocomplete="new-password"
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
          <label class="pl-4 text-sm" for="confirm">Пароль</label>
          <div class="relative flex items-center">
            <input
              id="confirm"
              v-model="form.confirm"
              class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="password"
              placeholder="Повторите свой пароль"
              minlength="15"
              maxlength="128"
              autocomplete="new-password"
              required
            />
            <img
              class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"
              src="@/shared/assets/images/icons/chevron.svg"
              alt=""
            />
          </div>
        </div>

        <label class="flex cursor-pointer items-center gap-2 pl-4 text-sm">
          <input
            v-model="form.privacy_policy"
            class="size-4 shrink-0 cursor-pointer rounded border border-blue-200 accent-btn-from"
            type="checkbox"
            required
          />
          <span>
            Согласие с
            <RouterLink class="hover:underline" to="/privacy">
              политикой конфиденциальности
            </RouterLink>
          </span>
        </label>

        <button
          class="mx-auto pt-1 h-12 w-64 cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-60"
          type="submit"
          :disabled="isLoading"
        >
          {{ isLoading ? 'Регистрация...' : 'Зарегистрироваться' }}
        </button>

        <p class="text-center text-sm">
          Уже есть аккаунт?
          <RouterLink class="hover:underline" to="/login">Войти</RouterLink>
        </p>
      </form>
    </main>
  </div>
</template>
