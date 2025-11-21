import { applyUrlDefaults, queryParams, type RouteDefinition, type RouteQueryOptions } from './../../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/laboratory/results'
 */
const submitResults79c41e21fdb03a8c2d95cd42a4525853 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitResults79c41e21fdb03a8c2d95cd42a4525853.url(options),
    method: 'post',
});

submitResults79c41e21fdb03a8c2d95cd42a4525853.definition = {
    methods: ['post'],
    url: '/api/external/laboratory/results',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/laboratory/results'
 */
submitResults79c41e21fdb03a8c2d95cd42a4525853.url = (options?: RouteQueryOptions) => {
    return submitResults79c41e21fdb03a8c2d95cd42a4525853.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/laboratory/results'
 */
submitResults79c41e21fdb03a8c2d95cd42a4525853.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitResults79c41e21fdb03a8c2d95cd42a4525853.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
const submitResults856a7a534f68f2b581ce25c3c7592617 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitResults856a7a534f68f2b581ce25c3c7592617.url(options),
    method: 'post',
});

submitResults856a7a534f68f2b581ce25c3c7592617.definition = {
    methods: ['post'],
    url: '/api/external/imaging/results',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
submitResults856a7a534f68f2b581ce25c3c7592617.url = (options?: RouteQueryOptions) => {
    return submitResults856a7a534f68f2b581ce25c3c7592617.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::submitResults
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:27
 * @route '/api/external/imaging/results'
 */
submitResults856a7a534f68f2b581ce25c3c7592617.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submitResults856a7a534f68f2b581ce25c3c7592617.url(options),
    method: 'post',
});

export const submitResults = {
    '/api/external/laboratory/results': submitResults79c41e21fdb03a8c2d95cd42a4525853,
    '/api/external/imaging/results': submitResults856a7a534f68f2b581ce25c3c7592617,
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
const getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.url(options),
    method: 'get',
});

getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.definition = {
    methods: ['get', 'head'],
    url: '/api/external/laboratory/orders/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.url = (options?: RouteQueryOptions) => {
    return getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/pending'
 */
getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
const getPendingOrders44f430655fa8c59c6cd43823452e506e = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingOrders44f430655fa8c59c6cd43823452e506e.url(options),
    method: 'get',
});

getPendingOrders44f430655fa8c59c6cd43823452e506e.definition = {
    methods: ['get', 'head'],
    url: '/api/external/imaging/orders/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
getPendingOrders44f430655fa8c59c6cd43823452e506e.url = (options?: RouteQueryOptions) => {
    return getPendingOrders44f430655fa8c59c6cd43823452e506e.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
getPendingOrders44f430655fa8c59c6cd43823452e506e.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingOrders44f430655fa8c59c6cd43823452e506e.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingOrders
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/imaging/orders/pending'
 */
getPendingOrders44f430655fa8c59c6cd43823452e506e.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPendingOrders44f430655fa8c59c6cd43823452e506e.url(options),
    method: 'head',
});

export const getPendingOrders = {
    '/api/external/laboratory/orders/pending': getPendingOrdersb5292e7ef5a78164f16ac6c75654e42b,
    '/api/external/imaging/orders/pending': getPendingOrders44f430655fa8c59c6cd43823452e506e,
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateOrderStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
export const updateOrderStatus = (
    args: { orderId: string | number } | [orderId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateOrderStatus.url(args, options),
    method: 'patch',
});

updateOrderStatus.definition = {
    methods: ['patch'],
    url: '/api/external/laboratory/orders/{orderId}/status',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateOrderStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
updateOrderStatus.url = (args: { orderId: string | number } | [orderId: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { orderId: args };
    }

    if (Array.isArray(args)) {
        args = {
            orderId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        orderId: args.orderId,
    };

    return updateOrderStatus.definition.url.replace('{orderId}', parsedArgs.orderId.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::updateOrderStatus
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/orders/{orderId}/status'
 */
updateOrderStatus.patch = (
    args: { orderId: string | number } | [orderId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateOrderStatus.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPatientInfo
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
export const getPatientInfo = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getPatientInfo.url(args, options),
    method: 'get',
});

getPatientInfo.definition = {
    methods: ['get', 'head'],
    url: '/api/external/laboratory/patients/{identifier}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPatientInfo
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
getPatientInfo.url = (args: { identifier: string | number } | [identifier: string | number] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { identifier: args };
    }

    if (Array.isArray(args)) {
        args = {
            identifier: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        identifier: args.identifier,
    };

    return getPatientInfo.definition.url.replace('{identifier}', parsedArgs.identifier.toString()).replace(/\/+$/, '') + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPatientInfo
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
getPatientInfo.get = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: getPatientInfo.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPatientInfo
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/laboratory/patients/{identifier}'
 */
getPatientInfo.head = (
    args: { identifier: string | number } | [identifier: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: getPatientInfo.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispensePrescription
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
export const dispensePrescription = (
    args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispensePrescription.url(args, options),
    method: 'post',
});

dispensePrescription.definition = {
    methods: ['post'],
    url: '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispensePrescription
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
dispensePrescription.url = (
    args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { prescriptionId: args };
    }

    if (Array.isArray(args)) {
        args = {
            prescriptionId: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        prescriptionId: args.prescriptionId,
    };

    return (
        dispensePrescription.definition.url.replace('{prescriptionId}', parsedArgs.prescriptionId.toString()).replace(/\/+$/, '') +
        queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::dispensePrescription
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/{prescriptionId}/dispense'
 */
dispensePrescription.post = (
    args: { prescriptionId: string | number } | [prescriptionId: string | number] | string | number,
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: dispensePrescription.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingPrescriptions
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
export const getPendingPrescriptions = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingPrescriptions.url(options),
    method: 'get',
});

getPendingPrescriptions.definition = {
    methods: ['get', 'head'],
    url: '/api/external/pharmacy/prescriptions/pending',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingPrescriptions
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
getPendingPrescriptions.url = (options?: RouteQueryOptions) => {
    return getPendingPrescriptions.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingPrescriptions
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
getPendingPrescriptions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPendingPrescriptions.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Api\External\LaboratoryController::getPendingPrescriptions
 * @see app/Http/Controllers/Api/External/LaboratoryController.php:0
 * @route '/api/external/pharmacy/prescriptions/pending'
 */
getPendingPrescriptions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPendingPrescriptions.url(options),
    method: 'head',
});

const LaboratoryController = { submitResults, getPendingOrders, updateOrderStatus, getPatientInfo, dispensePrescription, getPendingPrescriptions };

export default LaboratoryController;
