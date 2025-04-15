import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export const useUser = () => {
const user = computed(() => usePage().props.auth?.user || null);
return { user };
};
