<script setup lang="ts">
import { computed } from 'vue'
import replyIcon from '@/shared/assets/images/icons/message/reply.svg'
import forwardIcon from '@/shared/assets/images/icons/message/forward.svg'
import pinIcon from '@/shared/assets/images/icons/message/pin.svg'
import copyIcon from '@/shared/assets/images/icons/message/copy.svg'
import trashIcon from '@/shared/assets/images/icons/message/trash.svg'
import selectIcon from '@/shared/assets/images/icons/message/select.svg'

const props = defineProps<{
  x: number
  y: number
}>()

const emit = defineEmits<{
  (e: 'action', action: string): void
  (e: 'close'): void
}>()

const items = [
  { id: 'reply', label: 'Ответить', icon: replyIcon },
  { id: 'forward', label: 'Переслать', icon: forwardIcon },
  { id: 'pin', label: 'Закрепить', icon: pinIcon },
  { id: 'copy', label: 'Копировать текст', icon: copyIcon },
  { id: 'delete', label: 'Удалить', icon: trashIcon },
  { id: 'select', label: 'Выделить', icon: selectIcon },
]

const position = computed(() => ({
  left: `${Math.min(props.x, window.innerWidth - 222)}px`,
  top: `${Math.min(props.y, window.innerHeight - 288)}px`,
}))
</script>

<template>
  <Teleport to="body">
    <div class="fixed inset-0 z-40" @click="emit('close')" @contextmenu.prevent="emit('close')" />
    <div class="fixed z-50 w-[210px] rounded-[18px] bg-white p-2 shadow-2xl" :style="position">
      <button
        v-for="item in items"
        :key="item.id"
        type="button"
        class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-left text-base text-slate-900 transition-colors hover:bg-slate-50"
        @click="emit('action', item.id)"
      >
        <img :src="item.icon" alt="" class="h-5 w-auto shrink-0" />
        {{ item.label }}
      </button>
    </div>
  </Teleport>
</template>
