<script setup lang="ts">
import { edit, index } from '@/actions/App/Http/Controllers/Admin/StaffController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Award, Calendar, Clock, Edit, Mail, Phone } from 'lucide-vue-next';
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
    user?: {
        id: number;
        email: string;
    };
    schedules?: any[];
    attendance?: any[];
    leaves?: any[];
    evaluations?: any[];
}

interface Props {
    staff: Staff;
}

const props = defineProps<Props>();

// Position translations
const positionLabels: Record<string, string> = {
    nurse: t('ui.staff.positions.nurse'),
    receptionist: t('ui.staff.positions.receptionist'),
    technician: t('ui.staff.positions.technician'),
    administrator: t('ui.staff.positions.administrator'),
    cleaner: t('ui.staff.positions.cleaner'),
    security: t('ui.staff.positions.security'),
    other: t('ui.staff.positions.other'),
};

// Employment type translations
const employmentTypeLabels: Record<string, string> = {
    full_time: t('ui.staff.employment_types.full_time'),
    part_time: t('ui.staff.employment_types.part_time'),
    contract: t('ui.staff.employment_types.contract'),
    intern: t('ui.staff.employment_types.intern'),
};

// Status translations
const statusLabels: Record<string, string> = {
    active: t('ui.staff.statuses.active'),
    on_leave: t('ui.staff.statuses.on_leave'),
    suspended: t('ui.staff.statuses.suspended'),
    terminated: t('ui.staff.statuses.terminated'),
};

const statusVariants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    active: 'default',
    on_leave: 'secondary',
    suspended: 'outline',
    terminated: 'destructive',
};

const goBack = () => {
    router.visit(index.url());
};

const handleEdit = () => {
    router.visit(edit.url({ staff: props.staff.id }));
};

