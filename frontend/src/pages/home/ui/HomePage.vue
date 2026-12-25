<script setup lang="ts">
import { computed, ref } from 'vue'
import { ChatList } from '@/widgets/chat-list'
import { ChatWindow } from '@/widgets/chat-window'
import { ProfileMenu } from '@/widgets/profile-menu'
import type { Chat } from '@/entities/chat'
import type { Message } from '@/entities/message'

const chats = ref<Chat[]>([
  {
    id: 1,
    title: 'Команда кафедры',
    lastMessage: 'Залил правки по API в dev',
    lastMessageTime: '14:20',
    unreadCount: 2,
    isOnline: true,
  },
  {
    id: 2,
    title: 'Дизайнер',
    lastMessage: 'Глянь новый макет профиля',
    lastMessageTime: '12:05',
    unreadCount: 0,
  },
  {
    id: 3,
    title: 'Очень длинное название группового чата для проверки обрезки',
    lastMessage: 'И очень длинное сообщение, чтобы посмотреть, как сработает truncate',
    lastMessageTime: 'Вчера',
    unreadCount: 15,
  },
])

const activeChatId = ref<number | null>(null)

const activeChat = computed(() => chats.value.find((chat) => chat.id === activeChatId.value))

const messages = ref<Message[]>([
  {
    id: 1,
    text: 'привет погнали гулять в субботу\nляляляля',
    time: '10:20',
    isOwn: false,
    isRead: true,
  },
  {
    id: 2,
    text: 'гоу да давай сам хотел',
    time: '10:41',
    isOwn: true,
    isRead: true,
  },
  {
    id: 3,
    text: 'Чекай мем какой',
    imageUrl:
      'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80',
    time: '10:20',
    isOwn: false,
    isRead: true,
    reactions: [
      { type: 'heart', count: 1 },
      { type: 'thumbup', count: 1 },
    ],
  },
  {
    id: 4,
    text: 'ляляляляляляляляляляляляляляля',
    time: '10:20',
    isOwn: true,
    isRead: true,
    replyTo: {
      author: 'Семён',
      text: 'туттуттуттуттуттуттуттуттуттуттуттуттуттуттуттуттутту',
    },
  },
  {
    id: 5,
    imageUrl:
      'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=800&q=80',
    time: '10:20',
    isOwn: true,
    isRead: true,
    replyTo: {
      author: 'Семён',
      text: 'Чекай мем какой',
    },
  },
])

const onSendMessage = (text: string) => {
  messages.value.push({
    id: Date.now(),
    text,
    time: new Date().toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit' }),
    isOwn: true,
    isRead: true,
  })
}

const onDeleteMessage = (id: number) => {
  messages.value = messages.value.filter((message) => message.id !== id)
}

const onCreateChat = (names: string[]) => {
  for (const name of names) {
    if (chats.value.some((chat) => chat.title === name)) continue
    chats.value.push({
      id: Date.now() + chats.value.length,
      title: name,
      lastMessage: '',
      lastMessageTime: '',
      unreadCount: 0,
    })
  }
}
</script>

<template>
  <div class="flex h-screen flex-col bg-page-bg">
    <header
      class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-6"
    >
      <div class="flex items-center gap-3">
        <img src="@/shared/assets/images/logo.png" alt="" />
        <div>
          <p class="text-base font-bold text-slate-900">Мессенджер</p>
          <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Чаты</p>
        </div>
      </div>

      <div class="relative w-full max-w-md px-4">
        <img
          src="@/shared/assets/images/icons/search.svg"
          alt=""
          class="pointer-events-none absolute left-8 top-1/2 size-4 -translate-y-1/2"
        />
        <input
          type="search"
          placeholder="Поиск по чатам и контактам"
          class="h-10 w-full rounded-full border border-blue-200 bg-[#F4F7FB] pl-10 pr-4 text-sm outline-none placeholder:text-slate-400 focus:border-btn-from"
        />
      </div>

      <ProfileMenu />
    </header>

    <div class="flex min-h-0 flex-1">
      <ChatList
        :chats="chats"
        :active-chat-id="activeChatId"
        @select="activeChatId = $event"
        @create="onCreateChat"
      />

      <ChatWindow
        v-if="activeChat"
        :chat="activeChat"
        :messages="messages"
        @send="onSendMessage"
        @delete="onDeleteMessage"
      />

      <main v-else class="flex flex-1 items-center justify-center p-6">
        <div
          class="flex w-full max-w-md flex-col items-center rounded-3xl border border-btn-from/30 bg-linear-to-r from-[#B7C7F7]/30 to-[#D5DAEB]/40 px-8 py-14 text-center"
        >
          <img src="@/shared/assets/images/orb.png" alt="" />

          <h1 class="text-xl font-bold text-slate-900">Выберите чат, чтобы начать общение</h1>
          <p class="pt-2 text-sm text-slate-500">Все ваши разговоры - в одном месте.</p>
        </div>
      </main>
    </div>
  </div>
</template>
