<script setup lang="ts">
import { ChatCard, type Chat } from '@/entities/chat'

defineProps<{
  chats: Chat[]
  activeChatId: number | null
}>()

const emit = defineEmits<{
  (e: 'select', id: number): void
}>()
</script>

<template>
  <aside
    class="flex h-full w-full flex-col border-r border-input-stroke bg-surface md:w-80 lg:w-96"
  >
    <div class="flex flex-col gap-3 p-4">
      <h1 class="text-xl font-bold text-slate-900">Чаты</h1>
      <input
        type="search"
        placeholder="Поиск чатов..."
        class="h-10 w-full rounded-full border border-input-stroke bg-gradient-to-b from-input-from to-input-to px-4 text-sm outline-none placeholder:text-placeholder focus:border-btn-from"
      />
    </div>

    <div class="flex-1 space-y-1 overflow-y-auto px-2 pb-4">
      <ChatCard
        v-for="chat in chats"
        :key="chat.id"
        :chat="chat"
        :is-active="chat.id === activeChatId"
        @select="emit('select', $event)"
      />
    </div>
  </aside>
</template>
