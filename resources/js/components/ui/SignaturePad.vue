<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Eraser, Pen } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const props = defineProps<{
    modelValue?: string;
    width?: number;
    height?: number;
    disabled?: boolean;
}>();

const canvas = ref<HTMLCanvasElement | null>(null);
const isDrawing = ref(false);
const hasSignature = ref(false);

let ctx: CanvasRenderingContext2D | null = null;

onMounted(() => {
    if (canvas.value) {
        ctx = canvas.value.getContext('2d');
        if (ctx) {
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            // Set white background
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, canvas.value.width, canvas.value.height);
        }
    }
});

const getPosition = (e: MouseEvent | TouchEvent) => {
    if (!canvas.value) return { x: 0, y: 0 };

    const rect = canvas.value.getBoundingClientRect();
    const scaleX = canvas.value.width / rect.width;
    const scaleY = canvas.value.height / rect.height;

    if ('touches' in e) {
        return {
            x: (e.touches[0].clientX - rect.left) * scaleX,
            y: (e.touches[0].clientY - rect.top) * scaleY,
        };
    }

    return {
        x: (e.clientX - rect.left) * scaleX,
        y: (e.clientY - rect.top) * scaleY,
    };
};

const startDrawing = (e: MouseEvent | TouchEvent) => {
    if (props.disabled || !ctx) return;
    e.preventDefault();

    isDrawing.value = true;
    const pos = getPosition(e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
};

const draw = (e: MouseEvent | TouchEvent) => {
    if (!isDrawing.value || props.disabled || !ctx) return;
    e.preventDefault();

    const pos = getPosition(e);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
    hasSignature.value = true;
};

const stopDrawing = () => {
    if (!isDrawing.value) return;
    isDrawing.value = false;
    saveSignature();
};

const saveSignature = () => {
    if (!canvas.value) return;
    const dataUrl = canvas.value.toDataURL('image/png');
    emit('update:modelValue', dataUrl);
};

const clear = () => {
    if (!ctx || !canvas.value) return;
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, canvas.value.width, canvas.value.height);
    hasSignature.value = false;
    emit('update:modelValue', '');
};

// Cleanup
onUnmounted(() => {
    ctx = null;
});
</script>

<template>
    <div class="space-y-2">
        <div class="relative rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 bg-white">
            <canvas
                ref="canvas"
                :width="width || 400"
                :height="height || 200"
                class="w-full cursor-crosshair touch-none"
                :class="{ 'opacity-50 cursor-not-allowed': disabled }"
                @mousedown="startDrawing"
                @mousemove="draw"
                @mouseup="stopDrawing"
                @mouseleave="stopDrawing"
                @touchstart="startDrawing"
                @touchmove="draw"
                @touchend="stopDrawing"
            />
            <div
                v-if="!hasSignature && !disabled"
                class="absolute inset-0 flex items-center justify-center pointer-events-none"
            >
                <div class="flex items-center gap-2 text-gray-400">
                    <Pen class="h-5 w-5" />
                    <span>Signez ici</span>
                </div>
            </div>
        </div>
        <div class="flex justify-end">
            <Button
                type="button"
                variant="outline"
                size="sm"
                @click="clear"
                :disabled="disabled || !hasSignature"
            >
                <Eraser class="mr-2 h-4 w-4" />
                Effacer
            </Button>
        </div>
    </div>
</template>
