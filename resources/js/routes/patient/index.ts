import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
import appointments40eafc from './appointments';
import documentsC2fd24 from './documents';
import family98dffa from './family';
import intakeForm from './intake-form';
import messages4ba6e9 from './messages';
import password from './password';
import profile937a89 from './profile';
import videoConferences from './video-conferences';
/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

dashboard.definition = {
    methods: ['get', 'head'],
    url: '/patient/dashboard',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::dashboard
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:22
 * @route '/patient/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::profile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:127
 * @route '/patient/profile'
 */
export const profile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
});

profile.definition = {
    methods: ['get', 'head'],
    url: '/patient/profile',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::profile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:127
 * @route '/patient/profile'
 */
profile.url = (options?: RouteQueryOptions) => {
    return profile.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::profile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:127
 * @route '/patient/profile'
 */
profile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Patient\PatientDashboardController::profile
 * @see app/Http/Controllers/Patient/PatientDashboardController.php:127
 * @route '/patient/profile'
 */
profile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: profile.url(options),
    method: 'head',
});

/**
 * @see routes/patient.php:24
 * @route '/patient/documents'
 */
export const documents = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: documents.url(options),
    method: 'get',
});

documents.definition = {
    methods: ['get', 'head'],
    url: '/patient/documents',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/patient.php:24
 * @route '/patient/documents'
 */
documents.url = (options?: RouteQueryOptions) => {
    return documents.definition.url + queryParams(options);
};

/**
 * @see routes/patient.php:24
 * @route '/patient/documents'
 */
documents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: documents.url(options),
    method: 'get',
});

/**
 * @see routes/patient.php:24
 * @route '/patient/documents'
 */
documents.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: documents.url(options),
    method: 'head',
});

/**
 * @see routes/patient.php:28
 * @route '/patient/appointments'
 */
export const appointments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
});

appointments.definition = {
    methods: ['get', 'head'],
    url: '/patient/appointments',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/patient.php:28
 * @route '/patient/appointments'
 */
appointments.url = (options?: RouteQueryOptions) => {
    return appointments.definition.url + queryParams(options);
};

/**
 * @see routes/patient.php:28
 * @route '/patient/appointments'
 */
appointments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
});

/**
 * @see routes/patient.php:28
 * @route '/patient/appointments'
 */
appointments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: appointments.url(options),
    method: 'head',
});

/**
 * @see routes/patient.php:32
 * @route '/patient/messages'
 */
export const messages = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
});

messages.definition = {
    methods: ['get', 'head'],
    url: '/patient/messages',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/patient.php:32
 * @route '/patient/messages'
 */
messages.url = (options?: RouteQueryOptions) => {
    return messages.definition.url + queryParams(options);
};

/**
 * @see routes/patient.php:32
 * @route '/patient/messages'
 */
messages.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
});

/**
 * @see routes/patient.php:32
 * @route '/patient/messages'
 */
messages.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: messages.url(options),
    method: 'head',
});

/**
 * @see routes/patient.php:36
 * @route '/patient/family'
 */
export const family = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: family.url(options),
    method: 'get',
});

family.definition = {
    methods: ['get', 'head'],
    url: '/patient/family',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/patient.php:36
 * @route '/patient/family'
 */
family.url = (options?: RouteQueryOptions) => {
    return family.definition.url + queryParams(options);
};

/**
 * @see routes/patient.php:36
 * @route '/patient/family'
 */
family.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: family.url(options),
    method: 'get',
});

/**
 * @see routes/patient.php:36
 * @route '/patient/family'
 */
family.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: family.url(options),
    method: 'head',
});

/**
 * @see routes/patient.php:68
 * @route '/patient/invoices'
 */
export const invoices = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invoices.url(options),
    method: 'get',
});

invoices.definition = {
    methods: ['get', 'head'],
    url: '/patient/invoices',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see routes/patient.php:68
 * @route '/patient/invoices'
 */
invoices.url = (options?: RouteQueryOptions) => {
    return invoices.definition.url + queryParams(options);
};

/**
 * @see routes/patient.php:68
 * @route '/patient/invoices'
 */
invoices.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invoices.url(options),
    method: 'get',
});

/**
 * @see routes/patient.php:68
 * @route '/patient/invoices'
 */
invoices.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: invoices.url(options),
    method: 'head',
});

const patient = {
    dashboard: Object.assign(dashboard, dashboard),
    profile: Object.assign(profile, profile937a89),
    documents: Object.assign(documents, documentsC2fd24),
    appointments: Object.assign(appointments, appointments40eafc),
    messages: Object.assign(messages, messages4ba6e9),
    family: Object.assign(family, family98dffa),
    password: Object.assign(password, password),
    videoConferences: Object.assign(videoConferences, videoConferences),
    invoices: Object.assign(invoices, invoices),
    intakeForm: Object.assign(intakeForm, intakeForm),
};

export default patient;
