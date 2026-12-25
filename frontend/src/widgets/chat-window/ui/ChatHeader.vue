<script setup lang="ts">
import { ref } from 'vue'
import type { Chat } from '@/entities/chat'

defineProps<{
  chat: Chat
}>()

const emit = defineEmits<{
  (e: 'block'): void
}>()

const isMenuOpen = ref(false)

const onBlock = () => {
  isMenuOpen.value = false
  emit('block')
}
</script>

<template>
  <header
    class="flex h-20 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-6"
  >
    <div class="flex items-center gap-3">
      <div
        class="relative flex size-11 shrink-0 items-center justify-center rounded-full bg-btn-from text-base font-semibold text-white"
      >
        {{ chat.title[0] }}
        <div
          v-if="chat.isOnline"
          class="absolute bottom-0 right-0 size-3 rounded-full border-2 border-white bg-online"
        />
      </div>
      <div>
        <p class="text-sm font-bold text-slate-900">{{ chat.title }}</p>
        <div class="flex items-center gap-1.5 pt-0.5">
          <template v-if="chat.isOnline">
            <div class="size-1.5 rounded-full bg-online" />
            <p class="text-xs text-online">В сети</p>
          </template>
          <p v-else class="text-xs text-slate-400">Не в сети</p>
        </div>
      </div>
    </div>

    <div class="relative">
      <button
        type="button"
        class="cursor-pointer rounded-full p-2 transition-colors hover:bg-slate-100"
        @click="isMenuOpen = !isMenuOpen"
      >
        <img src="@/shared/assets/images/icons/dots.svg" alt="" />
      </button>

      <div v-if="isMenuOpen" class="fixed inset-0 z-20" @click="isMenuOpen = false" />

      <div
        v-if="isMenuOpen"
        class="absolute right-0 top-[calc(100%+8px)] z-30 w-56 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg"
      >
        <button
          type="button"
          class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-slate-900 transition-colors hover:bg-slate-50"
          @click="isMenuOpen = false"
        >
          <img src="@/shared/assets/images/icons/clean.svg" alt="" class="size-[18px] shrink-0" />
          Очистить историю
        </button>
        <button
          type="button"
          class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-red-500 transition-colors hover:bg-red-50"
          @click="onBlock"
        >
          <img src="@/shared/assets/images/icons/block.svg" alt="" class="size-[18px] shrink-0" />
          Заблокировать
        </button>
      </div>
    </div>
  </header>
</template>
