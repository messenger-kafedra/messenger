<script setup lang="ts">
import type { Message } from '../model/types'
import MessageReactions from './MessageReactions.vue'

const props = defineProps<{
  message: Message
}>()

const emit = defineEmits<{
  (e: 'menu', payload: { message: Message; x: number; y: number }): void
}>()

const openMenu = (event: MouseEvent) => {
  emit('menu', { message: props.message, x: event.clientX, y: event.clientY })
}
</script>

<template>
  <div
    class="group flex"
    :class="message.isOwn ? 'justify-end' : 'justify-start'"
    @contextmenu.prevent="openMenu"
  >
    <div
      class="relative flex max-w-[70%] flex-col gap-1.5"
      :class="message.isOwn ? 'items-end' : 'items-start'"
    >
      <div
        class="max-w-full rounded-2xl px-3.5 py-2.5 text-sm shadow-sm"
        :class="message.isOwn ? 'bg-linear-to-r from-btn-from to-btn-to' : 'bg-white'"
      >
        <div v-if="message.replyTo" class="pb-2">
          <div class="rounded-xl px-3 py-2" :class="message.isOwn ? 'bg-white/20' : 'bg-slate-100'">
            <p
              class="text-xs font-semibold"
              :class="message.isOwn ? 'text-white' : 'text-btn-from'"
            >
              {{ message.replyTo.author }}
            </p>
            <p
              class="truncate pt-0.5 text-xs"
              :class="message.isOwn ? 'text-white/70' : 'text-slate-500'"
            >
              {{ message.replyTo.text }}
            </p>
          </div>
        </div>

        <img
          v-if="message.imageUrl"
          :src="message.imageUrl"
          alt=""
          class="w-[390px] max-w-full rounded-xl object-cover"
        />

        <p
          v-if="message.text"
          class="whitespace-pre-line wrap-break-word"
          :class="[message.isOwn ? 'text-white' : 'text-slate-900', message.imageUrl ? 'pt-2' : '']"
        >
          {{ message.text }}
        </p>

        <div class="flex items-center justify-end gap-1.5 pt-1">
          <p class="text-[11px]" :class="message.isOwn ? 'text-white/70' : 'text-slate-400'">
            {{ message.time }}
          </p>
          <img
            v-if="message.isRead"
            src="@/shared/assets/images/icons/checks.svg"
            alt=""
            class="h-3 w-auto"
            :class="message.isOwn ? 'brightness-0 invert' : ''"
          />
        </div>
      </div>

      <button
        type="button"
        class="absolute top-0 flex size-6 cursor-pointer items-center justify-center rounded-full bg-white opacity-0 shadow transition-opacity group-hover:opacity-100"
        :class="message.isOwn ? 'right-[calc(100%+6px)]' : 'left-[calc(100%+6px)]'"
        @click="openMenu"
      >
        <img src="@/shared/assets/images/icons/dots.svg" alt="" class="h-3 w-auto" />
      </button>

      <MessageReactions v-if="message.reactions?.length" :reactions="message.reactions" />
    </div>
  </div>
</template>
