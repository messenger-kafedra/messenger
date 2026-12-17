<script setup lang="ts">
import type { Chat } from '../model/types'

defineProps<{
  chat: Chat
  isActive?: boolean
}>()

const emit = defineEmits<{
  (e: 'select', id: number): void
}>()
</script>

<template>
  <button
    type="button"
    class="flex w-full items-center gap-3 rounded-xl p-3 text-left transition-colors"
    :class="isActive ? 'bg-blue-100' : 'hover:bg-slate-100'"
    @click="emit('select', chat.id)"
  >
    <div
      class="flex size-12 shrink-0 items-center justify-center rounded-full bg-btn-from font-bold text-white"
    >
      {{ chat.title[0] }}
    </div>

    <div class="flex items-center justify-center">
      <p class="truncate text-xs text-slate-500">{{ chat.lastMessage }}</p>
      <div
        v-if="chat.unreadCount"
        class="rounded-full bg-btn-from px-2 py-0.5 text-xs text-white"
      >
        {{ chat.unreadCount }}
      </div>
    </div>
  </button>
</template>
