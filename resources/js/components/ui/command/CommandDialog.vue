<script setup lang="ts">
import { computed, type HTMLAttributes } from 'vue'
import {
  Dialog,
  DialogContent,
} from '@/components/ui/dialog'
import { Command } from './index'
import { cn } from '@/lib/utils'

interface Props {
  open?: boolean
  class?: HTMLAttributes['class']
}

const props = withDefaults(defineProps<Props>(), {
  open: false,
})

const emit = defineEmits<{
  'update:open': [value: boolean]
}>()

const openModel = computed({
  get: () => props.open,
  set: (value) => emit('update:open', value),
})
</script>

<template>
  <Dialog v-model:open="openModel">
    <DialogContent class="overflow-hidden p-0 shadow-lg">
      <Command
        :class="cn('rounded-lg border shadow-md', props.class)"
      >
        <slot />
      </Command>
    </DialogContent>
  </Dialog>
</template>
