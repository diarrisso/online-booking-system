<?php

namespace App\Http\Controllers\Api\Mobile;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Cabinet Médical - Mobile API",
 *     description="API REST pour l'application mobile de gestion de cabinet médical. Permet aux patients de gérer leurs rendez-vous, documents et profil.",
 *
 *     @OA\Contact(
 *         email="support@cabinet.com",
 *         name="Support Cabinet Médical"
 *     ),
 *
 *     @OA\License(
 *         name="Propriétaire",
 *         url="https://cabinet.com/license"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000/api/mobile",
 *     description="Serveur de développement local"
 * )
 * @OA\Server(
 *     url="https://api.cabinet.com/api/mobile",
 *     description="Serveur de production"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Sanctum Token",
 *     description="Token d'authentification Sanctum. Obtenu via /auth/login"
 * )
 *
 * @OA\Tag(
 *     name="Authentication",
 *     description="Endpoints d'authentification et gestion de session"
 * )
 * @OA\Tag(
 *     name="Appointments",
 *     description="Gestion des rendez-vous patients"
 * )
 * @OA\Tag(
 *     name="Documents",
 *     description="Gestion des documents médicaux"
 * )
 * @OA\Tag(
 *     name="Profile",
 *     description="Gestion du profil patient"
 * )
 */
class SwaggerAnnotations
{
    // This class only contains annotations for Swagger documentation
}
