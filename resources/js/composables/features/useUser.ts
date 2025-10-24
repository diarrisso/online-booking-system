import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export const useUser = () => {
    const user = computed(() => usePage().props.auth?.user || null);
    return { user };
};
