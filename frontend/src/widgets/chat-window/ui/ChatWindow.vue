<script setup lang="ts">
import { ref } from 'vue'
import type { Chat } from '@/entities/chat'
import { MessageBubble, type Message } from '@/entities/message'
import ChatHeader from './ChatHeader.vue'

defineProps<{
  chat: Chat
  messages: Message[]
}>()

const emit = defineEmits<{
  (e: 'send', text: string): void
}>()

const draft = ref('')

function onSend() {
  const text = draft.value.trim()
  if (!text) return
  emit('send', text)
  draft.value = ''
}
</script>

<template>
  <section class="flex min-w-0 flex-1 flex-col bg-[#E8EEF9]">
    <ChatHeader :chat="chat" />

    <div class="flex-1 overflow-y-auto px-8 py-5">
      <div
        class="mx-auto mb-4 flex w-fit items-center rounded-full border border-slate-200 bg-white/80 px-4 py-1 text-xs font-medium text-slate-700"
      >
        Сегодня
      </div>

      <div class="flex flex-col gap-4">
        <MessageBubble v-for="message in messages" :key="message.id" :message="message" />
      </div>
    </div>

    <form
      class="flex shrink-0 items-center gap-3 border-t border-slate-200 bg-white px-7 py-4"
      @submit.prevent="onSend"
    >
      <input
        v-model="draft"
        type="text"
        placeholder="Напишите сообщение"
        class="h-11 min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-slate-400"
      />
      <button
        type="button"
        class="cursor-pointer p-1 transition-opacity hover:opacity-70"
        aria-label="Прикрепить файл"
      >
        <img src="@/shared/assets/images/icons/paperclip.svg" alt="" />
      </button>
      <button
        type="button"
        class="cursor-pointer p-1 transition-opacity hover:opacity-70"
        aria-label="Смайлы"
      >
        <img src="@/shared/assets/images/icons/smile.svg" alt="" />
      </button>
      <button
        type="submit"
        class="flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-linear-to-r from-btn-from to-btn-to transition-opacity hover:opacity-90 disabled:cursor-not-allowed"
        aria-label="Отправить"
        :disabled="!draft.trim()"
      >
        <img src="@/shared/assets/images/icons/send.svg" alt="" />
      </button>
    </form>
  </section>
</template>
