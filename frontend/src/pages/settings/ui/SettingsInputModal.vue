<script setup lang="ts">
import { ref } from 'vue'
import BaseModal from './BaseModal.vue'

withDefaults(
  defineProps<{
    title: string
    description: string
    placeholder: string
    confirmLabel: string
    inputType?: string
    wide?: boolean
  }>(),
  {
    inputType: 'text',
  },
)

const emit = defineEmits<{
  (e: 'cancel'): void
  (e: 'confirm', value: string): void
}>()

const value = ref('')
</script>

<template>
  <BaseModal
    :title="title"
    :description="description"
    :confirm-label="confirmLabel"
    :wide="wide"
    @cancel="emit('cancel')"
    @confirm="emit('confirm', value)"
  >
    <div class="pt-6">
      <input
        v-model="value"
        :type="inputType"
        :placeholder="placeholder"
        class="h-[52px] w-full rounded-full border border-blue-200/80 bg-linear-to-b from-[#F8FAFF] to-[#E9EFFB] px-4 text-base text-slate-900 outline-none placeholder:text-[#B6C3DC] focus:border-btn-from"
      />
    </div>
  </BaseModal>
</template>
