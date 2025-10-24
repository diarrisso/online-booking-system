<script setup lang="ts">
import { useTranslation } from '@/composables/features/useI18n';
import PatientLayout from '@/layouts/patient/PatientLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { Calendar, Download, FileText, Lock, MessageSquare, Printer, Save, Trash2, Upload, User, Users, X } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const { t } = useTranslation();

// Props from controller
const props = defineProps<{
    patient: {
        first_name: string;
        last_name: string;
        email: string;
        phone: string;
        date_of_birth: string;
        gender: string;
        address: string;
        blood_type: string;
        allergies: string;
        chronic_diseases: string;
        primary_doctor: {
            name: string;
            specialization: string;
            phone: string;
        } | null;
    } | null;
    documents?: Array<{
        id: number;
        type: string;
        name: string;
        date: string;
        size: string;
        path: string;
    }>;
    appointments?: Array<{
        id: number;
        date: string;
        time: string;
        doctor: string;
        type: string;
        status: string;
    }>;
    messages?: Array<{
        id: number;
        from: string;
        subject: string;
        message: string;
        date: string;
        unread: boolean;
    }>;
    familyMembers?: Array<{
        id: number;
        name: string;
        relationship: string;
        dob: string;
        phone: string;
        age: number;
    }>;
    needsProfile?: boolean;
}>();

// Check URL hash to set initial active tab
const getInitialTab = () => {
    const hash = window.location.hash.substring(1);
    const validTabs = ['info', 'documents', 'appointments', 'messages', 'family'];
    return validTabs.includes(hash) ? hash : 'info';
};

const activeTab = ref(getInitialTab());

// Listen for hash changes
onMounted(() => {
    window.addEventListener('hashchange', () => {
        activeTab.value = getInitialTab();
    });
});

const tabs = [
    { id: 'info', name: t('ui.patient_profile.tabs.informations'), icon: User },
    { id: 'documents', name: t('ui.patient_profile.tabs.documents'), icon: FileText },
    { id: 'appointments', name: t('ui.patient_profile.tabs.appointments'), icon: Calendar },
    { id: 'messages', name: t('ui.patient_profile.tabs.messages'), icon: MessageSquare },
    { id: 'family', name: t('ui.patient_profile.tabs.family'), icon: Users },
];

// Form for patient profile - with null safety
const form = useForm({
    first_name: props.patient?.first_name || '',
    last_name: props.patient?.last_name || '',
    email: props.patient?.email || '',
    phone: props.patient?.phone || '',
    date_of_birth: props.patient?.date_of_birth || '',
    gender: props.patient?.gender || '',
    address: props.patient?.address || '',
    blood_type: props.patient?.blood_type || '',
    allergies: props.patient?.allergies || '',
});

// Password form
const passwordForm = useForm({
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
});

// File upload
const fileToUpload = ref<File | null>(null);
const documentType = ref('prescription');
const showUploadModal = ref(false);

// Message form
const messageForm = useForm({
    subject: '',
    message: '',
});

const showMessageModal = ref(false);

// Family member form
const familyForm = useForm({
    first_name: '',
    last_name: '',
    relationship: '',
    date_of_birth: '',
    phone: '',
    email: '',
    gender: '',
    blood_type: '',
    allergies: '',
});

const showFamilyModal = ref(false);

function handleFileUpload(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        fileToUpload.value = target.files[0];
        showUploadModal.value = true;
    }
}

function closeUploadModal() {
    showUploadModal.value = false;
    fileToUpload.value = null;
    documentType.value = 'prescription';
    const input = document.getElementById('fileUpload') as HTMLInputElement;
    if (input) input.value = '';
}

function validateFileUpload(): boolean {
    if (!fileToUpload.value) {
        alert(t('ui.patient_profile.validation.file_required'));
        return false;
    }

    const maxSize = 10 * 1024 * 1024; // 10MB
    if (fileToUpload.value.size > maxSize) {
        alert(t('ui.patient_profile.validation.file_max_size'));
        return false;
    }

    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!allowedTypes.includes(fileToUpload.value.type)) {
        alert(t('ui.patient_profile.validation.file_invalid_format'));
        return false;
    }

    return true;
}

