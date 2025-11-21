<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { CommandDialog, CommandEmpty, CommandGroup, CommandInput, CommandItem, CommandList } from '@/components/ui/command';
import { useTranslation } from '@/composables/features/useI18n';
import { router } from '@inertiajs/vue3';
import { Calendar, Phone, Search, User } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const { t } = useTranslation();

interface Patient {
    id: number;
    user: {
        first_name: string;
        last_name: string;
        email: string;
        phone?: string;
    };
    date_of_birth?: string;
    social_security_number?: string;
    blood_type?: string;
}

const open = ref(false);
const searchQuery = ref('');
const patients = ref<Patient[]>([]);
const isSearching = ref(false);

// Keyboard shortcut (Cmd/Ctrl + K)
const handleKeydown = (e: KeyboardEvent) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        open.value = !open.value;
    }
};

// Add keyboard listener
if (typeof window !== 'undefined') {
    window.addEventListener('keydown', handleKeydown);
}

// Debounced search function
let searchTimeout: ReturnType<typeof setTimeout>;

const performSearch = async (query: string) => {
    if (!query || query.length < 2) {
        patients.value = [];
        return;
    }

    isSearching.value = true;

    try {
        const response = await fetch(`/api/patients/search?q=${encodeURIComponent(query)}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (response.ok) {
            const data = await response.json();
            patients.value = data.patients || [];
        }
    } catch (error) {
        console.error('Search error:', error);
    } finally {
        isSearching.value = false;
    }
};

watch(searchQuery, (newValue) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch(newValue);
    }, 300);
});

const selectPatient = (patient: Patient) => {
    open.value = false;
    router.visit(`/admin/patients/${patient.id}`);
};

const formatAge = (dateOfBirth: string | undefined) => {
    if (!dateOfBirth) return '';
    const today = new Date();
    const birth = new Date(dateOfBirth);
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    return t('ui.patient_search.years_old', { age });
};
</script>

<template>
    <div>
        <!-- Search Trigger Button -->
        <button
            @click="open = true"
            class="inline-flex items-center gap-2 rounded-lg border border-input px-4 py-2 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
        >
            <Search class="h-4 w-4" />
            <span class="hidden sm:inline">{{ t('ui.patient_search.search_patient') }}</span>
            <kbd
                class="pointer-events-none hidden h-5 select-none items-center gap-1 rounded border bg-muted px-1.5 font-mono text-[10px] font-medium opacity-100 sm:inline"
            >
                <span class="text-xs">⌘</span>K
            </kbd>
        </button>

        <!-- Search Dialog -->
        <CommandDialog v-model:open="open">
            <CommandInput v-model="searchQuery" :placeholder="t('ui.patient_search.placeholder')" />
            <CommandList>
                <CommandEmpty>
                    {{ isSearching ? t('ui.patient_search.searching') : t('ui.patient_search.no_patient_found') }}
                </CommandEmpty>

                <CommandGroup v-if="patients.length > 0" :heading="t('ui.patient_search.patients')">
                    <CommandItem
                        v-for="patient in patients"
                        :key="patient.id"
                        :value="patient.id.toString()"
                        @select="selectPatient(patient)"
                        class="cursor-pointer"
                    >
                        <div class="flex w-full items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10">
                                <User class="h-5 w-5 text-primary" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex items-center gap-2">
                                    <p class="font-semibold">{{ patient.user.first_name }} {{ patient.user.last_name }}</p>
                                    <Badge v-if="patient.blood_type" variant="outline" class="text-xs">
                                        {{ patient.blood_type }}
                                    </Badge>
                                </div>

                                <div class="flex items-center gap-4 text-xs text-muted-foreground">
                                    <span v-if="patient.user.phone" class="flex items-center gap-1">
                                        <Phone class="h-3 w-3" />
                                        {{ patient.user.phone }}
                                    </span>
                                    <span v-if="patient.date_of_birth" class="flex items-center gap-1">
                                        <Calendar class="h-3 w-3" />
                                        {{ formatAge(patient.date_of_birth) }}
                                    </span>
                                    <span v-if="patient.social_security_number" class="text-xs"> N° {{ patient.social_security_number }} </span>
                                </div>
                            </div>

                            <div class="text-xs text-muted-foreground">#{{ patient.id }}</div>
                        </div>
                    </CommandItem>
                </CommandGroup>
            </CommandList>
        </CommandDialog>
    </div>
</template>
