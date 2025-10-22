<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/admin/Layout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Copy, Printer, QrCode as QrCodeIcon, Check } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';

interface Props {
    form: {
        id: number;
        access_token: string;
        token_expires_at: string;
        created_at: string;
    };
    publicUrl: string;
}

const props = defineProps<Props>();

const copied = ref(false);

const copyToClipboard = async () => {
    try {
        await navigator.clipboard.writeText(props.publicUrl);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (error) {
        console.error('Failed to copy:', error);
    }
};

const printQrCode = () => {
    window.print();
};

const expiresIn = () => {
    const now = new Date();
    const expires = new Date(props.form.token_expires_at);
    const diff = expires.getTime() - now.getTime();
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    return `${days}j ${hours}h`;
};
