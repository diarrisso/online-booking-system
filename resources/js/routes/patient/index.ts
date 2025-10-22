import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import profile937a89 from './profile'
import documentsC2fd24 from './documents'
import appointments40eafc from './appointments'
import messages4ba6e9 from './messages'
import family98dffa from './family'
import password from './password'
/**
* @see \App\Http\Controllers\Patient\PatientDashboardController::profile
* @see app/Http/Controllers/Patient/PatientDashboardController.php:22
* @route '/patient/profile'
*/
export const profile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
})

profile.definition = {
    methods: ["get","head"],
    url: '/patient/profile',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Patient\PatientDashboardController::profile
* @see app/Http/Controllers/Patient/PatientDashboardController.php:22
* @route '/patient/profile'
*/
profile.url = (options?: RouteQueryOptions) => {
    return profile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Patient\PatientDashboardController::profile
* @see app/Http/Controllers/Patient/PatientDashboardController.php:22
* @route '/patient/profile'
*/
profile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profile.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Patient\PatientDashboardController::profile
* @see app/Http/Controllers/Patient/PatientDashboardController.php:22
* @route '/patient/profile'
*/
profile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: profile.url(options),
    method: 'head',
})

/**
* @see routes/patient.php:21
* @route '/patient/documents'
*/
export const documents = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: documents.url(options),
    method: 'get',
})

documents.definition = {
    methods: ["get","head"],
    url: '/patient/documents',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/patient.php:21
* @route '/patient/documents'
*/
documents.url = (options?: RouteQueryOptions) => {
    return documents.definition.url + queryParams(options)
}

/**
* @see routes/patient.php:21
* @route '/patient/documents'
*/
documents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: documents.url(options),
    method: 'get',
})

/**
* @see routes/patient.php:21
* @route '/patient/documents'
*/
documents.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: documents.url(options),
    method: 'head',
})

/**
* @see routes/patient.php:25
* @route '/patient/appointments'
*/
export const appointments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
})

appointments.definition = {
    methods: ["get","head"],
    url: '/patient/appointments',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/patient.php:25
* @route '/patient/appointments'
*/
appointments.url = (options?: RouteQueryOptions) => {
    return appointments.definition.url + queryParams(options)
}

/**
* @see routes/patient.php:25
* @route '/patient/appointments'
*/
appointments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: appointments.url(options),
    method: 'get',
})

/**
* @see routes/patient.php:25
* @route '/patient/appointments'
*/
appointments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: appointments.url(options),
    method: 'head',
})

/**
* @see routes/patient.php:29
* @route '/patient/messages'
*/
export const messages = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
})

messages.definition = {
    methods: ["get","head"],
    url: '/patient/messages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/patient.php:29
* @route '/patient/messages'
*/
messages.url = (options?: RouteQueryOptions) => {
    return messages.definition.url + queryParams(options)
}

/**
* @see routes/patient.php:29
* @route '/patient/messages'
*/
messages.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(options),
    method: 'get',
})

/**
* @see routes/patient.php:29
* @route '/patient/messages'
*/
messages.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: messages.url(options),
    method: 'head',
})

/**
* @see routes/patient.php:33
* @route '/patient/family'
*/
export const family = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: family.url(options),
    method: 'get',
})

family.definition = {
    methods: ["get","head"],
    url: '/patient/family',
} satisfies RouteDefinition<["get","head"]>

/**
* @see routes/patient.php:33
* @route '/patient/family'
*/
family.url = (options?: RouteQueryOptions) => {
    return family.definition.url + queryParams(options)
}

/**
* @see routes/patient.php:33
* @route '/patient/family'
*/
family.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: family.url(options),
    method: 'get',
})

/**
* @see routes/patient.php:33
* @route '/patient/family'
*/
family.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: family.url(options),
    method: 'head',
})

const patient = {
    profile: Object.assign(profile, profile937a89),
    documents: Object.assign(documents, documentsC2fd24),
    appointments: Object.assign(appointments, appointments40eafc),
    messages: Object.assign(messages, messages4ba6e9),
    family: Object.assign(family, family98dffa),
    password: Object.assign(password, password),
}

export default patient