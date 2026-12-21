<script setup lang="ts">
import heartIcon from '@/shared/assets/images/icons/emoji/heart.svg'
import thumbupIcon from '@/shared/assets/images/icons/emoji/thumbup.svg'
import type { MessageReaction } from '../model/types'

defineProps<{
  reactions: MessageReaction[]
}>()
</script>

<template>
  <div class="flex flex-wrap gap-1.5">
    <div
      v-for="reaction in reactions"
      :key="reaction.type"
      class="flex h-7 items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 text-xs font-medium text-slate-700"
    >
      <img
        :src="reaction.type === 'heart' ? heartIcon : thumbupIcon"
        alt=""
        class="h-3.5 w-auto"
      />
      <span>{{ reaction.count }}</span>
    </div>
  </div>
</template>
