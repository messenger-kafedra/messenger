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
    class="flex w-full cursor-pointer items-center gap-3.5 rounded-2xl px-4 py-3 text-left transition-colors"
    :class="isActive ? 'bg-blue-50' : 'hover:bg-slate-50'"
    @click="emit('select', chat.id)"
  >
    <div
      class="relative flex size-12 shrink-0 items-center justify-center rounded-full bg-btn-from text-base font-semibold text-white"
    >
      {{ chat.title[0] }}
      <div
        v-if="chat.isOnline"
        class="absolute bottom-0 right-0 size-3 rounded-full border-2 border-white bg-online"
      />
    </div>

    <div class="min-w-0 flex-1">
      <div class="flex items-center justify-between gap-2">
        <p class="truncate text-sm font-semibold text-slate-900">
          {{ chat.title }}
        </p>
        <p
          class="shrink-0 text-xs font-medium"
          :class="chat.unreadCount > 0 ? 'text-btn-from' : 'text-slate-400'"
        >
          {{ chat.lastMessageTime }}
        </p>
      </div>

      <div class="pt-1 flex items-center justify-between gap-2">
        <p class="truncate text-xs text-slate-400">
          {{ chat.lastMessage }}
        </p>
        <div
          v-if="chat.unreadCount > 0"
          class="flex size-5 shrink-0 items-center justify-center rounded-full bg-btn-from text-[11px] font-semibold text-white"
        >
          {{ chat.unreadCount }}
        </div>
      </div>
    </div>
  </button>
</template>
