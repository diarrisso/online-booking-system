<script setup lang="ts">
import { index, update } from '@/actions/App/Http/Controllers/Admin/StaffController';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    employee_number: string;
    position: string;
    employment_type: string;
    status: string;
    hire_date: string;
    contract_end_date?: string;
    hourly_rate?: number;
    weekly_hours?: number;
    specialization?: string;
    license_number?: string;
    qualifications?: string[];
    emergency_contact?: {
        name?: string;
        phone?: string;
        relationship?: string;
    };
}

interface Props {
    staff: Staff;
}

const props = defineProps<Props>();

const form = useForm({
    first_name: props.staff.first_name,
    last_name: props.staff.last_name,
    email: props.staff.email,
    phone: props.staff.phone,
    position: props.staff.position,
    employment_type: props.staff.employment_type,
    status: props.staff.status,
    contract_end_date: props.staff.contract_end_date || '',
    hourly_rate: props.staff.hourly_rate || '',
    weekly_hours: props.staff.weekly_hours || '',
    specialization: props.staff.specialization || '',
    license_number: props.staff.license_number || '',
    qualifications: props.staff.qualifications || [],
    emergency_contact: {
        name: props.staff.emergency_contact?.name || '',
        phone: props.staff.emergency_contact?.phone || '',
        relationship: props.staff.emergency_contact?.relationship || '',
    },
});

const submit = () => {
    form.put(update.url({ staff: props.staff.id }), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(index.url());
        },
    });
};

