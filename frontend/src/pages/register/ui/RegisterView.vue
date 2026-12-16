<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import type { RegisterRequest } from '@/features/auth'

const form = ref<RegisterRequest & { confirm: string }>({
  name: '',
  username: '',
  password: '',
  confirm: '',
})

function onSubmit() {
  console.log('register submit:', { ...form.value })
}
</script>

<template>
  <div class="flex min-h-screen flex-col">
    <header class="flex h-20 items-center justify-between bg-surface px-10">
      <span class="text-sm">Регистрация</span>
      <button class="cursor-pointer p-2" type="button" aria-label="Закрыть">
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

        <div class="flex flex-col gap-2">
          <label class="pl-4 text-sm" for="name">Имя</label>
          <div class="relative flex items-center">
            <input
              id="name"
              v-model="form.name"
              class="h-12 w-full rounded-full border border-input-stroke bg-gradient-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="text"
              placeholder="Введите имя"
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
              class="h-12 w-full rounded-full border border-input-stroke bg-gradient-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="text"
              placeholder="Введите уникальный username"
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
              class="h-12 w-full rounded-full border border-input-stroke bg-gradient-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="password"
              placeholder="Придумайте надёжный пароль"
              minlength="8"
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
              class="h-12 w-full rounded-full border border-input-stroke bg-gradient-to-b from-input-from to-input-to pl-5 pr-11 text-sm outline-none transition-colors placeholder:text-placeholder focus:border-btn-from"
              type="password"
              placeholder="Повторите свой пароль"
              minlength="8"
              required
            />
            <img
              class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2"
              src="@/shared/assets/images/icons/chevron.svg"
              alt=""
            />
          </div>
        </div>

        <p class="text-center text-sm">
          Согласие с
          <RouterLink class="hover:underline" to="/privacy">
            политикой конфиденциальности
          </RouterLink>
        </p>

        <button
          class="mx-auto pt-1 h-12 w-64 cursor-pointer rounded-full bg-gradient-to-r from-btn-from to-btn-to font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105"
          type="submit"
        >
          Зарегистрироваться
        </button>

        <p class="text-center text-sm">
          Уже есть аккаунт?
          <RouterLink class="hover:underline" to="/login">Войти</RouterLink>
        </p>
      </form>
    </main>
  </div>
</template>
