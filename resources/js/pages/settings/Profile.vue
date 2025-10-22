<script setup lang="ts">
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3';
import { ref } from 'vue';

import DeleteUser from '@/components/DeleteUser.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem, type SharedData, type User } from '@/types';
import { Camera, Trash2 } from 'lucide-vue-next';
import { useTranslation } from '@/composables/features/useI18n';

// ✨ Wayfinder imports
import { update as profileUpdate, deleteAvatar as profileDeleteAvatar } from '@/actions/App/Http/Controllers/Api/Settings/ProfileController';

const { t } = useTranslation();

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
}

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: t('ui.settings.profile'),
        href: '/settings/profile',
    },
];

const page = usePage<SharedData>();
const user = page.props.auth.user as User;

const avatarInput = ref<HTMLInputElement | null>(null);
const avatarPreview = ref<string | null>(null);

const form = useForm({
    name: user.name,
    email: user.email,
    phone: (user as any).phone || '',
    address: (user as any).address || '',
    city: (user as any).city || '',
    postal_code: (user as any).postal_code || '',
    timezone: (user as any).timezone || 'Europe/Paris',
    locale: (user as any).locale || 'fr',
    avatar: null as File | null,
});

const submit = () => {
    form.patch(profileUpdate(), { // ✨ Wayfinder
        preserveScroll: true,
        onSuccess: () => {
            avatarPreview.value = null;
        },
    });
};

const selectAvatar = () => {
    avatarInput.value?.click();
};

const updateAvatarPreview = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (!file) return;

    form.avatar = file;

    const reader = new FileReader();
    reader.onload = (e) => {
        avatarPreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
};

const deleteAvatar = () => {
    router.delete(profileDeleteAvatar.url(), { // ✨ Wayfinder
        preserveScroll: true,
        onSuccess: () => {
            avatarPreview.value = null;
            form.avatar = null;
        },
    });
};

const getAvatarUrl = () => {
    if (avatarPreview.value) return avatarPreview.value;
    if ((user as any).avatar_url) return (user as any).avatar_url;
    return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&color=7F9CF5&background=EBF4FF`;
};

const getUserInitials = () => {
    const names = user.name.split(' ');
    return names.map(n => n[0]).join('').substring(0, 2).toUpperCase();
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('ui.settings.profile')" />

        <SettingsLayout>
            <div class="flex flex-col space-y-8">
                <!-- Avatar Section -->
                <div>
                    <HeadingSmall :title="t('ui.settings.profile_photo')" :description="t('ui.settings.profile_photo_description')" />
                    <div class="mt-6 flex items-center gap-6">
                        <Avatar class="h-24 w-24">
                            <AvatarImage :src="getAvatarUrl()" :alt="user.name" />
                            <AvatarFallback>{{ getUserInitials() }}</AvatarFallback>
                        </Avatar>
                        <div class="flex gap-3">
                            <input
                                ref="avatarInput"
                                type="file"
                                class="hidden"
                                accept="image/*"
                                @change="updateAvatarPreview"
                            />
                            <Button type="button" variant="outline" @click="selectAvatar">
                                <Camera class="mr-2 h-4 w-4" />
                                {{ t('ui.settings.change_photo') }}
                            </Button>
                            <Button
                                v-if="(user as any).avatar"
                                type="button"
                                variant="outline"
                                @click="deleteAvatar"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                {{ t('ui.settings.remove') }}
                            </Button>
                        </div>
                    </div>
                    <InputError class="mt-2" :message="form.errors.avatar" />
                </div>

                <!-- Profile Information -->
                <div>
                    <HeadingSmall :title="t('ui.settings.profile_information')" :description="t('ui.settings.profile_information_description')" />

                    <form @submit.prevent="submit" class="mt-6 space-y-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="name">{{ t('ui.settings.full_name') }}</Label>
                                <Input id="name" v-model="form.name" required autocomplete="name" placeholder="John Doe" />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="email">{{ t('ui.settings.email_address') }}</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    v-model="form.email"
                                    required
                                    autocomplete="username"
                                    placeholder="john@example.com"
                                />
                                <InputError :message="form.errors.email" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="phone">{{ t('ui.settings.phone_number') }}</Label>
                                <Input id="phone" v-model="form.phone" type="tel" placeholder="+212 6XX XXX XXX" />
                                <InputError :message="form.errors.phone" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="city">{{ t('ui.settings.city') }}</Label>
                                <Input id="city" v-model="form.city" placeholder="Casablanca" />
                                <InputError :message="form.errors.city" />
                            </div>
                        </div>

                        <div class="grid gap-2">
                            <Label for="address">{{ t('ui.settings.address') }}</Label>
                            <Textarea id="address" v-model="form.address" :placeholder="t('ui.settings.street_address')" rows="2" />
                            <InputError :message="form.errors.address" />
                        </div>

                        <div class="grid gap-6 md:grid-cols-3">
                            <div class="grid gap-2">
                                <Label for="postal_code">{{ t('ui.settings.postal_code') }}</Label>
                                <Input id="postal_code" v-model="form.postal_code" placeholder="20000" />
                                <InputError :message="form.errors.postal_code" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="timezone">{{ t('ui.settings.timezone') }}</Label>
                                <Select v-model="form.timezone">
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.settings.select_timezone')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="Europe/Paris">Europe/Paris (CET)</SelectItem>
                                        <SelectItem value="Africa/Casablanca">Africa/Casablanca (WET)</SelectItem>
                                        <SelectItem value="America/New_York">America/New York (EST)</SelectItem>
                                        <SelectItem value="Asia/Dubai">Asia/Dubai (GST)</SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.timezone" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="locale">{{ t('ui.settings.language') }}</Label>
                                <Select v-model="form.locale">
                                    <SelectTrigger>
                                        <SelectValue :placeholder="t('ui.settings.select_language')" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="fr">Français</SelectItem>
                                        <SelectItem value="en">English</SelectItem>
                                        <SelectItem value="ar">العربية</SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.locale" />
                            </div>
                        </div>

                        <div v-if="mustVerifyEmail && !user.email_verified_at">
                            <p class="text-sm text-muted-foreground">
                                {{ t('ui.settings.email_unverified') }}
                                <Link
                                    :href="route('verification.send')"
                                    method="post"
                                    as="button"
                                    class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:!decoration-current dark:decoration-neutral-500"
                                >
                                    {{ t('ui.settings.resend_verification') }}
                                </Link>
                            </p>

                            <div v-if="status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-600">
                                {{ t('ui.settings.verification_sent') }}
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button :disabled="form.processing">{{ t('ui.settings.save_changes') }}</Button>

                            <Transition
                                enter-active-class="transition ease-in-out"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out"
                                leave-to-class="opacity-0"
                            >
                                <p v-show="form.recentlySuccessful" class="text-sm text-green-600">{{ t('ui.settings.profile_updated') }}</p>
                            </Transition>
                        </div>
                    </form>
                </div>

                <DeleteUser />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
