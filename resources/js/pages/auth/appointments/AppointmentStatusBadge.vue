<script setup lang="ts">
defineProps<{
    status: string;
}>();

const statusConfig = {
    pending: {
        label: 'Ausstehend',
        bgColor: 'bg-yellow-100',
        textColor: 'text-yellow-800',
        borderColor: 'border-yellow-200',
    },
    confirmed: {
        label: 'Bestätigt',
        bgColor: 'bg-green-100',
        textColor: 'text-green-800',
        borderColor: 'border-green-200',
    },
    completed: {
        label: 'Abgeschlossen',
        bgColor: 'bg-blue-100',
        textColor: 'text-blue-800',
        borderColor: 'border-blue-200',
    },
    cancelled: {
        label: 'Storniert',
        bgColor: 'bg-red-100',
        textColor: 'text-red-800',
        borderColor: 'border-red-200',
    },
};

const getStatusConfig = (status: string) => {
    return (
        statusConfig[status] || {
            label: status,
            bgColor: 'bg-gray-100',
            textColor: 'text-gray-800',
            borderColor: 'border-gray-200',
        }
    );
};
</script>

<template>
    <span
        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium"
        :class="[getStatusConfig(status).bgColor, getStatusConfig(status).textColor, getStatusConfig(status).borderColor]"
    >
        {{ getStatusConfig(status).label }}
    </span>
</template>