// Format date
const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" @click="goBack">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ props.staff.first_name }} {{ props.staff.last_name }}</h1>
                        <p class="mt-2 text-muted-foreground">
                            {{ positionLabels[props.staff.position] }} - {{ t('ui.staff.employee_number_label') }} {{ props.staff.employee_number }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <Badge :variant="statusVariants[props.staff.status]">
                        {{ statusLabels[props.staff.status] }}
                    </Badge>
                    <Button @click="handleEdit">
                        <Edit class="mr-2 h-4 w-4" />
                        {{ t('ui.actions.edit') }}
                    </Button>
                </div>
            </div>

            <Tabs default-value="info" class="space-y-6">
                <TabsList>
                    <TabsTrigger value="info">{{ t('ui.staff.tabs.info') }}</TabsTrigger>
                    <TabsTrigger value="schedule">{{ t('ui.staff.tabs.schedule') }}</TabsTrigger>
                    <TabsTrigger value="attendance">{{ t('ui.staff.tabs.attendance') }}</TabsTrigger>
                    <TabsTrigger value="leaves">{{ t('ui.staff.tabs.leaves') }}</TabsTrigger>
                    <TabsTrigger value="evaluations">{{ t('ui.staff.tabs.evaluations') }}</TabsTrigger>
                </TabsList>

                <!-- General Information Tab -->
                <TabsContent value="info" class="space-y-6">
                    <div class="grid gap-6 md:grid-cols-2">
                        <!-- Contact Information -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('ui.staff.contact_info') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <Mail class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.common.email') }}</p>
                                        <p class="font-medium">{{ props.staff.email }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <Phone class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.common.phone') }}</p>
                                        <p class="font-medium">{{ props.staff.phone }}</p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Employment Details -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('ui.staff.employment_details') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <p class="text-sm text-muted-foreground">{{ t('ui.staff.employment_type') }}</p>
                                    <p class="font-medium">{{ employmentTypeLabels[props.staff.employment_type] }}</p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <Calendar class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.staff.hire_date') }}</p>
                                        <p class="font-medium">{{ formatDate(props.staff.hire_date) }}</p>
                                    </div>
                                </div>

                                <div v-if="props.staff.contract_end_date" class="flex items-center gap-3">
                                    <Calendar class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.staff.contract_end_date') }}</p>
                                        <p class="font-medium">{{ formatDate(props.staff.contract_end_date) }}</p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Professional Details -->
                        <Card v-if="props.staff.specialization || props.staff.license_number">
                            <CardHeader>
                                <CardTitle>{{ t('ui.staff.professional_details') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div v-if="props.staff.specialization" class="flex items-center gap-3">
                                    <Award class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.staff.specialization') }}</p>
                                        <p class="font-medium">{{ props.staff.specialization }}</p>
                                    </div>
                                </div>

                                <div v-if="props.staff.license_number">
                                    <p class="text-sm text-muted-foreground">{{ t('ui.staff.license_number') }}</p>
                                    <p class="font-medium">{{ props.staff.license_number }}</p>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Work Hours & Rate -->
                        <Card v-if="props.staff.weekly_hours || props.staff.hourly_rate">
                            <CardHeader>
                                <CardTitle>{{ t('ui.staff.hours_and_rate') }}</CardTitle>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div v-if="props.staff.weekly_hours" class="flex items-center gap-3">
                                    <Clock class="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p class="text-sm text-muted-foreground">{{ t('ui.staff.hours_per_week') }}</p>
                                        <p class="font-medium">{{ props.staff.weekly_hours }}h</p>
                                    </div>
                                </div>

                                <div v-if="props.staff.hourly_rate">
                                    <p class="text-sm text-muted-foreground">{{ t('ui.staff.hourly_rate') }}</p>
                                    <p class="font-medium">{{ props.staff.hourly_rate }}EUR</p>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Emergency Contact -->
                        <Card v-if="props.staff.emergency_contact?.name" class="md:col-span-2">
                            <CardHeader>
                                <CardTitle>{{ t('ui.staff.emergency_contact') }}</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div class="flex items-start gap-3">
                                    <AlertCircle class="h-4 w-4 text-muted-foreground" />
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-sm text-muted-foreground">{{ t('ui.common.name') }}</p>
                                            <p class="font-medium">{{ props.staff.emergency_contact.name }}</p>
                                        </div>
                                        <div v-if="props.staff.emergency_contact.phone">
                                            <p class="text-sm text-muted-foreground">{{ t('ui.common.phone') }}</p>
                                            <p class="font-medium">{{ props.staff.emergency_contact.phone }}</p>
                                        </div>
                                        <div v-if="props.staff.emergency_contact.relationship">
                                            <p class="text-sm text-muted-foreground">{{ t('ui.staff.relationship') }}</p>
                                            <p class="font-medium">{{ props.staff.emergency_contact.relationship }}</p>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </TabsContent>

                <!-- Schedule Tab -->
                <TabsContent value="schedule">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.work_schedules') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.work_schedules_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="props.staff.schedules && props.staff.schedules.length > 0">
                                <div class="space-y-2">
                                    <div
                                        v-for="schedule in props.staff.schedules"
                                        :key="schedule.id"
                                        class="flex items-center justify-between rounded-lg border p-4"
                                    >
                                        <div>
                                            <p class="font-medium">{{ formatDate(schedule.date) }}</p>
                                            <p class="text-sm text-muted-foreground">{{ schedule.start_time }} - {{ schedule.end_time }}</p>
                                        </div>
                                        <Badge>{{ schedule.shift_type }}</Badge>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="flex flex-col items-center justify-center py-12">
                                <Calendar class="h-12 w-12 text-muted-foreground" />
                                <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.staff.no_schedules') }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Attendance Tab -->
                <TabsContent value="attendance">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.attendance_history') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.attendance_history_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="props.staff.attendance && props.staff.attendance.length > 0">
                                <div class="space-y-2">
                                    <div
                                        v-for="record in props.staff.attendance"
                                        :key="record.id"
                                        class="flex items-center justify-between rounded-lg border p-4"
                                    >
                                        <div>
                                            <p class="font-medium">{{ formatDate(record.date) }}</p>
                                            <p class="text-sm text-muted-foreground">
                                                {{ record.clock_in }} - {{ record.clock_out || t('ui.staff.in_progress') }}
                                            </p>
                                        </div>
                                        <Badge>{{ record.status }}</Badge>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="flex flex-col items-center justify-center py-12">
                                <Clock class="h-12 w-12 text-muted-foreground" />
                                <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.staff.no_attendance') }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Leaves Tab -->
                <TabsContent value="leaves">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.leave_requests') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.leave_requests_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="props.staff.leaves && props.staff.leaves.length > 0">
                                <div class="space-y-2">
                                    <div
                                        v-for="leave in props.staff.leaves"
                                        :key="leave.id"
                                        class="flex items-center justify-between rounded-lg border p-4"
                                    >
                                        <div>
                                            <p class="font-medium">{{ leave.leave_type }}</p>
                                            <p class="text-sm text-muted-foreground">
                                                {{ formatDate(leave.start_date) }} - {{ formatDate(leave.end_date) }}
                                            </p>
                                        </div>
                                        <Badge>{{ leave.status }}</Badge>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="flex flex-col items-center justify-center py-12">
                                <Calendar class="h-12 w-12 text-muted-foreground" />
                                <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.staff.no_leaves') }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>

                <!-- Evaluations Tab -->
                <TabsContent value="evaluations">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ t('ui.staff.performance_evaluations') }}</CardTitle>
                            <CardDescription>{{ t('ui.staff.performance_evaluations_desc') }}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div v-if="props.staff.evaluations && props.staff.evaluations.length > 0">
                                <div class="space-y-2">
                                    <div v-for="evaluation in props.staff.evaluations" :key="evaluation.id" class="rounded-lg border p-4">
                                        <div class="flex items-center justify-between">
                                            <p class="font-medium">{{ formatDate(evaluation.date) }}</p>
                                            <Badge>{{ t('ui.staff.score') }}: {{ evaluation.score }}/100</Badge>
                                        </div>
                                        <p class="mt-2 text-sm text-muted-foreground">
                                            {{ evaluation.comments }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="flex flex-col items-center justify-center py-12">
                                <Award class="h-12 w-12 text-muted-foreground" />
                                <p class="mt-4 text-sm text-muted-foreground">{{ t('ui.staff.no_evaluations') }}</p>
                            </div>
                        </CardContent>
                    </Card>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
