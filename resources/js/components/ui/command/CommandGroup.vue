<script setup lang="ts">
import { ComboboxGroup, type ComboboxGroupProps } from 'radix-vue'
import { cn } from '@/lib/utils'

const props = defineProps<ComboboxGroupProps & { class?: string, heading?: string }>()
</script>

<template>
  <ComboboxGroup
    v-bind="props"
    :class="cn('overflow-hidden p-1 text-foreground', props.class)"
  >
    <div
      v-if="heading"
      class="px-2 py-1.5 text-xs font-medium text-muted-foreground"
    >
      {{ heading }}
    </div>
    <slot />
  </ComboboxGroup>
</template>
