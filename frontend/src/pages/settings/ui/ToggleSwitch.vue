<script setup lang="ts">
defineProps<{
  modelValue: boolean
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
}>()
</script>

<template>
  <button
    type="button"
    role="switch"
    :aria-checked="modelValue"
    class="relative h-5 w-9 shrink-0 cursor-pointer rounded-full transition-colors"
    :class="modelValue ? 'bg-btn-from' : 'bg-white/80'"
    @click="emit('update:modelValue', !modelValue)"
  >
    <span
      class="absolute left-0.5 top-0.5 size-4 rounded-full bg-white shadow-sm transition-transform"
      :class="modelValue ? 'translate-x-4' : ''"
    />
  </button>
</template>
