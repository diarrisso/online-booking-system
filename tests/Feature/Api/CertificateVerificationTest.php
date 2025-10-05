<?php

namespace Tests\Feature\Api;

use App\Models\Doctor;
use App\Models\MedicalCertificate;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function createCertificate(array $attributes = []): MedicalCertificate
    {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();

        return MedicalCertificate::factory()->create(array_merge([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'certificate_type' => 'sick_leave',
            'issue_date' => now(),
            'valid_from' => now(),
            'valid_until' => now()->addDays(7),
            'status' => 'active',
        ], $attributes));
    }

    public function test_verify_certificate_with_valid_credentials_returns_valid_status()
    {
        $certificate = $this->createCertificate();

        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => $certificate->certificate_number,
            'verification_code' => $certificate->verification_code,
        ]);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'valid',
                     'message' => 'Certificat valide',
                 ])
                 ->assertJsonPath('data.certificate_number', $certificate->certificate_number)
                 ->assertJsonPath('data.type', 'sick_leave');
    }

    public function test_verify_certificate_with_token_parameter()
    {
        $certificate = $this->createCertificate();

        $response = $this->getJson('/api/certificates/verify?token=' . $certificate->verification_code);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'valid',
                 ])
                 ->assertJsonPath('data.certificate_number', $certificate->certificate_number);
    }

    public function test_verify_certificate_not_found_returns_invalid_status()
    {
        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => 'CERT-NONEXISTENT',
            'verification_code' => 'INVALID123',
        ]);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'invalid',
                     'reason' => 'not_found',
                     'message' => 'Certificat non trouvé ou code de vérification invalide',
                 ]);
    }

    public function test_verify_cancelled_certificate_returns_invalid_status()
    {
        $certificate = $this->createCertificate(['status' => 'cancelled']);

        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => $certificate->certificate_number,
            'verification_code' => $certificate->verification_code,
        ]);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'invalid',
                     'reason' => 'cancelled',
                     'message' => 'Ce certificat a été annulé',
                 ])
                 ->assertJsonPath('data.certificate_number', $certificate->certificate_number);
    }

    public function test_verify_expired_certificate_returns_invalid_status()
    {
        $certificate = $this->createCertificate([
            'valid_until' => now()->subDays(1),
        ]);

        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => $certificate->certificate_number,
            'verification_code' => $certificate->verification_code,
        ]);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'invalid',
                     'reason' => 'expired',
                     'message' => 'Ce certificat a expiré',
                 ])
                 ->assertJsonPath('data.certificate_number', $certificate->certificate_number);
    }

    public function test_verify_certificate_requires_certificate_number_or_token()
    {
        $response = $this->postJson('/api/certificates/verify', [
            'verification_code' => 'SOME_CODE',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['certificate_number']);
    }

    public function test_verify_certificate_requires_verification_code_when_using_certificate_number()
    {
        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => 'CERT-123',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['verification_code']);
    }

    public function test_verify_endpoint_supports_get_requests()
    {
        $certificate = $this->createCertificate();

        $url = '/api/certificates/verify?' . http_build_query([
            'certificate_number' => $certificate->certificate_number,
            'verification_code' => $certificate->verification_code,
        ]);

        $response = $this->getJson($url);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'valid',
                 ]);
    }

    public function test_verify_endpoint_is_throttled()
    {
        $certificate = $this->createCertificate();

        // Make 21 requests (limit is 20 per minute)
        for ($i = 0; $i < 21; $i++) {
            $response = $this->postJson('/api/certificates/verify', [
                'certificate_number' => $certificate->certificate_number,
                'verification_code' => $certificate->verification_code,
            ]);

            if ($i < 20) {
                $response->assertOk();
            } else {
                $response->assertStatus(429); // Too Many Requests
            }
        }
    }

    public function test_verify_certificate_without_expiry_date_is_valid()
    {
        $certificate = $this->createCertificate([
            'valid_until' => null,
        ]);

        $response = $this->postJson('/api/certificates/verify', [
            'certificate_number' => $certificate->certificate_number,
            'verification_code' => $certificate->verification_code,
        ]);

        $response->assertOk()
                 ->assertJson([
                     'success' => true,
                     'status' => 'valid',
                 ]);
    }
}
