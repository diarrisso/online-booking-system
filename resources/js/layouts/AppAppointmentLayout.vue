<script setup lang="ts">
import AppAppointmentHeader from '@/components/appointment/AppAppointmentHeader.vue';
import NavFooterAppointment from '@/components/appointment/NavFooterAppointment.vue';
import { usePage } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { watch } from 'vue';

interface FlashMessage {
    type: string;
    title: string;
    message: string;
    data?: {
        reference?: string;
    };
}

interface PageProps {
    flash?: {
        toast?: FlashMessage;
    };
}

const page = usePage<PageProps>();
const toast = useToast();

const items = [
    { name: 'Impressum', href: '/Impressum' },
    { name: 'Datenschutz', href: '/Datenschutz' },
];

watch(
    () => page.props.flash?.toast,
    (newToast) => {
        if (newToast) {
            toast.add({
                severity: newToast.type,
                summary: newToast.title,
                detail: newToast.message + (newToast.data?.reference ? ` (Ref: ${newToast.data.reference})` : ''),
                life: 5000,
            });
        }
    },
    { immediate: true },
);
</script>

<template>
    <AppAppointmentHeader title="Online-Appointment-Management" help="HELP" />
    <Toast position="top-left" />
    <slot />
    <NavFooterAppointment :items="items" />
</template>
