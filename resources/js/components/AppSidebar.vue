<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Calendar,
    Users,
    UserCog,
    Clock,
    FileText,
    Settings,
    BarChart3,
    Stethoscope,
    UserPlus,
    ClipboardList,
    FileHeart,
    Receipt,
    FileCheck,
    Package,
    History,
    FileStack,
    UserCheck,
    Shield,
    Activity,
    Pill
} from 'lucide-vue-next';
import AppAppointmentLogo from '@/components/appointment/AppAppointmentLogo.vue';
import { usePermissions } from '@/composables/usePermissions';
import { computed } from 'vue';

const { hasPermission, hasAnyPermission, isAdmin } = usePermissions();

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [
        {
            title: 'Tableau de Bord',
            href: '/dashboard',
            icon: LayoutDashboard,
        },
        {
            title: 'Mes Rendez-vous',
            href: '/appointments',
            icon: Calendar,
        },
    ];

    // Admin section
    if (isAdmin.value || hasAnyPermission(['view_appointments', 'manage_appointments', 'view_patients', 'manage_patients'])) {
        const adminItems: NavItem[] = [];

        // Dashboard Admin
        if (isAdmin.value || hasPermission('view_statistics')) {
            adminItems.push({
                title: 'Admin Dashboard',
                href: '/admin/dashboard',
                icon: BarChart3,
            });
        }

        // Rendez-vous
        if (hasAnyPermission(['view_appointments', 'manage_appointments'])) {
            adminItems.push({
                title: 'Gestion Rendez-vous',
                href: '/admin/appointments',
                icon: ClipboardList,
            });
        }

        // Patients
        if (hasAnyPermission(['view_patients', 'manage_patients', 'create_patients'])) {
            adminItems.push({
                title: 'Gestion Patients',
                href: '/admin/patients',
                icon: Users,
            });
        }

        // Médecins
        if (hasAnyPermission(['view_doctors', 'manage_doctors'])) {
            adminItems.push({
                title: 'Gestion Médecins',
                href: '/admin/doctors',
                icon: Stethoscope,
            });
        }

        // Créneaux Horaires
        if (hasAnyPermission(['manage_appointments', 'manage_time_slots'])) {
            adminItems.push({
                title: 'Créneaux Horaires',
                href: '/admin/time-slots',
                icon: Clock,
            });
        }

        // Documents
        if (hasAnyPermission(['view_documents', 'manage_documents', 'upload_documents'])) {
            adminItems.push({
                title: 'Documents Patients',
                href: '/admin/documents',
                icon: FileText,
            });
        }

        if (adminItems.length > 0) {
            items.push({
                title: 'Administration',
                icon: UserCog,
                items: adminItems,
            });
        }
    }

    // Medical Section - For doctors and admins
    if (isAdmin.value || hasAnyPermission(['view_medical_records', 'manage_medical_records', 'create_prescriptions'])) {
        const medicalItems: NavItem[] = [];

        // Dossiers Médicaux
        if (hasAnyPermission(['view_medical_records', 'manage_medical_records'])) {
            medicalItems.push({
                title: 'Dossiers Médicaux',
                href: '/admin/medical-records',
                icon: FileHeart,
            });
        }

        // Ordonnances
        if (hasAnyPermission(['create_prescriptions', 'view_prescriptions'])) {
            medicalItems.push({
                title: 'Ordonnances',
                href: '/admin/prescriptions',
                icon: Pill,
            });
        }

        // Certificats Médicaux
        if (hasAnyPermission(['create_certificates', 'view_certificates'])) {
            medicalItems.push({
                title: 'Certificats Médicaux',
                href: '/admin/medical-certificates',
                icon: FileCheck,
            });
        }

        // Modèles d'Ordonnances
        if (hasAnyPermission(['create_prescriptions', 'view_prescriptions'])) {
            medicalItems.push({
                title: 'Modèles d\'Ordonnances',
                href: '/admin/prescription-templates',
                icon: FileStack,
            });
        }

        // Historique Patient
        if (hasAnyPermission(['view_patients', 'view_medical_records'])) {
            medicalItems.push({
                title: 'Historique Patient',
                href: '/admin/patient-history',
                icon: History,
            });
        }

        if (medicalItems.length > 0) {
            items.push({
                title: 'Médical',
                icon: Stethoscope,
                items: medicalItems,
            });
        }
    }

    // Billing Section - For admins and billing staff
    if (isAdmin.value || hasAnyPermission(['view_invoices', 'manage_invoices', 'manage_payments'])) {
        const billingItems: NavItem[] = [];

        // Factures
        if (hasAnyPermission(['view_invoices', 'manage_invoices'])) {
            billingItems.push({
                title: 'Factures',
                href: '/admin/invoices',
                icon: Receipt,
            });
        }

        if (billingItems.length > 0) {
            items.push({
                title: 'Facturation',
                icon: Receipt,
                items: billingItems,
            });
        }
    }

    // Inventory & Operations
    if (isAdmin.value || hasAnyPermission(['view_inventory', 'manage_inventory'])) {
        const operationsItems: NavItem[] = [];

        // Inventaire Médical
        if (hasAnyPermission(['view_inventory', 'manage_inventory'])) {
            operationsItems.push({
                title: 'Inventaire Médical',
                href: '/admin/inventory',
                icon: Package,
            });
        }

        // Salle d'Attente
        if (hasAnyPermission(['view_appointments', 'manage_appointments'])) {
            operationsItems.push({
                title: 'Salle d\'Attente',
                href: '/admin/waiting-room',
                icon: UserCheck,
            });
        }

        if (operationsItems.length > 0) {
            items.push({
                title: 'Opérations',
                icon: Activity,
                items: operationsItems,
            });
        }
    }

    // Security & Compliance
    if (isAdmin.value || hasAnyPermission(['view_access_logs', 'manage_data_retention'])) {
        const securityItems: NavItem[] = [];

        // Logs d'Accès
        if (hasAnyPermission(['view_access_logs'])) {
            securityItems.push({
                title: 'Logs d\'Accès',
                href: '/admin/access-logs',
                icon: Shield,
            });
        }

        // Consentements Patients
        if (hasAnyPermission(['view_patients', 'manage_consents'])) {
            securityItems.push({
                title: 'Consentements',
                href: '/admin/patient-consents',
                icon: FileCheck,
            });
        }

        // Politiques de Conservation
        if (isAdmin.value || hasAnyPermission(['manage_data_retention'])) {
            securityItems.push({
                title: 'Conservation Données',
                href: '/admin/data-retention',
                icon: FileText,
            });
        }

        if (securityItems.length > 0) {
            items.push({
                title: 'Sécurité & RGPD',
                icon: Shield,
                items: securityItems,
            });
        }
    }

    return items;
});

const footerNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [];

    if (isAdmin.value || hasPermission('manage_settings')) {
        items.push({
            title: 'Paramètres',
            href: '/admin/settings',
            icon: Settings,
        });
    }

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppAppointmentLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
