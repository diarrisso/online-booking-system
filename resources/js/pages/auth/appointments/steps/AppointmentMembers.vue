<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';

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
            <p class="my-4 text-lg font-medium">Für Sich selbst buchen?</p>
            <form @submit.prevent>
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        :id="'user-' + userProfile.id"
                        :value="userProfile.id"
                        v-model="isCurrentUserSelected"
                        @change="updateParentOnSelection"
                        :aria-label="'selected ' + userProfile.id"
                        class="mr-3 h-5 w-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500"
                    />
                    <label :for="'user-' + userProfile.id" class="flex-grow">
                        <span class="block font-medium">{{ userProfile.name }}</span>
                        <span class="block text-sm text-gray-500">{{ userProfile.email }}</span>
                    </label>
                </div>

                <div class="mt-10 flex justify-between">
                    <Button
                        @click.prevent="submitUserData"
                        :disabled="isLoading"
                        class="mt-4 rounded px-4 py-2 text-white transition hover:bg-blue-600"
                        v-if="isLoggedIn && userProfile && isCurrentUserSelected"
                    >
                        {{ isLoading ? 'processing...' : 'Für mich selbst buchen' }}
                    </Button>

                    <Button
                        @click="submitForFamily"
                        class="mt-4 rounded px-4 py-2 text-white transition hover:bg-blue-600"
                        v-if="isAuthenticated && selectedMembers.some((id) => id !== userProfile?.id)"
                    >
                        Für Familienmitglied buchen
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>
