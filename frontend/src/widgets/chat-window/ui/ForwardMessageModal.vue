<script setup lang="ts">
import { computed, ref } from 'vue'
import searchIcon from '@/shared/assets/images/icons/search.svg'

const chats = [
  { id: 1, name: 'Семен', username: 'semen_01' },
  { id: 2, name: 'ТТИТ студенты', username: '' },
  { id: 3, name: 'Дмитрий', username: 'dmitry_24' },
  { id: 4, name: 'Виктория', username: 'vika' },
  { id: 5, name: 'Александр', username: 'alexander' },
]

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'forward', chatIds: number[]): void
}>()

const search = ref('')
const selected = ref<number[]>([])

const filteredChats = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return chats
  return chats.filter(
    (chat) =>
      chat.name.toLowerCase().includes(query) || chat.username.toLowerCase().includes(query),
  )
})

const toggleChat = (id: number) => {
  selected.value = selected.value.includes(id)
    ? selected.value.filter((chatId) => chatId !== id)
    : [...selected.value, id]
}

const forward = () => {
  if (!selected.value.length) return
  emit('forward', [...selected.value])
}
</script>

<template>
  <Teleport to="body">
    <div
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 px-4"
      @click.self="emit('close')"
    >
      <div class="w-full max-w-[490px] rounded-[28px] bg-white px-7 py-7 shadow-2xl">
        <div class="flex items-start justify-between gap-4">
          <div>
            <h2 class="text-xl font-bold text-slate-900">Переслать сообщение</h2>
            <p class="pt-1 text-sm text-slate-700">
              Выберите чат, которому хотите переслать сообщения
            </p>
          </div>
          <button
            type="button"
            class="cursor-pointer p-1 transition-opacity hover:opacity-60"
            @click="emit('close')"
          >
            <img src="@/shared/assets/images/icons/cross.svg" alt="" class="size-4 opacity-40" />
          </button>
        </div>

        <div class="pt-6">
          <div class="relative">
            <img
              :src="searchIcon"
              alt=""
              class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2"
            />
            <input
              v-model="search"
              type="search"
              placeholder="Поиск по чатам и контактам"
              class="h-12 w-full rounded-full border border-blue-200 bg-[#F4F7FB] pl-10 pr-4 text-sm outline-none placeholder:text-slate-400 focus:border-btn-from"
            />
          </div>
        </div>

        <div class="flex max-h-[410px] flex-col gap-3 overflow-y-auto pt-6">
          <label
            v-for="chat in filteredChats"
            :key="chat.id"
            class="flex cursor-pointer items-center gap-3 rounded-2xl border border-blue-200/70 bg-[#F5F8FE] px-4 py-3.5 transition-colors hover:bg-[#EEF4FD]"
          >
            <div
              class="flex size-11 shrink-0 items-center justify-center rounded-full bg-btn-from text-base font-semibold text-white"
            >
              {{ chat.name[0] }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate text-base font-semibold text-slate-900">{{ chat.name }}</p>
              <p v-if="chat.username" class="truncate text-sm text-slate-400">
                @{{ chat.username }}
              </p>
            </div>
            <input
              type="checkbox"
              class="size-5 shrink-0 cursor-pointer rounded-md accent-btn-from"
              :checked="selected.includes(chat.id)"
              @change="toggleChat(chat.id)"
            />
          </label>
        </div>

        <div class="pt-6">
          <button
            type="button"
            class="h-12 w-full rounded-full bg-linear-to-r from-btn-from to-btn-to text-base font-semibold text-white shadow-lg shadow-blue-500/25 transition hover:brightness-105 disabled:cursor-not-allowed"
            :disabled="!selected.length"
            @click="forward"
          >
            Переслать
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
