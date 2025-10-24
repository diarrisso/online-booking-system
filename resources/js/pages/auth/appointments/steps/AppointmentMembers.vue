<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { computed, ref, watch } from 'vue';

interface FamilyMember {
    id: number;
    firstName: string;
    lastName: string;
    relation: string;
    email?: string;
}

const props = defineProps<{
    isAuthenticated: boolean;
    userProfile?: {
        id: number;
        name: string;
        email: string;
        familyMembers: FamilyMember[];
    };
}>();

// Ajoutez l'emit dans la liste des émetteurs d'événements
const emit = defineEmits<{
    (e: 'update:isUserSelected', value: boolean): void;
    (e: 'update:selected-members', ids: number[]): void;
    (e: 'add-member', member: Omit<FamilyMember, 'id'>): void;
    (e: 'submit-user', userId: number): void;
    (e: 'user-selection-change', value: boolean): void;
    (e: 'submit-for-self', userId: number): void;
    (e: 'submit-for-family', userId: number): void;
}>();

const isLoggedIn = computed(() => props.isAuthenticated);
const isCurrentUserSelected = ref(false);
const selectedMembers = ref<number[]>([]);
const isLoading = ref(false);
const showAddMemberForm = ref(false);
const newMember = ref({
    firstName: '',
    lastName: '',
    relation: 'Empty',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});

const resetNewMember = () => ({
    firstName: '',
    lastName: '',
    relation: 'Empty',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
});

const submitUserData = () => {
    if (props.userProfile && props.userProfile.id) {
        isLoading.value = true;
        try {
            emit('submit-for-self', props?.userProfile.id);
            emit('user-selection-change', true);
            isCurrentUserSelected.value = true;
        } catch (error) {
            console.error(' error !!!!:', error);
        } finally {
            isLoading.value = false;
        }
    } else {
        console.error('ID not here' + props.userProfile.id);
    }
};

const submitForFamily = () => {
    if (!props.userProfile) {
        isLoading.value = true;
        try {
            emit('submit-for-family', selectedMembers.value);
        } catch (error) {
            console.error('Erreur lors de la soumission:', error);
        } finally {
            isLoading.value = false;
        }
    } else {
        console.error('something wrongs here !');
    }
};

const updateParentOnSelection = () => {
    emit('user-selection-change', isCurrentUserSelected.value);
};

// Modifiez le watcher existant pour émettre la nouvelle valeur
watch(isCurrentUserSelected, (newValue) => {
    console.log('isUserSelected changed to:', newValue);
    emit('update:isUserSelected', newValue);
});

const hasFamilyMembersSelected = computed(() => selectedMembers.value.some((id) => id !== props.userProfile.value?.id));

const userProfile = computed(() => props.userProfile || authData.value.userProfile);
</script>

<template>
    <div class="space-y-6">
        <div v-if="isLoggedIn && userProfile">
            <div class="mb-6">
                <h3 class="mb-2 text-lg font-semibold text-foreground dark:text-foreground">Für wen ist der Termin?</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Wählen Sie aus, für wen Sie den Termin buchen möchten</p>
            </div>

            <form @submit.prevent>
                <!-- User Card -->
                <div
                    class="cursor-pointer rounded-lg border-2 transition-all hover:border-primary/50"
                    :class="{
                        'border-primary bg-primary/5 dark:bg-primary/10': isCurrentUserSelected,
                        'border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800': !isCurrentUserSelected,
                    }"
                >
                    <label :for="'user-' + userProfile.id" class="flex cursor-pointer items-start gap-4 p-6">
                        <!-- Checkbox -->
                        <input
                            type="checkbox"
                            :id="'user-' + userProfile.id"
                            :value="userProfile.id"
                            v-model="isCurrentUserSelected"
                            @change="updateParentOnSelection"
                            :aria-label="'Termin für ' + userProfile.name + ' buchen'"
                            class="mt-1 h-5 w-5 rounded border-gray-300 text-primary focus:ring-primary focus:ring-offset-0 dark:border-gray-600"
                        />

                        <!-- User Info -->
                        <div class="flex-1">
                            <div class="mb-2 flex items-center gap-3">
                                <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-primary/10 dark:bg-primary/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block font-semibold text-foreground dark:text-foreground">{{ userProfile.name }}</span>
                                    <span class="block text-sm text-gray-600 dark:text-gray-400">{{ userProfile.email }}</span>
                                </div>
                            </div>

                            <div v-if="isCurrentUserSelected" class="mt-3 border-t border-gray-200 pt-3 dark:border-gray-700">
                                <div class="flex items-center gap-2 text-sm text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span class="font-medium">Für eigenen Termin ausgewählt</span>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                <!-- Action Button -->
                <div class="mt-6 flex justify-end">
                    <Button
                        @click.prevent="submitUserData"
                        :disabled="isLoading || !isCurrentUserSelected"
                        class="w-full min-w-[200px] sm:w-auto"
                        v-if="isLoggedIn && userProfile"
                    >
                        <span v-if="isLoading" class="flex items-center gap-2">
                            <div class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-solid border-white border-r-transparent"></div>
                            Wird verarbeitet...
                        </span>
                        <span v-else class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Termin für mich selbst buchen
                        </span>
                    </Button>
                </div>
            </form>

            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="bg-background px-4 text-gray-500 dark:bg-background dark:text-gray-400">oder</span>
                </div>
            </div>
        </div>
    </div>
</template>