const cancel = () => {
    router.visit(index.url());
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="cancel">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">
                        {{ t('ui.staff.edit_title', { name: `${props.staff.first_name} ${props.staff.last_name}` }) }}
                    </h1>
                    <p class="mt-2 text-muted-foreground">{{ t('ui.staff.employee_number_label') }} {{ props.staff.employee_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6 lg:grid-cols-2">
                    <!-- Basic Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.personal_info') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.personal_info_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label for="first_name">{{ t('ui.common.first_name') }} *</Label>
                                    <Input id="first_name" v-model="form.first_name" required />
                                    <span v-if="form.errors.first_name" class="text-sm text-destructive">
                                        {{ form.errors.first_name }}
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <Label for="last_name">{{ t('ui.common.last_name') }} *</Label>
                                    <Input id="last_name" v-model="form.last_name" required />
                                    <span v-if="form.errors.last_name" class="text-sm text-destructive">
                                        {{ form.errors.last_name }}
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="email">{{ t('ui.common.email') }} *</Label>
                                <Input id="email" v-model="form.email" type="email" required />
                                <span v-if="form.errors.email" class="text-sm text-destructive">
                                    {{ form.errors.email }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="phone">{{ t('ui.common.phone') }} *</Label>
                                <Input id="phone" v-model="form.phone" type="tel" required />
                                <span v-if="form.errors.phone" class="text-sm text-destructive">
                                    {{ form.errors.phone }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Employment Information -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.employment_info') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.employment_info_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="position">{{ t('ui.staff.position') }} *</Label>
                                <Select v-model="form.position" required>
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.staff.select_position')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="nurse">{{ t('ui.staff.positions.nurse') }}</SelectItem>
                                        <SelectItem value="receptionist">{{ t('ui.staff.positions.receptionist') }}</SelectItem>
                                        <SelectItem value="technician">{{ t('ui.staff.positions.technician') }}</SelectItem>
                                        <SelectItem value="administrator">{{ t('ui.staff.positions.administrator') }}</SelectItem>
                                        <SelectItem value="cleaner">{{ t('ui.staff.positions.cleaner') }}</SelectItem>
                                        <SelectItem value="security">{{ t('ui.staff.positions.security') }}</SelectItem>
                                        <SelectItem value="other">{{ t('ui.staff.positions.other') }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.position" class="text-sm text-destructive">
                                    {{ form.errors.position }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="employment_type">{{ t('ui.staff.employment_type') }} *</Label>
                                <Select v-model="form.employment_type" required>
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.staff.select_type')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="full_time">{{ t('ui.staff.employment_types.full_time') }}</SelectItem>
                                        <SelectItem value="part_time">{{ t('ui.staff.employment_types.part_time') }}</SelectItem>
                                        <SelectItem value="contract">{{ t('ui.staff.employment_types.contract') }}</SelectItem>
                                        <SelectItem value="intern">{{ t('ui.staff.employment_types.intern') }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.employment_type" class="text-sm text-destructive">
                                    {{ form.errors.employment_type }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="status">{{ t('ui.common.status') }} *</Label>
                                <Select v-model="form.status" required>
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.staff.select_status')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="active">{{ t('ui.staff.statuses.active') }}</SelectItem>
                                        <SelectItem value="on_leave">{{ t('ui.staff.statuses.on_leave') }}</SelectItem>
                                        <SelectItem value="suspended">{{ t('ui.staff.statuses.suspended') }}</SelectItem>
                                        <SelectItem value="terminated">{{ t('ui.staff.statuses.terminated') }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <span v-if="form.errors.status" class="text-sm text-destructive">
                                    {{ form.errors.status }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="contract_end_date">{{ t('ui.staff.contract_end_date') }}</Label>
                                <Input id="contract_end_date" v-model="form.contract_end_date" type="date" />
                                <span v-if="form.errors.contract_end_date" class="text-sm text-destructive">
                                    {{ form.errors.contract_end_date }}
                                </span>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2">
                                    <Label for="hourly_rate">{{ t('ui.staff.hourly_rate') }}</Label>
                                    <Input id="hourly_rate" v-model="form.hourly_rate" type="number" step="0.01" min="0" />
                                    <span v-if="form.errors.hourly_rate" class="text-sm text-destructive">
                                        {{ form.errors.hourly_rate }}
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <Label for="weekly_hours">{{ t('ui.staff.weekly_hours') }}</Label>
                                    <Input id="weekly_hours" v-model="form.weekly_hours" type="number" min="0" max="168" />
                                    <span v-if="form.errors.weekly_hours" class="text-sm text-destructive">
                                        {{ form.errors.weekly_hours }}
                                    </span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Professional Details -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.professional_details') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.professional_details_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="specialization">{{ t('ui.staff.specialization') }}</Label>
                                <Input id="specialization" v-model="form.specialization" :placeholder="t('ui.staff.specialization_placeholder')" />
                                <span v-if="form.errors.specialization" class="text-sm text-destructive">
                                    {{ form.errors.specialization }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <Label for="license_number">{{ t('ui.staff.license_number') }}</Label>
                                <Input id="license_number" v-model="form.license_number" :placeholder="t('ui.staff.license_number_placeholder')" />
                                <span v-if="form.errors.license_number" class="text-sm text-destructive">
                                    {{ form.errors.license_number }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Emergency Contact -->
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.emergency_contact') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.emergency_contact_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="emergency_name">{{ t('ui.common.name') }}</Label>
                                <Input id="emergency_name" v-model="form.emergency_contact.name" />
                            </div>

                            <div class="space-y-2">
                                <Label for="emergency_phone">{{ t('ui.common.phone') }}</Label>
                                <Input id="emergency_phone" v-model="form.emergency_contact.phone" type="tel" />
                            </div>

                            <div class="space-y-2">
                                <Label for="emergency_relationship">{{ t('ui.staff.relationship') }}</Label>
                                <Input
                                    id="emergency_relationship"
                                    v-model="form.emergency_contact.relationship"
                                    :placeholder="t('ui.staff.relationship_placeholder')"
                                />
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Form Actions -->
                <div class="mt-6 flex justify-end gap-4">
                    <Button type="button" variant="outline" @click="cancel">{{ t('ui.actions.cancel') }}</Button>
                    <Button type="submit" :disabled="form.processing">
                        {{ form.processing ? t('ui.staff.saving') : t('ui.staff.save_changes') }}
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
