<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security Headers Middleware
 *
 * Adds security headers to all HTTP responses to protect against common vulnerabilities:
 * - XSS (Cross-Site Scripting)
 * - Clickjacking
 * - MIME sniffing
 * - Content injection
 *
 * IMPORTANT: Review CSP (Content-Security-Policy) after deployment to ensure
 * all legitimate resources are whitelisted.
 */
class SecurityHeaders
{
    /**
     * Handle an incoming request and add security headers
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking attacks
        $response->headers->set('X-Frame-Options', 'DENY');

        // Prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Enable XSS filter in older browsers
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Control referrer information
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restrict browser features (permissions policy)
        $response->headers->set('Permissions-Policy',
            'camera=(), microphone=(), geolocation=(self), payment=()'
        );

        // Content Security Policy for medical application
        // Start with restrictive policy, then adjust based on actual needs
        $csp = $this->getContentSecurityPolicy();

        // Use report-only mode initially to test without breaking functionality
        if (env('CSP_REPORT_ONLY', false)) {
            $response->headers->set('Content-Security-Policy-Report-Only', $csp);
        } else {
            $response->headers->set('Content-Security-Policy', $csp);
        }

        // HTTP Strict Transport Security (HSTS) - HTTPS only
        // Only add if request is secure (HTTPS)
        if ($request->secure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        return $response;
    }

    /**
     * Build Content Security Policy for medical application
     *
     * Customize based on your actual resource needs
     */
    private function getContentSecurityPolicy(): string
    {
        $isLocal = env('APP_ENV') === 'local';

        // Get Vite dev server port from environment (default: 5173)
        // Support multiple ports (comma-separated) for cases where Vite uses alternate port
        $vitePorts = env('VITE_PORT', '5173,5174');
        $vitePortsArray = array_map('trim', explode(',', $vitePorts));

        // Build script-src directive
        $scriptSrc = "'self' 'unsafe-inline' 'unsafe-eval'";
        if ($isLocal) {
            // Allow Vite dev server in development (supports multiple ports)
            foreach ($vitePortsArray as $port) {
                $scriptSrc .= " http://127.0.0.1:{$port} http://localhost:{$port}";
            }
        }

        // Build style-src directive
        $styleSrc = "'self' 'unsafe-inline'";
        // Always allow Bunny Fonts for typography
        $styleSrc .= ' https://fonts.bunny.net';

        // Build font-src directive
        $fontSrc = "'self' data:";
        // Always allow Bunny Fonts for typography
        $fontSrc .= ' https://fonts.bunny.net';
        if ($isLocal) {
            // Allow Vite dev server fonts in development (for PrimeIcons, etc.)
            foreach ($vitePortsArray as $port) {
                $fontSrc .= " http://127.0.0.1:{$port} http://localhost:{$port}";
            }
        }

        // Build connect-src directive
        $connectSrc = "'self' ws: wss:";
        if ($isLocal) {
            // Allow Vite HMR and dev server connections (supports multiple ports)
            foreach ($vitePortsArray as $port) {
                $connectSrc .= " http://127.0.0.1:{$port} http://localhost:{$port} ws://127.0.0.1:{$port} ws://localhost:{$port}";
            }
        }

        $directives = [
            // Default: only load resources from same origin
            "default-src 'self'",

            // Scripts: allow inline scripts for Inertia.js and Vue + Vite dev in local
            "script-src {$scriptSrc}",

            // Script elements: separate directive for <script> tags
            "script-src-elem {$scriptSrc}",

            // Styles: allow inline styles for Tailwind CSS + Bunny Fonts
            "style-src {$styleSrc}",

            // Style elements: separate directive for <link> and <style> tags
            "style-src-elem {$styleSrc}",

            // Images: allow data URIs (for base64 images) and HTTPS
            "img-src 'self' data: https:",

            // Fonts: allow self, data URIs, and Bunny Fonts
            "font-src {$fontSrc}",

            // AJAX, WebSocket: allow self + WebSocket + Vite HMR in local
            "connect-src {$connectSrc}",

            // Media: only from same origin
            "media-src 'self'",

            // Objects/Embeds: block all
            "object-src 'none'",

            // Base URI: restrict to same origin
            "base-uri 'self'",

            // Forms: only submit to same origin
            "form-action 'self'",

            // Frames: prevent embedding (redundant with X-Frame-Options)
            "frame-ancestors 'none'",
        ];

        // Only add upgrade-insecure-requests in production (breaks Vite dev server)
        if (! $isLocal) {
            $directives[] = 'upgrade-insecure-requests';
        }

        // Add CSP reporting endpoint if configured
        if ($reportUri = env('CSP_REPORT_URI')) {
            $directives[] = "report-uri {$reportUri}";
        }

        return implode('; ', $directives);
    }
}
