<script setup lang="ts">
import { computed, ref } from 'vue'
import searchIcon from '@/shared/assets/images/icons/search.svg'

interface Contact {
  id: number
  name: string
  username: string
  color: string
}

const contacts: Contact[] = [
  { id: 1, name: 'Семен', username: 'semen_01', color: '#1F2937' },
  { id: 2, name: 'Анастасия', username: 'anastasia', color: '#1D4ED8' },
  { id: 3, name: 'Дмитрий', username: 'dmitry_24', color: '#A38B4B' },
  { id: 4, name: 'Виктория', username: 'vika', color: '#8E2D8D' },
  { id: 5, name: 'Александр', username: 'alexander', color: '#4E8F6E' },
]

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'create', names: string[]): void
}>()

const search = ref('')
const selected = ref<number[]>([])

const filteredContacts = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (!query) return contacts
  return contacts.filter(
    (contact) =>
      contact.name.toLowerCase().includes(query) || contact.username.toLowerCase().includes(query),
  )
})

const toggleContact = (id: number) => {
  selected.value = selected.value.includes(id)
    ? selected.value.filter((contactId) => contactId !== id)
    : [...selected.value, id]
}

const createChat = () => {
  if (!selected.value.length) return
  const names = contacts
    .filter((contact) => selected.value.includes(contact.id))
    .map((contact) => contact.name)
  emit('create', names)
}
</script>

<template>
  <Teleport to="body">
    <div
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 px-4"
      @click.self="emit('close')"
    >
      <div
        class="flex max-h-[92vh] w-full max-w-[430px] flex-col rounded-[24px] bg-white px-5 pb-8 pt-6 shadow-2xl"
      >
        <div class="flex items-start justify-between gap-4">
          <h2 class="text-2xl font-bold text-slate-900">Новый чат</h2>
          <button
            type="button"
            class="flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#C5D5F6] transition-colors hover:bg-[#B4C7EF]"
            @click="emit('close')"
          >
            <img
              src="@/shared/assets/images/icons/cross.svg"
              alt=""
              class="size-3.5 brightness-0 invert"
            />
          </button>
        </div>

        <p class="pt-3 text-sm text-slate-600">
          Выберите пользователей с которыми хотите начать общение
        </p>

        <div class="pt-4">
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
              class="h-10 w-full rounded-full border border-input-stroke bg-linear-to-b from-input-from to-input-to pl-10 pr-4 text-sm outline-none placeholder:text-placeholder focus:border-btn-from"
            />
          </div>
        </div>

        <div class="flex flex-1 flex-col gap-2 overflow-y-auto pt-4">
          <label
            v-for="contact in filteredContacts"
            :key="contact.id"
            class="flex cursor-pointer items-center gap-3 rounded-2xl px-1 py-2.5 transition-colors hover:bg-slate-50"
          >
            <div
              class="flex size-11 shrink-0 items-center justify-center rounded-full text-base font-semibold text-white"
              :style="{ backgroundColor: contact.color }"
            >
              {{ contact.name[0] }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate text-base font-semibold text-slate-900">{{ contact.name }}</p>
              <p class="truncate text-sm text-slate-400">@{{ contact.username }}</p>
            </div>
            <input
              type="checkbox"
              class="peer sr-only"
              :checked="selected.includes(contact.id)"
              @change="toggleContact(contact.id)"
            />
            <span
              class="flex size-5 shrink-0 items-center justify-center rounded-md border border-blue-200 bg-white peer-checked:border-btn-from peer-checked:bg-btn-from"
            >
              <span
                class="h-2.5 w-1.5 rotate-45 border-b-2 border-r-2 border-white"
                :class="selected.includes(contact.id) ? 'block' : 'hidden'"
              />
            </span>
          </label>
        </div>

        <div class="flex justify-center pt-6">
          <button
            type="button"
            class="h-11 w-full max-w-[270px] rounded-full text-base font-semibold text-white transition"
            :class="
              selected.length
                ? 'cursor-pointer bg-linear-to-r from-btn-from to-btn-to hover:brightness-105'
                : 'cursor-not-allowed bg-[#8795B0]'
            "
            :disabled="!selected.length"
            @click="createChat"
          >
            Создать
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
