<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { Search, User, Phone, Calendar } from 'lucide-vue-next'
import {
    CommandDialog,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command'
import { Badge } from '@/components/ui/badge'

interface Patient {
    id: number
    user: {
        first_name: string
        last_name: string
        email: string
        phone?: string
    }
    date_of_birth?: string
    social_security_number?: string
    blood_type?: string
}

const open = ref(false)
const searchQuery = ref('')
const patients = ref<Patient[]>([])
const isSearching = ref(false)

// Keyboard shortcut (Cmd/Ctrl + K)
const handleKeydown = (e: KeyboardEvent) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault()
        open.value = !open.value
    }
}

// Add keyboard listener
if (typeof window !== 'undefined') {
    window.addEventListener('keydown', handleKeydown)
}

// Debounced search function
let searchTimeout: ReturnType<typeof setTimeout>

const performSearch = async (query: string) => {
    if (!query || query.length < 2) {
        patients.value = []
        return
    }

    isSearching.value = true

    try {
        const response = await fetch(`/api/patients/search?q=${encodeURIComponent(query)}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })

        if (response.ok) {
            const data = await response.json()
            patients.value = data.patients || []
        }
    } catch (error) {
        console.error('Search error:', error)
    } finally {
        isSearching.value = false
    }
}

watch(searchQuery, (newValue) => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        performSearch(newValue)
    }, 300)
})

const selectPatient = (patient: Patient) => {
    open.value = false
    router.visit(`/admin/patients/${patient.id}`)
}

const formatAge = (dateOfBirth: string | undefined) => {
    if (!dateOfBirth) return ''
    const today = new Date()
    const birth = new Date(dateOfBirth)
    let age = today.getFullYear() - birth.getFullYear()
    const monthDiff = today.getMonth() - birth.getMonth()
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--
    }
    return `${age} ans`
}
</script>

<template>
    <div>
        <!-- Search Trigger Button -->
        <button
            @click="open = true"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm text-muted-foreground border border-input rounded-lg hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <Search class="h-4 w-4" />
            <span class="hidden sm:inline">Rechercher un patient...</span>
            <kbd class="hidden sm:inline pointer-events-none h-5 select-none items-center gap-1 rounded border bg-muted px-1.5 font-mono text-[10px] font-medium opacity-100">
                <span class="text-xs">⌘</span>K
            </kbd>
        </button>

        <!-- Search Dialog -->
        <CommandDialog v-model:open="open">
            <CommandInput
                v-model="searchQuery"
                placeholder="Rechercher par nom, téléphone, N° sécu..."
            />
            <CommandList>
                <CommandEmpty>
                    {{ isSearching ? 'Recherche en cours...' : 'Aucun patient trouvé' }}
                </CommandEmpty>

                <CommandGroup v-if="patients.length > 0" heading="Patients">
                    <CommandItem
                        v-for="patient in patients"
                        :key="patient.id"
                        :value="patient.id.toString()"
                        @select="selectPatient(patient)"
                        class="cursor-pointer"
                    >
                        <div class="flex items-center gap-3 w-full">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10">
                                <User class="h-5 w-5 text-primary" />
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-semibold">
                                        {{ patient.user.first_name }} {{ patient.user.last_name }}
                                    </p>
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
                                    <span v-if="patient.social_security_number" class="text-xs">
                                        N° {{ patient.social_security_number }}
                                    </span>
                                </div>
                            </div>

                            <div class="text-xs text-muted-foreground">
                                #{{ patient.id }}
                            </div>
                        </div>
                    </CommandItem>
                </CommandGroup>
            </CommandList>
        </CommandDialog>
    </div>
</template>
