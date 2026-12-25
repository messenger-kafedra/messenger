<script setup lang="ts">
import { ref } from 'vue'

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'delete', alsoForAll: boolean): void
}>()

const alsoDelete = ref(false)
</script>

<template>
  <Teleport to="body">
    <div
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 px-4"
      @click.self="emit('close')"
    >
      <div class="w-full max-w-[390px] rounded-[24px] bg-white px-9 py-7 shadow-2xl">
        <h2 class="text-center text-xl font-bold text-slate-900">Удалить это сообщение?</h2>

        <label class="flex cursor-pointer items-center gap-5 pt-7">
          <input v-model="alsoDelete" type="checkbox" class="peer sr-only" />
          <span
            class="flex size-7 shrink-0 items-center justify-center rounded-lg border-2 border-blue-200 bg-white peer-checked:border-btn-from peer-checked:bg-btn-from"
          >
            <span
              class="h-3.5 w-2 rotate-45 border-b-2 border-r-2 border-white"
              :class="alsoDelete ? 'block' : 'hidden'"
            />
          </span>
          <span class="text-lg text-slate-900">Также удалить для Семен</span>
        </label>

        <div class="flex gap-2 pt-10">
          <button
            type="button"
            class="h-11 flex-1 cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-base font-medium text-white shadow-md shadow-blue-500/20 transition hover:brightness-105"
            @click="emit('close')"
          >
            Отмена
          </button>
          <button
            type="button"
            class="h-11 flex-1 cursor-pointer rounded-full bg-[#FFE2E2] text-base font-medium text-red-500 transition-colors hover:bg-red-100"
            @click="emit('delete', alsoDelete)"
          >
            Удалить
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
