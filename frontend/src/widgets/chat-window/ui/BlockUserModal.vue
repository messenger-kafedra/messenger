<script setup lang="ts">
const emit = defineEmits<{
  (e: 'close'): void
  (e: 'block'): void
}>()
</script>

<template>
  <Teleport to="body">
    <div
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 px-4"
      @click.self="emit('close')"
    >
      <div class="w-full max-w-[570px] rounded-[24px] bg-white px-8 py-8 shadow-2xl">
        <h2 class="text-center text-2xl font-bold text-slate-900">
          Заблокировать пользователя семёна?
        </h2>

        <div class="flex gap-2 pt-9">
          <button
            type="button"
            class="h-12 flex-1 cursor-pointer rounded-full bg-linear-to-r from-btn-from to-btn-to text-base font-medium text-white shadow-md shadow-blue-500/20 transition hover:brightness-105"
            @click="emit('close')"
          >
            Отмена
          </button>
          <button
            type="button"
            class="h-12 flex-1 cursor-pointer rounded-full bg-[#FFE2E2] text-base font-medium text-red-500 transition-colors hover:bg-red-100"
            @click="emit('block')"
          >
            Заблокировать
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
