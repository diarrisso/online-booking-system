import { queryParams, type RouteDefinition, type RouteQueryOptions } from './../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
export const verify = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

verify.definition = {
    methods: ['get', 'post', 'head'],
    url: '/api/certificates/verify',
} satisfies RouteDefinition<['get', 'post', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.url = (options?: RouteQueryOptions) => {
    return verify.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: verify.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\MedicalCertificateController::verify
 * @see app/Http/Controllers/Admin/MedicalCertificateController.php:256
 * @route '/api/certificates/verify'
 */
verify.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: verify.url(options),
    method: 'head',
});

const certificates = {
    verify: Object.assign(verify, verify),
};

export default certificates;
