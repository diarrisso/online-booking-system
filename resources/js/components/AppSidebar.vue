<script setup lang="ts">
import AppAppointmentLogo from '@/components/appointment/AppAppointmentLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { useTranslation } from '@/composables/features/useI18n';
import { usePermissions } from '@/composables/features/usePermissions';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Activity,
    Ambulance,
    Baby,
    BarChart3,
    Bed,
    Brain,
    CalendarClock,
    CalendarDays,
    ClipboardCheck,
    ClipboardList,
    Clock,
    Database,
    FileCheck,
    FileHeart,
    FileStack,
    FileText,
    History,
    Hospital,
    LayoutDashboard,
    MessageSquare,
    Package,
    Pill,
    QrCode,
    Receipt,
    ScanLine,
    Settings,
    Shield,
    Stethoscope,
    Syringe,
    User,
    UserCheck,
    UserCog,
    Users,
    Video,
} from 'lucide-vue-next';
import { computed } from 'vue';

// ✨ Wayfinder imports - Type-safe routes
import { index as appointmentsIndex } from '@/actions/App/Http/Controllers/Admin/AppointmentController';
import { index as dashboardIndex } from '@/actions/App/Http/Controllers/Admin/DashboardController';
import { index as doctorsIndex } from '@/actions/App/Http/Controllers/Admin/DoctorController';
import { index as intakeFormsIndex } from '@/actions/App/Http/Controllers/Admin/IntakeFormManagementController';
import { index as invoicesIndex } from '@/actions/App/Http/Controllers/Admin/InvoiceController';
import { index as certificatesIndex } from '@/actions/App/Http/Controllers/Admin/MedicalCertificateController';
import { index as inventoryIndex } from '@/actions/App/Http/Controllers/Admin/MedicalInventoryController';
import { index as medicalRecordsIndex } from '@/actions/App/Http/Controllers/Admin/MedicalRecordController';
import { index as patientsIndex } from '@/actions/App/Http/Controllers/Admin/PatientController';
import { indexAll as documentsIndexAll } from '@/actions/App/Http/Controllers/Admin/PatientDocumentController';
import { show as patientRegistrationQR } from '@/actions/App/Http/Controllers/Admin/PatientRegistrationQRController';
import { index as prescriptionsIndex } from '@/actions/App/Http/Controllers/Admin/PrescriptionController';
import { index as prescriptionTemplatesIndex } from '@/actions/App/Http/Controllers/Admin/PrescriptionTemplateController';
import { index as staffAttendanceIndex } from '@/actions/App/Http/Controllers/Admin/StaffAttendanceController';
import { index as staffIndex } from '@/actions/App/Http/Controllers/Admin/StaffController';
import { index as staffLeavesIndex } from '@/actions/App/Http/Controllers/Admin/StaffLeaveController';
import { index as staffSchedulesIndex } from '@/actions/App/Http/Controllers/Admin/StaffScheduleController';
import { index as timeSlotsIndex } from '@/actions/App/Http/Controllers/Admin/TimeSlotController';
import { index as waitingRoomIndex } from '@/actions/App/Http/Controllers/Admin/WaitingRoomController';

const { hasPermission, hasAnyPermission, isAdmin, hasRole } = usePermissions();
const { t } = useTranslation();
const page = usePage();

