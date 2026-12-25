<script setup lang="ts">
import { ref } from 'vue'
import { ChatCard, type Chat } from '@/entities/chat'
import NewChatModal from './NewChatModal.vue'

defineProps<{
  chats: Chat[]
  activeChatId: number | null
}>()

const emit = defineEmits<{
  (e: 'select', id: number): void
  (e: 'create', names: string[]): void
}>()

const isNewChatOpen = ref(false)

const onCreate = (names: string[]) => {
  isNewChatOpen.value = false
  emit('create', names)
}
</script>

<template>
  <aside class="flex h-full w-[430px] shrink-0 flex-col border-r border-slate-200 bg-white">
    <div class="flex flex-col gap-4 p-4">
      <div class="flex items-center gap-2">
        <h2 class="text-lg font-bold text-slate-900">Сообщения</h2>
        <div class="rounded-full bg-btn-from px-2 py-0.5 text-xs font-semibold text-white">12</div>
      </div>

      <button
        type="button"
        class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-linear-to-r from-btn-from to-btn-to text-sm font-semibold text-white transition-opacity hover:opacity-90"
        @click="isNewChatOpen = true"
      >
        <p class="text-lg leading-none">+</p>
        <p>Создать новый чат</p>
      </button>
    </div>

    <div class="flex flex-1 flex-col gap-1 overflow-y-auto px-2">
      <ChatCard
        v-for="chat in chats"
        :key="chat.id"
        :chat="chat"
        :is-active="chat.id === activeChatId"
        @select="emit('select', $event)"
      />
    </div>

    <div class="p-4">
      <p class="text-xs text-slate-400">Все диалоги</p>
    </div>

    <NewChatModal v-if="isNewChatOpen" @close="isNewChatOpen = false" @create="onCreate" />
  </aside>
</template>
