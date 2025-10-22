<?php

namespace App\Http\Controllers\Api\Mobile;

/**
 * @OA\Schema(
 *     schema="User",
 *     title="User",
 *     description="Modèle utilisateur",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Jean Dupont"),
 *     @OA\Property(property="email", type="string", format="email", example="jean.dupont@example.com"),
 *     @OA\Property(property="email_verified_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="locale", type="string", example="fr"),
 *     @OA\Property(property="timezone", type="string", example="Europe/Paris"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Patient",
 *     title="Patient",
 *     description="Modèle patient",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="user_id", type="integer", example=1),
 *     @OA\Property(property="first_name", type="string", example="Jean"),
 *     @OA\Property(property="last_name", type="string", example="Dupont"),
 *     @OA\Property(property="phone", type="string", example="+33612345678"),
 *     @OA\Property(property="date_of_birth", type="string", format="date", example="1990-01-15"),
 *     @OA\Property(property="gender", type="string", enum={"male", "female", "other"}, example="male"),
 *     @OA\Property(property="address", type="string", example="10 rue de la Paix"),
 *     @OA\Property(property="city", type="string", example="Paris"),
 *     @OA\Property(property="postal_code", type="string", example="75001"),
 *     @OA\Property(property="country", type="string", example="France"),
 *     @OA\Property(property="blood_type", type="string", nullable=true, example="A+"),
 *     @OA\Property(property="allergies", type="string", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Appointment",
 *     title="Appointment",
 *     description="Modèle rendez-vous",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="patient_id", type="integer", example=1),
 *     @OA\Property(property="doctor_id", type="integer", example=1),
 *     @OA\Property(property="appointment_type_id", type="integer", example=1),
 *     @OA\Property(property="appointment_date", type="string", format="date", example="2025-10-25"),
 *     @OA\Property(property="time_slot_id", type="integer", example=1),
 *     @OA\Property(property="status", type="string", enum={"pending", "confirmed", "checked_in", "in_consultation", "completed", "cancelled"}, example="confirmed"),
 *     @OA\Property(property="notes", type="string", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time"),
 *     @OA\Property(property="doctor", ref="#/components/schemas/Doctor"),
 *     @OA\Property(property="appointment_type", ref="#/components/schemas/AppointmentType"),
 *     @OA\Property(property="time_slot", ref="#/components/schemas/TimeSlot")
 * )
 *
 * @OA\Schema(
 *     schema="Doctor",
 *     title="Doctor",
 *     description="Modèle médecin",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="user_id", type="integer", example=2),
 *     @OA\Property(property="first_name", type="string", example="Dr. Marie"),
 *     @OA\Property(property="last_name", type="string", example="Martin"),
 *     @OA\Property(property="specialization", type="string", example="Médecin généraliste"),
 *     @OA\Property(property="phone", type="string", example="+33612345679"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="AppointmentType",
 *     title="AppointmentType",
 *     description="Type de rendez-vous",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Consultation"),
 *     @OA\Property(property="duration", type="integer", example=30, description="Durée en minutes"),
 *     @OA\Property(property="price", type="number", format="float", example=50.00),
 *     @OA\Property(property="color", type="string", example="#3b82f6")
 * )
 *
 * @OA\Schema(
 *     schema="TimeSlot",
 *     title="TimeSlot",
 *     description="Créneau horaire",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="start_time", type="string", format="time", example="09:00:00"),
 *     @OA\Property(property="end_time", type="string", format="time", example="09:30:00"),
 *     @OA\Property(property="is_available", type="boolean", example=true)
 * )
 *
 * @OA\Schema(
 *     schema="PatientDocument",
 *     title="PatientDocument",
 *     description="Document patient",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="patient_id", type="integer", example=1),
 *     @OA\Property(property="document_type", type="string", enum={"prescription", "medical_report", "lab_result", "invoice", "other"}, example="prescription"),
 *     @OA\Property(property="title", type="string", example="Ordonnance du 22/10/2025"),
 *     @OA\Property(property="description", type="string", nullable=true),
 *     @OA\Property(property="file_path", type="string", example="documents/patients/1/prescription_2025_10_22.pdf"),
 *     @OA\Property(property="file_name", type="string", example="prescription_2025_10_22.pdf"),
 *     @OA\Property(property="file_size", type="integer", example=245678, description="Taille en octets"),
 *     @OA\Property(property="mime_type", type="string", example="application/pdf"),
 *     @OA\Property(property="is_visible_to_patient", type="boolean", example=true),
 *     @OA\Property(property="uploaded_by", type="integer", example=2, description="ID de l'utilisateur qui a uploadé"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Error",
 *     title="Error",
 *     description="Réponse d'erreur standard",
 *
 *     @OA\Property(property="success", type="boolean", example=false),
 *     @OA\Property(property="message", type="string", example="Une erreur s'est produite"),
 *     @OA\Property(property="errors", type="object", nullable=true)
 * )
 */
class Schemas
{
    // This class only contains schema definitions for Swagger documentation
}
