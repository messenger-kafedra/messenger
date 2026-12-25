<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import BaseModal from './BaseModal.vue'

defineProps<{
  email: string
}>()

const emit = defineEmits<{
  (e: 'cancel'): void
  (e: 'confirm', code: string): void
}>()

const code = ref('')
const secondsLeft = ref(60)
let timer: number | undefined

const timerLabel = computed(() => {
  const minutes = String(Math.floor(secondsLeft.value / 60)).padStart(2, '0')
  const seconds = String(secondsLeft.value % 60).padStart(2, '0')
  return `${minutes}:${seconds}`
})

const restartTimer = () => {
  secondsLeft.value = 60
}

onMounted(() => {
  timer = window.setInterval(() => {
    if (secondsLeft.value > 0) secondsLeft.value -= 1
  }, 1000)
})

onBeforeUnmount(() => window.clearInterval(timer))
</script>

<template>
  <BaseModal
    title="Подтвердите действие"
    :description="`Введите код из письма на ${email}.`"
    confirm-label="Подтвердить"
    wide
    @cancel="emit('cancel')"
    @confirm="emit('confirm', code)"
  >
    <div class="pt-5">
      <input
        v-model="code"
        type="text"
        inputmode="numeric"
        maxlength="6"
        placeholder="Код из 6 цифр"
        class="h-[52px] w-full rounded-full border border-blue-200/80 bg-linear-to-b from-[#F8FAFF] to-[#E9EFFB] px-4 text-base text-slate-900 outline-none placeholder:text-[#B6C3DC] focus:border-btn-from"
      />
    </div>
    <p v-if="secondsLeft > 0" class="pt-4 text-base text-slate-600">
      Отправить код повторно через {{ timerLabel }}
    </p>
    <div v-else class="pt-4">
      <button
        type="button"
        class="cursor-pointer text-base font-medium text-btn-from hover:underline"
        @click="restartTimer"
      >
        Отправить код повторно
      </button>
    </div>
  </BaseModal>
</template>
