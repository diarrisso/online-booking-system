<script setup lang="ts">
import { computed, ref, watch  } from 'vue';


interface FamilyMember {
    id: number
    firstName: string
    lastName: string
    relation: string
    email?: string
}


const props = defineProps<{
    isAuthenticated: boolean
    userProfile?: {
        id: number
        firstName: string
        lastName: string
        email: string
        familyMembers: FamilyMember[]
    }
}>()



const emit = defineEmits<{
    (e: 'update:selected-members', ids: number[]): void
    (e: 'add-member', member: Omit<FamilyMember, 'id'>): void
    (e: 'submit-user', userId: number): void
    (e: 'user-selection-change', isSelected: boolean): void
    (e: 'submit-for-self', userId: number): void
    (e: 'submit-for-family', userId: number): void
}>()

const isLoggedIn = computed(() => props.isAuthenticated)
const selectedMembers = ref<number[]>([])

const showAddMemberForm = ref(false)
const newMember = ref({
    firstName: '',
    lastName: '',
    relation: 'Empty',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
})

const resetNewMember = () => ({
    firstName: '',
    lastName: '',
    relation: 'Empty',
    gendre: '',
    birthDate: '',
    email: '',
    phone: '',
    message: '',
})

const toggleMemberSelection = (memberId: number) => {
    const index = selectedMembers.value.indexOf(memberId)
    if (index === -1) {
        selectedMembers.value.push(memberId)
    } else {
        selectedMembers.value.splice(index, 1)
    }
    emit('update:selected-members', selectedMembers.value)
    const isMainUserSelected = props.userProfile && selectedMembers.value.includes(props.userProfile.id)
    updateParentOnSelection();
    emit('user-selection-change', isMainUserSelected);
}

const addNewMember = () => {
    if (
        !newMember.value.firstName ||
        !newMember.value.lastName ||
        !newMember.value.relation ||
        !newMember.value.gendre ||
        !newMember.value.birthDate
    ) {
        return
    }

    emit('add-member', {
        ...newMember.value,
        relation: newMember.value.relation || 'children',
    })

    newMember.value = resetNewMember()
    showAddMemberForm.value = false
}

const submitUserData = () => {
    if (props.userProfile && props.userProfile.id) {
        emit('submit-user', props.userProfile.id)
        emit('user-selection-change', true);
    } else {
        console.error("ID not here");
    }
}

const submitForFamily = () => {
    if (!props.userProfile) {
        emit('submit-for-family', selectedMembers.value);
    } else {
        console.error("something wrongs here !");
    }
};


const updateParentOnSelection = () => {
    const isUserSelected = selectedMembers.value.includes(props.userProfile?.id || 0);
    emit('user-selection-change', isUserSelected);
    const isCurrentUserSelected = selectedMembers.value.includes(props.userProfile?.id || 0);
    emit('user-selection-change', isCurrentUserSelected);
}

watch(selectedMembers, () => {
    updateParentOnSelection();
});
</script>

<template>
    <div class="space-y-6">
        <div v-if="isLoggedIn && userProfile">
            <p class="text-lg font-medium my-4">Für Sich selbst buchen?</p>
            <form>
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        :id="'user-' + userProfile.id"
                        :value="userProfile.id"
                        v-model="selectedMembers"
                        @change="updateParentOnSelection"
                        class="h-5 w-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500 mr-3"
                    >
                    <label :for="'user-' + userProfile.id" class="flex-grow">
                        <span class="block font-medium">{{ userProfile.firstName }} {{ userProfile.lastName }}</span>
                        <span class="block text-sm text-gray-500">{{ userProfile.email }}</span>
                    </label>
                </div>

                <div class="flex justify-between">
                    <button
                        @click="submitUserData"
                        class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition hidden"
                        v-if="isLoggedIn && userProfile && selectedMembers.includes(userProfile.id)"
                    >
                        Für mich selbst buchen
                    </button>

                    <button
                        @click="submitForFamily"
                        class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
                        v-if="isAuthenticated && selectedMembers.some(id => id !== userProfile?.id)"
                    >
                        Für Familienmitglied buchen
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
