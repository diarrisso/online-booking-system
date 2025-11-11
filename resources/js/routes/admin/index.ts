import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
import accessLogs from './access-logs';
import accounting from './accounting';
import apiKeys from './api-keys';
import appointments from './appointments';
import dataManagement from './data-management';
import dataRetention from './data-retention';
import deliveryRooms from './delivery-rooms';
import doctors from './doctors';
import documents from './documents';
import emergency from './emergency';
import gdpr from './gdpr';
import hospitalizations from './hospitalizations';
import intakeForms from './intake-forms';
import inventory from './inventory';
import invoices from './invoices';
import medicalAi from './medical-ai';
import medicalCertificates from './medical-certificates';
import medicalRecords from './medical-records';
import notificationPreferences from './notification-preferences';
import operatingRooms from './operating-rooms';
import partners from './partners';
import patientConsents from './patient-consents';
import patients from './patients';
import payments from './payments';
import prescriptionTemplates from './prescription-templates';
import prescriptions from './prescriptions';
import pricing from './pricing';
import recurringInvoices from './recurring-invoices';
import settings from './settings';
import staff from './staff';
import staffAttendance from './staff-attendance';
import staffLeaves from './staff-leaves';
import staffSchedules from './staff-schedules';
import suppliers from './suppliers';
import timeSlots from './time-slots';
import waitingRoom from './waiting-room';
/**
 * @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:26
 * @route '/admin/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/admin/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:26
 * @route '/admin/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:26
 * @route '/admin/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:26
 * @route '/admin/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\DashboardController::statistics
 * @see app/Http/Controllers/Admin/DashboardController.php:246
 * @route '/admin/statistics'
 */
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

statistics.definition = {
    methods: ['get', 'head'],
    url: '/admin/statistics',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\DashboardController::statistics
 * @see app/Http/Controllers/Admin/DashboardController.php:246
 * @route '/admin/statistics'
 */
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\DashboardController::statistics
 * @see app/Http/Controllers/Admin/DashboardController.php:246
 * @route '/admin/statistics'
 */
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\DashboardController::statistics
 * @see app/Http/Controllers/Admin/DashboardController.php:246
 * @route '/admin/statistics'
 */
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::patientRegistrationQr
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
export const patientRegistrationQr = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patientRegistrationQr.url(options),
    method: 'get',
});

patientRegistrationQr.definition = {
    methods: ['get', 'head'],
    url: '/admin/patient-registration-qr',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::patientRegistrationQr
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
patientRegistrationQr.url = (options?: RouteQueryOptions) => {
    return patientRegistrationQr.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::patientRegistrationQr
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
patientRegistrationQr.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: patientRegistrationQr.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PatientRegistrationQRController::patientRegistrationQr
 * @see app/Http/Controllers/Admin/PatientRegistrationQRController.php:14
 * @route '/admin/patient-registration-qr'
 */
patientRegistrationQr.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: patientRegistrationQr.url(options),
    method: 'head',
});

const admin = {
    dashboard: Object.assign(dashboard, dashboard),
    statistics: Object.assign(statistics, statistics),
    appointments: Object.assign(appointments, appointments),
    patients: Object.assign(patients, patients),
    documents: Object.assign(documents, documents),
    doctors: Object.assign(doctors, doctors),
    staff: Object.assign(staff, staff),
    staffSchedules: Object.assign(staffSchedules, staffSchedules),
    staffLeaves: Object.assign(staffLeaves, staffLeaves),
    staffAttendance: Object.assign(staffAttendance, staffAttendance),
    timeSlots: Object.assign(timeSlots, timeSlots),
    settings: Object.assign(settings, settings),
    pricing: Object.assign(pricing, pricing),
    dataManagement: Object.assign(dataManagement, dataManagement),
    medicalRecords: Object.assign(medicalRecords, medicalRecords),
    invoices: Object.assign(invoices, invoices),
    recurringInvoices: Object.assign(recurringInvoices, recurringInvoices),
    prescriptions: Object.assign(prescriptions, prescriptions),
    medicalCertificates: Object.assign(medicalCertificates, medicalCertificates),
    prescriptionTemplates: Object.assign(prescriptionTemplates, prescriptionTemplates),
    accessLogs: Object.assign(accessLogs, accessLogs),
    patientConsents: Object.assign(patientConsents, patientConsents),
    dataRetention: Object.assign(dataRetention, dataRetention),
    waitingRoom: Object.assign(waitingRoom, waitingRoom),
    inventory: Object.assign(inventory, inventory),
    suppliers: Object.assign(suppliers, suppliers),
    partners: Object.assign(partners, partners),
    payments: Object.assign(payments, payments),
    notificationPreferences: Object.assign(notificationPreferences, notificationPreferences),
    gdpr: Object.assign(gdpr, gdpr),
    accounting: Object.assign(accounting, accounting),
    intakeForms: Object.assign(intakeForms, intakeForms),
    hospitalizations: Object.assign(hospitalizations, hospitalizations),
    operatingRooms: Object.assign(operatingRooms, operatingRooms),
    deliveryRooms: Object.assign(deliveryRooms, deliveryRooms),
    emergency: Object.assign(emergency, emergency),
    patientRegistrationQr: Object.assign(patientRegistrationQr, patientRegistrationQr),
    medicalAi: Object.assign(medicalAi, medicalAi),
    apiKeys: Object.assign(apiKeys, apiKeys),
};

export default admin;
