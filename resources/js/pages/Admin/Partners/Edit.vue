<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Building2, Mail, MapPin, Phone, Save, User } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps<{
    partner: {
        id: number;
        name: string;
        type: string;
        company_name: string;
        siret: string;
        contact_name: string;
        contact_email: string;
        contact_phone: string;
        email: string;
        address?: string;
        city?: string;
        postal_code?: string;
        country?: string;
        website?: string;
        notes?: string;
        status: string;
    };
}>();

const form = useForm({
    name: props.partner.name,
    type: props.partner.type,
    company_name: props.partner.company_name,
    siret: props.partner.siret,
    contact_name: props.partner.contact_name,
    contact_email: props.partner.contact_email,
    contact_phone: props.partner.contact_phone,
    email: props.partner.email,
    address: props.partner.address || '',
    city: props.partner.city || '',
    postal_code: props.partner.postal_code || '',
    country: props.partner.country || 'France',
    website: props.partner.website || '',
    notes: props.partner.notes || '',
});

const submit = () => {
    form.put(route('admin.partners.update', props.partner.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('admin.partners.show', props.partner.id));
        },
    });
};

const goBack = () => {
    router.visit(route('admin.partners.show', props.partner.id));
};
</script>

<template>
    <AppLayout :title="t('ui.partners.edit_title', { name: partner.name })">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="goBack">
                    <ArrowLeft class="h-5 w-5" />
                </Button>
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">{{ t('ui.partners.edit_partner') }}</h2>
                    <p class="text-muted-foreground">{{ partner.name }} - {{ partner.company_name }}</p>
                </div>
            </div>

            <form @submit.prevent="submit">
                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Main Form Column -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Type & Identity Card -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <Building2 class="h-5 w-5 text-primary" />
                                    <CardTitle>{{ t('ui.partners.type_identity') }}</CardTitle>
                                </div>
                                <CardDescription>{{ t('ui.partners.type_identity_desc') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="type" class="required">{{ t('ui.partners.partner_type') }}</Label>
                                    <select
                                        id="type"
                                        v-model="form.type"
                                        required
                                        class="mt-1.5 w-full rounded-md border px-3 py-2 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                        :class="{ 'border-destructive': form.errors.type }"
                                    >
                                        <option value="">{{ t('ui.partners.select_type') }}</option>
                                        <option value="laboratory">{{ t('ui.partners.types.laboratory') }}</option>
                                        <option value="imaging_center">{{ t('ui.partners.types.imaging_center') }}</option>
                                        <option value="pharmacy">{{ t('ui.partners.types.pharmacy') }}</option>
                                        <option value="supplier">{{ t('ui.partners.types.supplier') }}</option>
                                        <option value="other">{{ t('ui.partners.types.other') }}</option>
                                    </select>
                                    <p v-if="form.errors.type" class="mt-1 text-sm text-destructive">{{ form.errors.type }}</p>
                                </div>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <Label for="name" class="required">{{ t('ui.partners.partner_name') }}</Label>
                                        <Input
                                            id="name"
                                            v-model="form.name"
                                            required
                                            :placeholder="t('ui.partners.partner_name_placeholder')"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.name }"
                                        />
                                        <p v-if="form.errors.name" class="mt-1 text-sm text-destructive">{{ form.errors.name }}</p>
                                    </div>

                                    <div>
                                        <Label for="company_name" class="required">{{ t('ui.partners.company_name') }}</Label>
                                        <Input
                                            id="company_name"
                                            v-model="form.company_name"
                                            required
                                            :placeholder="t('ui.partners.company_name_placeholder')"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.company_name }"
                                        />
                                        <p v-if="form.errors.company_name" class="mt-1 text-sm text-destructive">{{ form.errors.company_name }}</p>
                                    </div>
                                </div>

                                <div>
                                    <Label for="siret" class="required">{{ t('ui.partners.siret') }}</Label>
                                    <Input
                                        id="siret"
                                        v-model="form.siret"
                                        required
                                        :placeholder="t('ui.partners.siret_placeholder')"
                                        maxlength="14"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.siret }"
                                    />
                                    <p v-if="form.errors.siret" class="mt-1 text-sm text-destructive">{{ form.errors.siret }}</p>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Contact Information Card -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <User class="h-5 w-5 text-primary" />
                                    <CardTitle>{{ t('ui.partners.contact_person') }}</CardTitle>
                                </div>
                                <CardDescription>{{ t('ui.partners.contact_person_desc') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="contact_name" class="required">{{ t('ui.partners.contact_full_name') }}</Label>
                                    <div class="relative mt-1.5">
                                        <User class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                        <Input
                                            id="contact_name"
                                            v-model="form.contact_name"
                                            required
                                            :placeholder="t('ui.partners.contact_name_placeholder')"
                                            class="pl-10"
                                            :class="{ 'border-destructive': form.errors.contact_name }"
                                        />
                                    </div>
                                    <p v-if="form.errors.contact_name" class="mt-1 text-sm text-destructive">{{ form.errors.contact_name }}</p>
                                </div>

                                <div class="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <Label for="contact_email" class="required">{{ t('ui.partners.contact_email') }}</Label>
                                        <div class="relative mt-1.5">
                                            <Mail class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                            <Input
                                                id="contact_email"
                                                v-model="form.contact_email"
                                                type="email"
                                                required
                                                :placeholder="t('ui.partners.contact_email_placeholder')"
                                                class="pl-10"
                                                :class="{ 'border-destructive': form.errors.contact_email }"
                                            />
                                        </div>
                                        <p v-if="form.errors.contact_email" class="mt-1 text-sm text-destructive">{{ form.errors.contact_email }}</p>
                                    </div>

                                    <div>
                                        <Label for="contact_phone" class="required">{{ t('ui.common.phone') }}</Label>
                                        <div class="relative mt-1.5">
                                            <Phone class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                            <Input
                                                id="contact_phone"
                                                v-model="form.contact_phone"
                                                type="tel"
                                                required
                                                placeholder="01 23 45 67 89"
                                                class="pl-10"
                                                :class="{ 'border-destructive': form.errors.contact_phone }"
                                            />
                                        </div>
                                        <p v-if="form.errors.contact_phone" class="mt-1 text-sm text-destructive">{{ form.errors.contact_phone }}</p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Address Card -->
                        <Card>
                            <CardHeader>
                                <div class="flex items-center gap-2">
                                    <MapPin class="h-5 w-5 text-primary" />
                                    <CardTitle>{{ t('ui.partners.headquarters_address') }}</CardTitle>
                                </div>
                                <CardDescription>{{ t('ui.partners.headquarters_address_desc') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="address">{{ t('ui.common.address') }}</Label>
                                    <Textarea
                                        id="address"
                                        v-model="form.address"
                                        :placeholder="t('ui.partners.address_placeholder')"
                                        rows="2"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.address }"
                                    />
                                    <p v-if="form.errors.address" class="mt-1 text-sm text-destructive">{{ form.errors.address }}</p>
                                </div>

                                <div class="grid gap-4 md:grid-cols-3">
                                    <div>
                                        <Label for="postal_code">{{ t('ui.common.postal_code') }}</Label>
                                        <Input
                                            id="postal_code"
                                            v-model="form.postal_code"
                                            placeholder="75001"
                                            maxlength="5"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.postal_code }"
                                        />
                                        <p v-if="form.errors.postal_code" class="mt-1 text-sm text-destructive">{{ form.errors.postal_code }}</p>
                                    </div>

                                    <div>
                                        <Label for="city">{{ t('ui.common.city') }}</Label>
                                        <Input
                                            id="city"
                                            v-model="form.city"
                                            placeholder="Paris"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.city }"
                                        />
                                        <p v-if="form.errors.city" class="mt-1 text-sm text-destructive">{{ form.errors.city }}</p>
                                    </div>

                                    <div>
                                        <Label for="country">{{ t('ui.common.country') }}</Label>
                                        <Input
                                            id="country"
                                            v-model="form.country"
                                            placeholder="France"
                                            class="mt-1.5"
                                            :class="{ 'border-destructive': form.errors.country }"
                                        />
                                        <p v-if="form.errors.country" class="mt-1 text-sm text-destructive">{{ form.errors.country }}</p>
                                    </div>
                                </div>

                                <div>
                                    <Label for="website">{{ t('ui.partners.website') }}</Label>
                                    <Input
                                        id="website"
                                        v-model="form.website"
                                        type="url"
                                        placeholder="https://laboratoire.fr"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.website }"
                                    />
                                    <p v-if="form.errors.website" class="mt-1 text-sm text-destructive">{{ form.errors.website }}</p>
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    <!-- Sidebar Column -->
                    <div class="space-y-6">
                        <!-- Login Credentials Card -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('ui.partners.login_email') }}</CardTitle>
                                <CardDescription>{{ t('ui.partners.login_email_desc') }}</CardDescription>
                            </CardHeader>
                            <CardContent class="space-y-4">
                                <div>
                                    <Label for="email" class="required">{{ t('ui.partners.login_email') }}</Label>
                                    <Input
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        required
                                        :placeholder="t('ui.partners.login_email_placeholder')"
                                        class="mt-1.5"
                                        :class="{ 'border-destructive': form.errors.email }"
                                    />
                                    <p v-if="form.errors.email" class="mt-1 text-sm text-destructive">{{ form.errors.email }}</p>
                                    <p class="mt-1 text-xs text-muted-foreground">
                                        {{ t('ui.partners.password_reset_hint') }}
                                    </p>
                                </div>
                            </CardContent>
                        </Card>

                        <!-- Notes Card -->
                        <Card>
                            <CardHeader>
                                <CardTitle>{{ t('ui.partners.internal_notes') }}</CardTitle>
                                <CardDescription>{{ t('ui.partners.internal_notes_desc') }}</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <Textarea
                                    id="notes"
                                    v-model="form.notes"
                                    :placeholder="t('ui.partners.notes_placeholder')"
                                    rows="4"
                                    :class="{ 'border-destructive': form.errors.notes }"
                                />
                                <p v-if="form.errors.notes" class="mt-1 text-sm text-destructive">{{ form.errors.notes }}</p>
                            </CardContent>
                        </Card>

                        <!-- Actions Card -->
                        <Card class="border-primary/20 bg-primary/5">
                            <CardContent class="space-y-3 pt-6">
                                <Button type="submit" class="w-full" size="lg" :disabled="form.processing">
                                    <Save class="mr-2 h-4 w-4" />
                                    {{ form.processing ? t('ui.partners.saving') : t('ui.partners.save_changes') }}
                                </Button>

                                <Button type="button" variant="outline" class="w-full" @click="goBack" :disabled="form.processing">{{
                                    t('ui.actions.cancel')
                                }}</Button>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<style scoped>
.required::after {
    content: ' *';
    color: hsl(var(--destructive));
}
</style>