function uploadDocument() {
    if (!validateFileUpload()) return;

    const formData = new FormData();
    formData.append('file', fileToUpload.value!);
    formData.append('document_type', documentType.value);

    router.post('/patient/documents', formData, {
        preserveScroll: true,
        onSuccess: () => {
            closeUploadModal();
        },
    });
}

function downloadDocument(doc: any) {
    window.location.href = `/patient/documents/${doc.id}/download`;
}

function printDocument(doc: any) {
    window.open(`/patient/documents/${doc.id}/download`, '_blank');
}

function deleteDocument(doc: any) {
    if (confirm(t('ui.patient_profile.documents.confirm_delete'))) {
        router.delete(`/patient/documents/${doc.id}`, {
            preserveScroll: true,
        });
    }
}

function cancelAppointment(apt: any) {
    if (confirm(t('ui.patient_profile.appointments.confirm_cancel'))) {
        router.post(
            `/patient/appointments/${apt.id}/cancel`,
            {},
            {
                preserveScroll: true,
            },
        );
    }
}

function openMessageModal() {
    showMessageModal.value = true;
}

function closeMessageModal() {
    showMessageModal.value = false;
    messageForm.reset();
}

function validateMessage(): boolean {
    if (!messageForm.subject || messageForm.subject.trim().length === 0) {
        alert(t('ui.patient_profile.validation.message_subject_required'));
        return false;
    }

    if (!messageForm.message || messageForm.message.trim().length === 0) {
        alert(t('ui.patient_profile.validation.message_content_required'));
        return false;
    }

    if (messageForm.message.length > 1000) {
        alert(t('ui.patient_profile.validation.message_max_length'));
        return false;
    }

    return true;
}

function sendMessageToDoctor() {
    if (!validateMessage()) return;

    messageForm.post('/patient/messages/send', {
        preserveScroll: true,
        onSuccess: () => {
            closeMessageModal();
        },
    });
}

function openFamilyModal() {
    showFamilyModal.value = true;
}

function closeFamilyModal() {
    showFamilyModal.value = false;
    familyForm.reset();
}

function validateFamilyMember(): boolean {
    if (!familyForm.first_name || !familyForm.last_name) {
        alert(t('ui.patient_profile.validation.required_fields'));
        return false;
    }

    if (!familyForm.relationship || !familyForm.date_of_birth) {
        alert(t('ui.patient_profile.validation.family_required_fields'));
        return false;
    }

    return true;
}

function addFamilyMember() {
    if (!validateFamilyMember()) return;

    familyForm.post('/patient/family/add', {
        preserveScroll: true,
        onSuccess: () => {
            closeFamilyModal();
        },
    });
}

function validateProfile(): boolean {
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(form.email)) {
        alert(t('ui.patient_profile.validation.email_invalid'));
        return false;
    }

    // Phone validation (basic)
    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
    if (form.phone && !phoneRegex.test(form.phone)) {
        alert(t('ui.patient_profile.validation.phone_invalid'));
        return false;
    }

    // Required fields
    if (!form.first_name || !form.last_name) {
        alert(t('ui.patient_profile.validation.required_fields'));
        return false;
    }

    return true;
}

function saveProfile() {
    if (!validateProfile()) return;

    form.patch('/patient/profile', {
        preserveScroll: true,
    });
}

function validatePassword(): boolean {
    if (!passwordForm.current_password) {
        alert(t('ui.patient_profile.validation.password_current_required'));
        return false;
    }

    if (!passwordForm.new_password || passwordForm.new_password.length < 8) {
        alert(t('ui.patient_profile.validation.password_min_length'));
        return false;
    }

    if (passwordForm.new_password !== passwordForm.new_password_confirmation) {
        alert(t('ui.patient_profile.validation.password_no_match'));
        return false;
    }

    return true;
}

