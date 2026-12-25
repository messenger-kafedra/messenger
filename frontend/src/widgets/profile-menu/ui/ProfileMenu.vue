<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/features/auth'
import profileIcon from '@/shared/assets/images/icons/menu/profile.svg'
import settingsIcon from '@/shared/assets/images/icons/menu/settings.svg'
import themeIcon from '@/shared/assets/images/icons/menu/theme.svg'
import logoutIcon from '@/shared/assets/images/icons/menu/logout.svg'

const router = useRouter()
const auth = useAuthStore()

const isOpen = ref(false)

const displayName = computed(() => auth.user?.name ?? 'Профиль')
const initials = computed(() => {
  const value = displayName.value
    .split(' ')
    .map((part) => part[0])
    .join('')
    .slice(0, 2)
    .toUpperCase()
  return value || 'П'
})

const items = [
  { id: 'profile', label: 'Мой профиль', icon: profileIcon },
  { id: 'settings', label: 'Настройки', icon: settingsIcon },
  { id: 'theme', label: 'Светлая/темная тема', icon: themeIcon },
  { id: 'logout', label: 'Выйти', icon: logoutIcon },
]

const onSelect = async (id: string) => {
  isOpen.value = false
  if (id === 'logout') {
    await auth.logout()
    await router.push('/login')
    return
  }
  if (id === 'profile' || id === 'settings') router.push('/settings')
}
</script>

<template>
  <div class="relative">
    <button type="button" class="flex cursor-pointer items-center gap-3" @click="isOpen = !isOpen">
      <p class="text-sm font-medium text-slate-700">Мой профиль</p>
      <div
        class="relative flex size-9 items-center justify-center rounded-full bg-btn-from text-xs font-bold text-white"
      >
        {{ initials }}
        <div class="absolute bottom-0 right-0 size-2.5 rounded-full bg-online" />
      </div>
    </button>

    <div v-if="isOpen" class="fixed inset-0 z-20" @click="isOpen = false" />

    <div
      v-if="isOpen"
      class="absolute right-0 top-[calc(100%+12px)] z-30 w-[345px] overflow-hidden rounded-2xl bg-white shadow-2xl"
    >
      <div class="flex items-center justify-between gap-4 bg-[#E8EEFA] px-5 py-6">
        <p class="text-xl font-bold text-slate-900">{{ displayName }}</p>
        <div
          class="flex size-11 shrink-0 items-center justify-center rounded-full bg-[#1E293B] text-lg font-bold text-white"
        >
          {{ initials }}
        </div>
      </div>

      <div class="flex flex-col gap-1 p-3">
        <button
          v-for="item in items"
          :key="item.id"
          type="button"
          class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-3 text-left text-base font-semibold text-slate-900 transition-colors hover:bg-slate-50"
          @click="onSelect(item.id)"
        >
          <img :src="item.icon" alt="" class="h-6 w-auto shrink-0" />
          {{ item.label }}
        </button>
      </div>
    </div>
  </div>
</template>
