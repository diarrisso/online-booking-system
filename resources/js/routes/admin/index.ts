import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import appointments from './appointments'
import patients from './patients'
import documents from './documents'
import doctors from './doctors'
import timeSlots from './time-slots'
import settings from './settings'
import medicalRecords from './medical-records'
import invoices from './invoices'
import recurringInvoices from './recurring-invoices'
import prescriptions from './prescriptions'
import medicalCertificates from './medical-certificates'
import prescriptionTemplates from './prescription-templates'
import accessLogs from './access-logs'
import patientConsents from './patient-consents'
import dataRetention from './data-retention'
import waitingRoom from './waiting-room'
import inventory from './inventory'
import suppliers from './suppliers'
import payments from './payments'
import notificationPreferences from './notification-preferences'
import gdpr from './gdpr'
import accounting from './accounting'
/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
* @see app/Http/Controllers/Admin/DashboardController.php:29
* @route '/admin/dashboard'
*/
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/admin/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
* @see app/Http/Controllers/Admin/DashboardController.php:29
* @route '/admin/dashboard'
*/
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
* @see app/Http/Controllers/Admin/DashboardController.php:29
* @route '/admin/dashboard'
*/
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
* @see app/Http/Controllers/Admin/DashboardController.php:29
* @route '/admin/dashboard'
*/
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Admin\DashboardController::statistics
* @see app/Http/Controllers/Admin/DashboardController.php:174
* @route '/admin/statistics'
*/
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
})

statistics.definition = {
    methods: ["get","head"],
    url: '/admin/statistics',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\DashboardController::statistics
* @see app/Http/Controllers/Admin/DashboardController.php:174
* @route '/admin/statistics'
*/
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\DashboardController::statistics
* @see app/Http/Controllers/Admin/DashboardController.php:174
* @route '/admin/statistics'
*/
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Admin\DashboardController::statistics
* @see app/Http/Controllers/Admin/DashboardController.php:174
* @route '/admin/statistics'
*/
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
})

const admin = {
    dashboard: Object.assign(dashboard, dashboard),
    statistics: Object.assign(statistics, statistics),
    appointments: Object.assign(appointments, appointments),
    patients: Object.assign(patients, patients),
    documents: Object.assign(documents, documents),
    doctors: Object.assign(doctors, doctors),
    timeSlots: Object.assign(timeSlots, timeSlots),
    settings: Object.assign(settings, settings),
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
    payments: Object.assign(payments, payments),
    notificationPreferences: Object.assign(notificationPreferences, notificationPreferences),
    gdpr: Object.assign(gdpr, gdpr),
    accounting: Object.assign(accounting, accounting),
}

export default admin