function updatePassword() {
    if (!validatePassword()) return;

    passwordForm.put('/patient/password', {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
        },
    });
}
</script>

<template>
    <PatientLayout>
        <!-- Show message when patient profile doesn't exist -->
        <div v-if="props.needsProfile || !props.patient" class="mx-auto max-w-4xl p-6">
            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-8 text-center dark:border-yellow-800 dark:bg-yellow-900/20">
                <User :size="64" class="mx-auto mb-4 text-yellow-600 dark:text-yellow-400" />
                <h2 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white">{{ t('ui.patient_profile.no_profile.title') }}</h2>
                <p class="mb-6 text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.no_profile.message') }}</p>
                <a
                    href="/admin/patients"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-white transition-colors hover:bg-blue-700"
                >
                    {{ t('ui.patient_profile.no_profile.contact_admin') }}
                </a>
            </div>
        </div>

        <div v-else class="mx-auto max-w-7xl p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ t('ui.patient_profile.title') }}</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.welcome') }}</p>
            </div>

            <!-- Tabs -->
            <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-8 overflow-x-auto">
                    <a
                        v-for="tab in tabs"
                        :key="tab.id"
                        :href="`#${tab.id}`"
                        @click.prevent="activeTab = tab.id"
                        class="flex items-center gap-2 whitespace-nowrap border-b-2 px-1 py-4 text-sm font-medium transition-colors"
                        :class="
                            activeTab === tab.id
                                ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                                : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400'
                        "
                    >
                        <component :is="tab.icon" :size="20" />
                        {{ tab.name }}
                    </a>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <!-- Informations Tab -->
                <div v-if="activeTab === 'info'" class="p-6">
                    <h2 class="mb-6 text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.personal_info.title') }}</h2>

                    <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.first_name')
                            }}</label>
                            <input
                                v-model="form.first_name"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.last_name')
                            }}</label>
                            <input
                                v-model="form.last_name"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.email')
                            }}</label>
                            <input
                                v-model="form.email"
                                type="email"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.phone')
                            }}</label>
                            <input
                                v-model="form.phone"
                                type="tel"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.date_of_birth')
                            }}</label>
                            <input
                                v-model="form.date_of_birth"
                                type="date"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.blood_type')
                            }}</label>
                            <input
                                v-model="form.blood_type"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.address')
                            }}</label>
                            <input
                                v-model="form.address"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.personal_info.allergies')
                            }}</label>
                            <textarea
                                v-model="form.allergies"
                                rows="2"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Médecin de suivi -->
                    <div class="mb-8 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                        <h3 class="mb-3 flex items-center gap-2 text-lg font-medium text-gray-900 dark:text-white">
                            <User :size="20" class="text-blue-600 dark:text-blue-400" />
                            {{ t('ui.patient_profile.primary_doctor.title') }}
                        </h3>
                        <div v-if="props.patient.primary_doctor" class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.primary_doctor.name') }}</p>
                                <p class="font-medium text-gray-900 dark:text-white">{{ props.patient.primary_doctor.name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.primary_doctor.specialization') }}</p>
                                <p class="font-medium text-gray-900 dark:text-white">{{ props.patient.primary_doctor.specialization }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.personal_info.phone') }}</p>
                                <p class="font-medium text-gray-900 dark:text-white">{{ props.patient.primary_doctor.phone }}</p>
                            </div>
                        </div>
                        <div v-else class="py-6 text-center">
                            <p class="text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.primary_doctor.not_assigned') }}</p>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">{{ t('ui.patient_profile.primary_doctor.contact_admin') }}</p>
                        </div>
                    </div>

                    <!-- Changer mot de passe -->
                    <div class="mb-6 rounded-lg bg-gray-50 p-4 dark:bg-gray-700/50">
                        <h3 class="mb-4 flex items-center gap-2 text-lg font-medium text-gray-900 dark:text-white">
                            <Lock :size="20" />
                            {{ t('ui.patient_profile.password.title') }}
                        </h3>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.password.current')
                                }}</label>
                                <input
                                    v-model="passwordForm.current_password"
                                    type="password"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.password.new')
                                }}</label>
                                <input
                                    v-model="passwordForm.new_password"
                                    type="password"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.password.confirm')
                                }}</label>
                                <input
                                    v-model="passwordForm.new_password_confirmation"
                                    type="password"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>
                        </div>
                        <button
                            @click="updatePassword"
                            class="mt-4 flex items-center gap-2 rounded-lg bg-gray-600 px-4 py-2 text-white transition-colors hover:bg-gray-700"
                        >
                            <Lock :size="18" />
                            {{ t('ui.patient_profile.password.update') }}
                        </button>
                    </div>

                    <div class="flex justify-end">
                        <button
                            @click="saveProfile"
                            class="flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-colors hover:bg-blue-700"
                        >
                            <Save :size="20" />
                            {{ t('ui.patient_profile.actions.save') }}
                        </button>
                    </div>
                </div>

                <!-- Documents Tab -->
                <div v-if="activeTab === 'documents'" class="p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.documents.title') }}</h2>
                        <div class="flex items-center gap-2">
                            <input @change="handleFileUpload" type="file" id="fileUpload" class="hidden" />
                            <label
                                for="fileUpload"
                                class="flex cursor-pointer items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700"
                            >
                                <Upload :size="18" />
                                {{ t('ui.patient_profile.documents.upload') }}
                            </label>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="doc in props.documents || []"
                            :key="doc.id"
                            class="flex items-center justify-between rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-100 dark:bg-red-900/30">
                                    <FileText class="text-red-600 dark:text-red-400" :size="24" />
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ doc.name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ doc.type }} • {{ doc.date }} • {{ doc.size }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button
                                    @click="downloadDocument(doc)"
                                    class="p-2 text-gray-600 transition-colors hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400"
                                    title="Télécharger"
                                >
                                    <Download :size="20" />
                                </button>
                                <button
                                    @click="printDocument(doc)"
                                    class="p-2 text-gray-600 transition-colors hover:text-green-600 dark:text-gray-400 dark:hover:text-green-400"
                                    title="Imprimer"
                                >
                                    <Printer :size="20" />
                                </button>
                                <button
                                    @click="deleteDocument(doc)"
                                    class="p-2 text-gray-600 transition-colors hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400"
                                    title="Supprimer"
                                >
                                    <Trash2 :size="20" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointments Tab -->
                <div v-if="activeTab === 'appointments'" class="p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.appointments.title') }}</h2>
                        <a
                            href="/appointments"
                            class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700"
                        >
                            <Calendar :size="18" />
                            {{ t('ui.patient_profile.appointments.book_appointment') }}
                        </a>
                    </div>

                    <div class="space-y-4">
                        <div v-for="apt in props.appointments || []" :key="apt.id" class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-16 w-16 flex-col items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                                        <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ apt.date.split('-')[2] }}</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400">
                                            {{ apt.date.split('-')[1] }}/{{ apt.date.split('-')[0] }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ apt.type }} avec {{ apt.doctor }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ apt.time }}</p>
                                        <span
                                            class="mt-1 inline-block rounded px-2 py-1 text-xs font-medium"
                                            :class="
                                                apt.status === 'confirmed'
                                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                                    : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400'
                                            "
                                        >
                                            {{
                                                apt.status === 'confirmed'
                                                    ? t('ui.patient_profile.appointments.status_values.confirmed')
                                                    : t('ui.patient_profile.appointments.status_values.completed')
                                            }}
                                        </span>
                                    </div>
                                </div>
                                <div v-if="apt.status === 'confirmed'" class="flex items-center gap-2">
                                    <button
                                        @click="cancelAppointment(apt)"
                                        class="flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-white transition-colors hover:bg-red-700"
                                    >
                                        <X :size="18" />
                                        {{ t('ui.patient_profile.appointments.cancel') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Tab -->
                <div v-if="activeTab === 'messages'" class="p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.messages.title') }}</h2>
                        <button
                            v-if="props.patient.primary_doctor"
                            @click="openMessageModal"
                            class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700"
                        >
                            <MessageSquare :size="18" />
                            {{ t('ui.patient_profile.messages.send') }}
                        </button>
                    </div>

                    <div v-if="!props.patient.primary_doctor" class="py-12 text-center">
                        <MessageSquare :size="48" class="mx-auto mb-4 text-gray-400" />
                        <p class="text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.primary_doctor.not_assigned') }}</p>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-500">{{ t('ui.patient_profile.primary_doctor.contact_admin') }}</p>
                    </div>

                    <div v-else-if="!props.messages || props.messages.length === 0" class="py-12 text-center">
                        <MessageSquare :size="48" class="mx-auto mb-4 text-gray-400" />
                        <p class="text-gray-600 dark:text-gray-400">{{ t('ui.patient_profile.messages.no_messages') }}</p>
                    </div>

                    <div v-else class="space-y-3">
                        <div
                            v-for="msg in props.messages || []"
                            :key="msg.id"
                            class="rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50"
                            :class="msg.unread ? 'border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20' : ''"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="mb-1 flex items-center gap-2">
                                        <p class="font-medium text-gray-900 dark:text-white">{{ msg.from }}</p>
                                        <span v-if="msg.unread" class="rounded bg-blue-600 px-2 py-0.5 text-xs text-white">Nouveau</span>
                                    </div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ msg.subject }}</p>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ msg.message }}</p>
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-500">{{ msg.date }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Family Tab -->
                <div v-if="activeTab === 'family'" class="p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.family.title') }}</h2>
                        <button
                            @click="openFamilyModal"
                            class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700"
                        >
                            <Users :size="18" />
                            {{ t('ui.patient_profile.family.add') }}
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div
                            v-for="member in props.familyMembers || []"
                            :key="member.id"
                            class="rounded-lg border border-gray-200 p-4 dark:border-gray-700"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900/30">
                                    <span class="font-semibold text-purple-600 dark:text-purple-400">{{ member.name.charAt(0) }}</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ member.name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ member.relationship }} • Né(e) le {{ member.dob }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ member.phone }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Document Modal -->
            <div v-if="showUploadModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                <div class="w-full max-w-md rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div class="flex items-center justify-between border-b border-gray-200 p-6 dark:border-gray-700">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.documents.upload') }}</h3>
                        <button @click="closeUploadModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <X :size="24" />
                        </button>
                    </div>

                    <div class="space-y-4 p-6">
                        <div v-if="fileToUpload" class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                            <div class="flex items-center gap-3">
                                <FileText class="text-blue-600 dark:text-blue-400" :size="24" />
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ fileToUpload.name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ (fileToUpload.size / 1024 / 1024).toFixed(2) }} MB</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.documents.type')
                            }}</label>
                            <select
                                v-model="documentType"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="prescription">{{ t('ui.patient_profile.documents.types.Ordonnance') }}</option>
                                <option value="scan">{{ t('ui.patient_profile.documents.types.Certificat') }}</option>
                                <option value="invoice">{{ t('ui.patient_profile.documents.types.Facture') }}</option>
                                <option value="lab_result">{{ t('ui.patient_profile.documents.types.Résultats') }}</option>
                                <option value="other">{{ t('ui.patient_profile.documents.types.Autre') }}</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeUploadModal"
                                class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                {{ t('ui.patient_profile.actions.cancel') }}
                            </button>
                            <button
                                @click="uploadDocument"
                                class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                            >
                                <Upload :size="18" />
                                {{ t('ui.patient_profile.actions.upload') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Modal -->
            <div v-if="showMessageModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div class="flex items-center justify-between border-b border-gray-200 p-6 dark:border-gray-700">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.messages.to_doctor') }}</h3>
                        <button @click="closeMessageModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <X :size="24" />
                        </button>
                    </div>

                    <form @submit.prevent="sendMessageToDoctor" class="space-y-4 p-6">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.messages.subject')
                            }}</label>
                            <input
                                v-model="messageForm.subject"
                                type="text"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                t('ui.patient_profile.messages.message')
                            }}</label>
                            <textarea
                                v-model="messageForm.message"
                                rows="6"
                                required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            ></textarea>
                        </div>

                        <div
                            v-if="props.patient.primary_doctor"
                            class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20"
                        >
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                <strong>Destinataire :</strong> Dr. {{ props.patient.primary_doctor.name }} -
                                {{ props.patient.primary_doctor.specialization }}
                            </p>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeMessageModal"
                                class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                {{ t('ui.patient_profile.actions.cancel') }}
                            </button>
                            <button
                                type="submit"
                                :disabled="messageForm.processing"
                                class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                            >
                                <MessageSquare :size="18" />
                                {{ t('ui.patient_profile.actions.send') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Family Member Modal -->
            <div v-if="showFamilyModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
                <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-lg bg-white shadow-xl dark:bg-gray-800">
                    <div class="flex items-center justify-between border-b border-gray-200 p-6 dark:border-gray-700">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ t('ui.patient_profile.family.add') }}</h3>
                        <button @click="closeFamilyModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <X :size="24" />
                        </button>
                    </div>

                    <form @submit.prevent="addFamilyMember" class="space-y-4 p-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                    >{{ t('ui.patient_profile.family.first_name') }} *</label
                                >
                                <input
                                    v-model="familyForm.first_name"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                    >{{ t('ui.patient_profile.family.last_name') }} *</label
                                >
                                <input
                                    v-model="familyForm.last_name"
                                    type="text"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                    >{{ t('ui.patient_profile.family.relationship') }} *</label
                                >
                                <select
                                    v-model="familyForm.relationship"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <option value="">{{ t('ui.patient_profile.family.select_placeholder') }}</option>
                                    <option value="Conjoint(e)">{{ t('ui.patient_profile.family.relationships.spouse') }}</option>
                                    <option value="Enfant">{{ t('ui.patient_profile.family.relationships.child') }}</option>
                                    <option value="Parent">{{ t('ui.patient_profile.family.relationships.parent') }}</option>
                                    <option value="Frère/Sœur">{{ t('ui.patient_profile.family.relationships.sibling') }}</option>
                                    <option value="Autre">{{ t('ui.patient_profile.family.relationships.other') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                    >{{ t('ui.patient_profile.family.dob') }} *</label
                                >
                                <input
                                    v-model="familyForm.date_of_birth"
                                    type="date"
                                    required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.personal_info.phone')
                                }}</label>
                                <input
                                    v-model="familyForm.phone"
                                    type="tel"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.personal_info.email')
                                }}</label>
                                <input
                                    v-model="familyForm.email"
                                    type="email"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.family.gender')
                                }}</label>
                                <select
                                    v-model="familyForm.gender"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <option value="">{{ t('ui.patient_profile.family.select_placeholder') }}</option>
                                    <option value="male">{{ t('ui.patient_profile.family.genders.male') }}</option>
                                    <option value="female">{{ t('ui.patient_profile.family.genders.female') }}</option>
                                    <option value="other">{{ t('ui.patient_profile.family.genders.other') }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.family.blood_type')
                                }}</label>
                                <select
                                    v-model="familyForm.blood_type"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <option value="">{{ t('ui.patient_profile.family.select_placeholder') }}</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{
                                    t('ui.patient_profile.family.allergies')
                                }}</label>
                                <textarea
                                    v-model="familyForm.allergies"
                                    rows="3"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                ></textarea>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeFamilyModal"
                                class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                            >
                                {{ t('ui.patient_profile.actions.cancel') }}
                            </button>
                            <button
                                type="submit"
                                :disabled="familyForm.processing"
                                class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                            >
                                <Users :size="18" />
                                {{ t('ui.patient_profile.actions.add') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Close v-else div -->
    </PatientLayout>
</template>