// Get application settings for feature flags
const applicationSettings = computed(() => page.props.applicationSettings as any);
const isClinic = computed(() => applicationSettings.value?.facility_type === 'clinic');
const enableHospitalizations = computed(() => applicationSettings.value?.enable_hospitalizations && isClinic.value);
const enableOperatingRooms = computed(() => applicationSettings.value?.enable_operating_rooms && isClinic.value);
const enableDeliveryRooms = computed(() => applicationSettings.value?.enable_delivery_rooms && isClinic.value);
const enableEmergencyRooms = computed(() => applicationSettings.value?.enable_emergency_rooms && isClinic.value);
const enableInventory = computed(() => applicationSettings.value?.enable_inventory);

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [];

    // ═══════════════════════════════════════════════════════════
    // 👨‍💼 ADMIN INTERFACE (CHECK FIRST - highest priority)
    // ═══════════════════════════════════════════════════════════
    if (isAdmin.value) {
        const adminItems: NavItem[] = [];

        // Dashboard Admin
        if (isAdmin.value || hasPermission('view_statistics')) {
            adminItems.push({
                title: t('ui.sidebar.admin_dashboard'),
                href: dashboardIndex.url(), // ✨ Wayfinder
                icon: BarChart3,
            });
        }

        // Rendez-vous
        if (hasAnyPermission(['view_appointments', 'manage_appointments'])) {
            adminItems.push({
                title: t('ui.sidebar.manage_appointments'),
                href: appointmentsIndex.url(), // ✨ Wayfinder
                icon: ClipboardList,
            });
        }

        // Patients
        if (hasAnyPermission(['view_patients', 'manage_patients', 'create_patients'])) {
            adminItems.push({
                title: t('ui.sidebar.manage_patients'),
                href: patientsIndex.url(), // ✨ Wayfinder
                icon: Users,
            });
        }

        // Médecins
        if (hasAnyPermission(['view_doctors', 'manage_doctors'])) {
            adminItems.push({
                title: t('ui.sidebar.manage_doctors'),
                href: doctorsIndex.url(), // ✨ Wayfinder
                icon: Stethoscope,
            });
        }

        // Personnel (RH Section)
        if (isAdmin.value) {
            adminItems.push({
                title: 'Personnel',
                href: staffIndex.url(), // ✨ Wayfinder
                icon: UserCheck,
            });
            adminItems.push({
                title: 'Congés',
                href: staffLeavesIndex.url(), // ✨ Wayfinder
                icon: CalendarClock,
            });
            adminItems.push({
                title: 'Présences',
                href: staffAttendanceIndex.url(), // ✨ Wayfinder
                icon: ClipboardCheck,
            });
            adminItems.push({
                title: 'Plannings',
                href: staffSchedulesIndex.url(), // ✨ Wayfinder
                icon: CalendarDays,
            });
        }

        // Créneaux Horaires
        if (hasAnyPermission(['manage_appointments', 'manage_time_slots'])) {
            adminItems.push({
                title: t('ui.sidebar.time_slots'),
                href: timeSlotsIndex.url(), // ✨ Wayfinder
                icon: Clock,
            });
        }

        // Documents
        if (hasAnyPermission(['view_documents', 'manage_documents', 'upload_documents'])) {
            adminItems.push({
                title: t('ui.sidebar.patient_documents'),
                href: documentsIndexAll.url(), // ✨ Wayfinder
                icon: FileText,
            });
        }

        if (adminItems.length > 0) {
            items.push({
                title: t('ui.sidebar.administration'),
                icon: UserCog,
                items: adminItems,
            });
        }

        // Medical Section - ONLY for admins
        const medicalItems: NavItem[] = [];

        // Dossiers Médicaux
        if (hasAnyPermission(['view_medical_records', 'manage_medical_records'])) {
            medicalItems.push({
                title: t('ui.sidebar.medical_records'),
                href: medicalRecordsIndex.url(), // ✨ Wayfinder
                icon: FileHeart,
            });
        }

        // Formulaires d'Admission
        if (hasAnyPermission(['view_medical_records', 'manage_medical_records'])) {
            medicalItems.push({
                title: t('ui.sidebar.intake_forms'),
                href: intakeFormsIndex.url(), // ✨ Wayfinder
                icon: ClipboardList,
            });
        }

        // QR Code Inscription Patient
        if (isAdmin.value) {
            medicalItems.push({
                title: 'QR Code Inscription',
                href: patientRegistrationQR.url(), // ✨ Wayfinder
                icon: QrCode,
            });
        }

        // Ordonnances
        if (hasAnyPermission(['create_prescriptions', 'view_prescriptions'])) {
            medicalItems.push({
                title: t('ui.sidebar.prescriptions'),
                href: prescriptionsIndex.url(), // ✨ Wayfinder
                icon: Pill,
            });
        }

        // Certificats Médicaux
        if (hasAnyPermission(['create_certificates', 'view_certificates'])) {
            medicalItems.push({
                title: t('ui.sidebar.medical_certificates'),
                href: certificatesIndex.url(), // ✨ Wayfinder
                icon: FileCheck,
            });
        }

        // Modèles d'Ordonnances
        if (hasAnyPermission(['create_prescriptions', 'view_prescriptions'])) {
            medicalItems.push({
                title: t('ui.sidebar.prescription_templates'),
                href: prescriptionTemplatesIndex.url(), // ✨ Wayfinder
                icon: FileStack,
            });
        }

        // Historique Patient - Redirect to patients list
        if (hasAnyPermission(['view_patients', 'view_medical_records'])) {
            medicalItems.push({
                title: t('ui.sidebar.patient_history'),
                href: patientsIndex.url(), // ✨ Wayfinder (réutilisé)
                icon: History,
            });
        }

        if (medicalItems.length > 0) {
            items.push({
                title: t('ui.sidebar.medical'),
                icon: Stethoscope,
                items: medicalItems,
            });
        }

        // Billing Section - For admins
        const billingItems: NavItem[] = [];

        // Factures
        if (hasAnyPermission(['view_invoices', 'manage_invoices'])) {
            billingItems.push({
                title: t('ui.sidebar.invoices'),
                href: invoicesIndex.url(), // ✨ Wayfinder
                icon: Receipt,
            });
        }

        if (billingItems.length > 0) {
            items.push({
                title: t('ui.sidebar.billing'),
                icon: Receipt,
                items: billingItems,
            });
        }

        // Inventory & Operations
        const operationsItems: NavItem[] = [];

        // Inventaire Médical (only if enabled)
        if (enableInventory.value && hasAnyPermission(['view_inventory', 'manage_inventory'])) {
            operationsItems.push({
                title: t('ui.sidebar.medical_inventory'),
                href: inventoryIndex.url(), // ✨ Wayfinder
                icon: Package,
            });
        }

        // Salle d'Attente
        if (hasAnyPermission(['view_appointments', 'manage_appointments'])) {
            operationsItems.push({
                title: t('ui.sidebar.waiting_room'),
                href: waitingRoomIndex.url(), // ✨ Wayfinder
                icon: UserCheck,
            });
        }

        if (operationsItems.length > 0) {
            items.push({
                title: t('ui.sidebar.operations'),
                icon: Activity,
                items: operationsItems,
            });
        }

        // Clinic Features Section (Hospitalizations, Operating Rooms, Deliveries, Emergency)
        // Only show if at least one clinic feature is enabled
        const clinicItems: NavItem[] = [];

        // Hospitalisations (only if enabled in settings)
        if (isAdmin.value && enableHospitalizations.value) {
            clinicItems.push({
                title: 'Hospitalisations',
                href: route('admin.hospitalizations.index'),
                icon: Bed,
            });
        }

        // Salles d'Opération (only if enabled in settings)
        if (isAdmin.value && enableOperatingRooms.value) {
            clinicItems.push({
                title: 'Bloc Opératoire',
                href: route('admin.operating-rooms.schedule'),
                icon: Syringe,
            });
        }

        // Salles d'Accouchement (only if enabled in settings)
        if (isAdmin.value && enableDeliveryRooms.value) {
            clinicItems.push({
                title: 'Maternité',
                href: route('admin.delivery-rooms.deliveries'),
                icon: Baby,
            });
        }

        // Service des Urgences (only if enabled in settings)
        if (isAdmin.value && enableEmergencyRooms.value) {
            clinicItems.push({
                title: 'Urgences',
                href: route('admin.emergency.triage'),
                icon: Ambulance,
            });
        }

        // Gestion des Tarifs (always shown for admins)
        if (isAdmin.value) {
            clinicItems.push({
                title: 'Tarification',
                href: route('admin.pricing.index'),
                icon: Receipt,
            });
        }

        if (clinicItems.length > 0) {
            items.push({
                title: 'Clinique',
                icon: Hospital,
                items: clinicItems,
            });
        }

        // Data Management Section (Import/Export)
        const dataManagementItems: NavItem[] = [];

        // Import/Export
        if (isAdmin.value) {
            dataManagementItems.push({
                title: 'Import & Export',
                href: route('admin.data-management.index'),
                icon: Database,
            });
        }

        if (dataManagementItems.length > 0) {
            items.push({
                title: 'Gestion des Données',
                icon: Database,
                items: dataManagementItems,
            });
        }

        // Security & Compliance
        const securityItems: NavItem[] = [];

        // Logs d'Accès
        if (hasAnyPermission(['view_access_logs'])) {
            securityItems.push({
                title: t('ui.sidebar.access_logs'),
                href: '/admin/access-logs', // TODO: Migrate when controller exists
                icon: Shield,
            });
        }

        // Consentements Patients
        if (hasAnyPermission(['view_patients', 'manage_consents'])) {
            securityItems.push({
                title: t('ui.sidebar.consents'),
                href: '/admin/patient-consents', // TODO: Migrate when controller exists
                icon: FileCheck,
            });
        }

        // Politiques de Conservation
        if (isAdmin.value || hasAnyPermission(['manage_data_retention'])) {
            securityItems.push({
                title: t('ui.sidebar.data_retention'),
                href: '/admin/data-retention', // TODO: Migrate when controller exists
                icon: FileText,
            });
        }

        if (securityItems.length > 0) {
            items.push({
                title: t('ui.sidebar.security_gdpr'),
                icon: Shield,
                items: securityItems,
            });
        }

        // External Partners Section
        const partnersItems: NavItem[] = [];

        // External Partners Management
        if (isAdmin.value) {
            partnersItems.push({
                title: 'Gestion des Partenaires',
                href: route('admin.partners.index'),
                icon: Activity,
            });
        }

        if (partnersItems.length > 0) {
            items.push({
                title: 'Partenaires Externes',
                icon: Activity,
                items: partnersItems,
            });
        }

        // AI & Analytics Section
        const aiItems: NavItem[] = [];

        // Medical AI Assistant
        if (isAdmin.value) {
            aiItems.push({
                title: 'Assistant Médical IA',
                href: route('admin.medical-ai.index'),
                icon: Brain,
            });
            aiItems.push({
                title: 'Analyse Images Médicales',
                href: route('admin.medical-ai.image-analysis'),
                icon: ScanLine,
            });
            aiItems.push({
                title: 'Historique Analyses',
                href: route('admin.medical-ai.analyses.list'),
                icon: History,
            });
        }

        if (aiItems.length > 0) {
            items.push({
                title: 'IA & Analytique',
                icon: Brain,
                items: aiItems,
            });
        }

        // Early return for admins - they have complete menu
        return items;
    }

    // ═══════════════════════════════════════════════════════════
    // 🩺 DOCTOR INTERFACE (only if NOT admin)
    // ═══════════════════════════════════════════════════════════
    else if (hasRole('doctor')) {
        // Doctor Dashboard
        items.push({
            title: 'Tableau de Bord',
            href: route('doctor.dashboard'),
            icon: LayoutDashboard,
        });

        // Doctor Patients
        items.push({
            title: 'Mes Patients',
            href: route('doctor.patients.index'),
            icon: Users,
        });

        // Doctor Appointments
        items.push({
            title: 'Mes Rendez-vous',
            href: route('doctor.appointments.index'),
            icon: ClipboardList,
        });

        // Doctor Waiting Room
        items.push({
            title: "Salle d'attente",
            href: route('doctor.waiting-room'),
            icon: UserCheck,
        });

        // Doctor Profile & Communication Section
        items.push({
            title: 'Mon Espace',
            icon: User,
            items: [
                {
                    title: 'Mon Profil',
                    href: route('doctor.profile.show'),
                    icon: User,
                },
                {
                    title: 'Messages',
                    href: route('doctor.messages.index'),
                    icon: MessageSquare,
                },
                {
                    title: 'Vidéo Conférences',
                    href: route('doctor.video-conferences.index'),
                    icon: Video,
                },
            ],
        });

        // Early return for doctors - they don't see admin menus
        return items;
    }

    // ═══════════════════════════════════════════════════════════
    // 🧑‍⚕️ PATIENT INTERFACE (only if NOT admin and NOT doctor)
    // ═══════════════════════════════════════════════════════════
    else if (hasRole('patient')) {
        // Patient Dashboard/Profile (main page with health overview)
        items.push({
            title: 'Mon Espace Patient',
            href: route('patient.profile'),
            icon: LayoutDashboard,
        });

        // Patient Documents Section
        items.push({
            title: 'Mes Documents',
            icon: FileText,
            items: [
                {
                    title: 'Tous mes documents',
                    href: route('patient.documents'),
                    icon: FileStack,
                },
                {
                    title: 'Ordonnances',
                    href: route('patient.profile') + '#documents',
                    icon: Pill,
                },
                {
                    title: "Résultats d'analyse",
                    href: route('patient.profile') + '#documents',
                    icon: FileHeart,
                },
            ],
        });

        // Patient Appointments
        items.push({
            title: 'Mes Rendez-vous',
            href: route('patient.appointments'),
            icon: ClipboardList,
        });

        // Patient Video Conferences
        items.push({
            title: 'Vidéo Consultations',
            href: route('patient.video-conferences.index'),
            icon: Video,
        });

        // Patient Invoices
        items.push({
            title: 'Mes Factures',
            href: route('patient.invoices'),
            icon: Receipt,
        });

        // Patient Communication
        items.push({
            title: 'Communication',
            icon: MessageSquare,
            items: [
                {
                    title: 'Messages',
                    href: route('patient.messages'),
                    icon: MessageSquare,
                },
                {
                    title: 'Mon Médecin',
                    href: route('patient.profile') + '#doctor',
                    icon: Stethoscope,
                },
            ],
        });

        // Patient Family
        items.push({
            title: 'Ma Famille',
            href: route('patient.family'),
            icon: Users,
        });

        // Patient Intake Form
        items.push({
            title: "Formulaire d'admission",
            href: route('patient.intake-form.index'),
            icon: ClipboardCheck,
        });

        // Patient Consents (GDPR)
        items.push({
            title: 'Mes Consentements',
            href: route('patient.consents.index'),
            icon: Shield,
        });

        // Early return for patients - they don't see admin menus
        return items;
    }

    return items;
});

const footerNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [];

    if (isAdmin.value || hasPermission('manage_settings')) {
        items.push({
            title: t('ui.sidebar.settings'),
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
