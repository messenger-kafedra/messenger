<script setup lang="ts">
import { computed, ref } from 'vue'

interface SelectOption {
  value: string
  label: string
}

const props = defineProps<{
  modelValue: string
  options: SelectOption[]
  placeholder: string
  showDot?: boolean
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
}>()

const isOpen = ref(false)

const selectedLabel = computed(
  () =>
    props.options.find((option) => option.value === props.modelValue)?.label ?? props.placeholder,
)

const select = (value: string) => {
  emit('update:modelValue', value)
  isOpen.value = false
}
</script>

<template>
  <div class="relative">
    <button
      type="button"
      class="flex h-[60px] w-full cursor-pointer items-center justify-between gap-3 rounded-[30px] border border-input-stroke bg-linear-to-b from-input-from to-input-to px-6 text-left text-sm outline-none transition-colors focus:border-btn-from"
      :class="modelValue ? 'text-slate-900' : 'text-placeholder'"
      @click="isOpen = !isOpen"
    >
      <span class="flex min-w-0 items-center gap-2">
        <span v-if="showDot" class="size-1.5 shrink-0 rounded-full bg-online" />
        <span class="truncate">{{ selectedLabel }}</span>
      </span>
      <img src="@/shared/assets/images/icons/chevron.svg" alt="" class="shrink-0" />
    </button>

    <div v-if="isOpen" class="fixed inset-0 z-10" @click="isOpen = false" />

    <div
      v-if="isOpen"
      class="absolute left-0 right-0 top-[calc(100%+8px)] z-20 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg"
    >
      <button
        v-for="option in options"
        :key="option.value"
        type="button"
        class="block w-full cursor-pointer rounded-xl px-4 py-2.5 text-left text-base text-slate-900 transition-colors hover:bg-slate-50"
        @click="select(option.value)"
      >
        {{ option.label }}
      </button>
    </div>
  </div>
</template>
