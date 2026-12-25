<script setup lang="ts">
import { ref } from 'vue'
import eyeIcon from '@/shared/assets/images/icons/eye.svg'
import eyeOffIcon from '@/shared/assets/images/icons/eye-off.svg'
import BaseModal from './BaseModal.vue'

const emit = defineEmits<{
  (e: 'cancel'): void
  (e: 'confirm'): void
}>()

const password = ref('')
const repeatedPassword = ref('')
const isPasswordVisible = ref(false)
const isRepeatedVisible = ref(false)
</script>

<template>
  <BaseModal
    title="Изменить пароль"
    confirm-label="Изменить"
    @cancel="emit('cancel')"
    @confirm="emit('confirm')"
  >
    <div class="pt-7">
      <div class="relative">
        <input
          v-model="password"
          :type="isPasswordVisible ? 'text' : 'password'"
          placeholder="Новый пароль"
          class="h-[52px] w-full rounded-full border border-blue-200/80 bg-linear-to-b from-[#F8FAFF] to-[#E9EFFB] pl-4 pr-12 text-base text-slate-900 outline-none placeholder:text-[#B6C3DC] focus:border-btn-from"
        />
        <button
          type="button"
          class="absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer p-1"
          @click="isPasswordVisible = !isPasswordVisible"
        >
          <img :src="isPasswordVisible ? eyeIcon : eyeOffIcon" alt="" class="size-5" />
        </button>
      </div>
    </div>

    <div class="pt-3">
      <div class="relative">
        <input
          v-model="repeatedPassword"
          :type="isRepeatedVisible ? 'text' : 'password'"
          placeholder="Повторить новый пароль"
          class="h-[52px] w-full rounded-full border border-blue-200/80 bg-linear-to-b from-[#F8FAFF] to-[#E9EFFB] pl-4 pr-12 text-base text-slate-900 outline-none placeholder:text-[#B6C3DC] focus:border-btn-from"
        />
        <button
          type="button"
          class="absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer p-1"
          @click="isRepeatedVisible = !isRepeatedVisible"
        >
          <img :src="isRepeatedVisible ? eyeIcon : eyeOffIcon" alt="" class="size-5" />
        </button>
      </div>
    </div>
  </BaseModal>
</template>
