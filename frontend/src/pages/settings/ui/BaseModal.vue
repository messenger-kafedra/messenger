<script setup lang="ts">
defineProps<{
  title: string
  description?: string
  confirmLabel: string
  danger?: boolean
  wide?: boolean
}>()

const emit = defineEmits<{
  (e: 'cancel'): void
  (e: 'confirm'): void
}>()
</script>

<template>
  <Teleport to="body">
    <div
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/30 px-4"
      @click.self="emit('cancel')"
    >
      <div
        class="w-full rounded-[20px] bg-[#F1F8FF] px-11 py-9 shadow-2xl"
        :class="wide ? 'max-w-[680px]' : 'max-w-[620px]'"
      >
        <h2 class="text-[28px] font-bold leading-tight text-slate-900">{{ title }}</h2>
        <p v-if="description" class="pt-4 text-lg leading-snug text-slate-600">
          {{ description }}
        </p>

        <slot />

        <div class="flex items-center justify-between gap-6 pt-8">
          <button
            type="button"
            class="cursor-pointer text-base font-semibold text-slate-900 transition-opacity hover:opacity-70"
            @click="emit('cancel')"
          >
            Отмена
          </button>
          <button
            type="button"
            class="h-12 min-w-[250px] cursor-pointer rounded-full px-6 text-base font-semibold text-white transition hover:brightness-105"
            :class="
              danger
                ? 'bg-[#FF5B5B] shadow-lg shadow-red-500/25'
                : 'bg-linear-to-r from-btn-from to-btn-to shadow-lg shadow-blue-500/25'
            "
            @click="emit('confirm')"
          >
            {{ confirmLabel }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
