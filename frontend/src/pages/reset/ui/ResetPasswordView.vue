<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const step = ref(1)
const login = ref('')
const password = ref('')
const repeatPassword = ref('')

const goBack = () => {
  if (step.value === 2) {
    step.value = 1
    return
  }
  router.push('/login')
}

const savePassword = () => {
  router.push('/login')
}
</script>

<template>
  <div class="flex min-h-screen justify-center bg-white">
    <div class="flex w-full max-w-[520px] flex-col px-12 py-10">
      <div class="flex items-center gap-3">
        <img src="@/shared/assets/images/logo.png" alt="" />
        <p class="text-lg font-bold text-slate-900">Мессенджер</p>
      </div>

      <h1 class="pt-9 text-4xl font-extrabold text-slate-900">Сброс пароля</h1>

      <div v-if="step === 1" class="flex flex-col">
        <div class="pt-7">
          <input
            v-model="login"
            type="text"
            placeholder="Введите номер телефона/почту"
            class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to px-5 text-base outline-none placeholder:text-placeholder focus:border-btn-from"
          />
        </div>

        <div class="flex justify-center pt-10">
          <button
            type="button"
            class="h-12 w-[284px] cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-base font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105"
            @click="step = 2"
          >
            Продолжить
          </button>
        </div>

        <div class="flex justify-center pt-6">
          <button type="button" class="cursor-pointer text-base text-slate-900" @click="goBack">
            Назад
          </button>
        </div>
      </div>

      <div v-else class="flex flex-col pt-7">
        <div class="flex flex-col gap-2">
          <label class="pl-1 text-sm text-slate-900" for="reset-password">Пароль</label>
          <input
            id="reset-password"
            v-model="password"
            type="password"
            placeholder="Придумайте надёжный пароль"
            class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to px-5 text-base outline-none placeholder:text-placeholder focus:border-btn-from"
          />
        </div>

        <div class="flex flex-col gap-2 pt-5">
          <label class="pl-1 text-sm text-slate-900" for="reset-password-repeat">
            Повторите пароль
          </label>
          <input
            id="reset-password-repeat"
            v-model="repeatPassword"
            type="password"
            placeholder="Повторите свой пароль"
            class="h-12 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to px-5 text-base outline-none placeholder:text-placeholder focus:border-btn-from"
          />
        </div>

        <div class="flex justify-center pt-9">
          <button
            type="button"
            class="h-12 w-[284px] cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-base font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105"
            @click="savePassword"
          >
            Сохранить пароль
          </button>
        </div>

        <div class="flex justify-center pt-6">
          <button type="button" class="cursor-pointer text-base text-slate-900" @click="goBack">
            Назад
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
