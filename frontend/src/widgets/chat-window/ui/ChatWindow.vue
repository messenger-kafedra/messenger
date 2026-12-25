<script setup lang="ts">
import { ref } from 'vue'
import type { Chat } from '@/entities/chat'
import { MessageBubble, type Message } from '@/entities/message'
import BlockUserModal from './BlockUserModal.vue'
import ChatHeader from './ChatHeader.vue'
import DeleteMessageModal from './DeleteMessageModal.vue'
import ForwardMessageModal from './ForwardMessageModal.vue'
import MessageContextMenu from './MessageContextMenu.vue'

defineProps<{
  chat: Chat
  messages: Message[]
}>()

const emit = defineEmits<{
  (e: 'send', text: string): void
  (e: 'delete', id: number): void
}>()

const draft = ref('')
const menuMessage = ref<Message | null>(null)
const menuX = ref(0)
const menuY = ref(0)
const deleteMessage = ref<Message | null>(null)
const isForwardOpen = ref(false)
const isBlockOpen = ref(false)

const onSend = () => {
  const text = draft.value.trim()
  if (!text) return
  emit('send', text)
  draft.value = ''
}

const openMenu = (payload: { message: Message; x: number; y: number }) => {
  menuMessage.value = payload.message
  menuX.value = payload.x
  menuY.value = payload.y
}

const closeMenu = () => {
  menuMessage.value = null
}

const onMenuAction = (action: string) => {
  const message = menuMessage.value
  menuMessage.value = null
  if (!message) return

  if (action === 'forward') {
    isForwardOpen.value = true
    return
  }

  if (action === 'delete') {
    deleteMessage.value = message
    return
  }

  if (action === 'copy' && message.text) {
    navigator.clipboard?.writeText(message.text)
  }
}

const confirmDelete = () => {
  if (!deleteMessage.value) return
  emit('delete', deleteMessage.value.id)
  deleteMessage.value = null
}

const confirmBlock = () => {
  isBlockOpen.value = false
}
</script>

<template>
  <section class="flex min-w-0 flex-1 flex-col bg-[#E8EEF9]">
    <ChatHeader :chat="chat" @block="isBlockOpen = true" />

    <div class="flex-1 overflow-y-auto px-8 py-5">
      <div class="flex justify-center pb-4">
        <div
          class="flex w-fit items-center rounded-full border border-slate-200 bg-white/80 px-4 py-1 text-xs font-medium text-slate-700"
        >
          Сегодня
        </div>
      </div>

      <div class="flex flex-col gap-4">
        <MessageBubble
          v-for="message in messages"
          :key="message.id"
          :message="message"
          @menu="openMenu"
        />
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
      <button type="button" class="cursor-pointer p-1 transition-opacity hover:opacity-70">
        <img src="@/shared/assets/images/icons/paperclip.svg" alt="" />
      </button>
      <button type="button" class="cursor-pointer p-1 transition-opacity hover:opacity-70">
        <img src="@/shared/assets/images/icons/smile.svg" alt="" />
      </button>
      <button
        type="submit"
        class="flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-linear-to-r from-btn-from to-btn-to transition-opacity hover:opacity-90 disabled:cursor-not-allowed"
        :disabled="!draft.trim()"
      >
        <img src="@/shared/assets/images/icons/send.svg" alt="" />
      </button>
    </form>

    <MessageContextMenu
      v-if="menuMessage"
      :x="menuX"
      :y="menuY"
      @action="onMenuAction"
      @close="closeMenu"
    />

    <ForwardMessageModal
      v-if="isForwardOpen"
      @close="isForwardOpen = false"
      @forward="isForwardOpen = false"
    />

    <DeleteMessageModal
      v-if="deleteMessage"
      @close="deleteMessage = null"
      @delete="confirmDelete"
    />

    <BlockUserModal v-if="isBlockOpen" @close="isBlockOpen = false" @block="confirmBlock" />
  </section>
</template>
