<?php

use App\Services\DocumentEncryptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('private');
    $this->service = app(DocumentEncryptionService::class);
});

describe('File Encryption', function () {
    it('encrypts file successfully', function () {
        $content = 'Sensitive medical data';
        $path = 'documents/test.txt';

        Storage::disk('private')->put($path, $content);

        $encryptedPath = $this->service->encryptFile($path);

        expect($encryptedPath)->toBeString();
        Storage::disk('private')->assertExists($encryptedPath);
    });

    it('encrypted content differs from original', function () {
        $content = 'Original content';
        $path = 'documents/original.txt';

        Storage::disk('private')->put($path, $content);
        $encryptedPath = $this->service->encryptFile($path);

        $encryptedContent = Storage::disk('private')->get($encryptedPath);

        expect($encryptedContent)->not->toBe($content);
    });
});

describe('File Decryption', function () {
    it('decrypts file successfully', function () {
        $originalContent = 'Confidential data';
        $path = 'documents/secure.txt';

        Storage::disk('private')->put($path, $originalContent);
        $encryptedPath = $this->service->encryptFile($path);

        $decryptedContent = $this->service->decryptFile($encryptedPath);

        expect($decryptedContent)->toBe($originalContent);
    });

    it('decrypts and downloads file', function () {
        $content = 'Download test';
        $path = 'documents/download.txt';

        Storage::disk('private')->put($path, $content);
        $encryptedPath = $this->service->encryptFile($path);

        $response = $this->service->decryptAndDownload($encryptedPath, 'test.txt', 'text/plain');

        expect($response)->toBeInstanceOf(\Symfony\Component\HttpFoundation\StreamedResponse::class);
    });
});

describe('Security', function () {
    it('cannot decrypt file with wrong key', function () {
        $content = 'Encrypted data';
        $path = 'documents/encrypted.txt';

        Storage::disk('private')->put($path, $content);
        $encryptedPath = $this->service->encryptFile($path);

        // Modify encrypted content to simulate tampering
        $tampered = Storage::disk('private')->get($encryptedPath);
        Storage::disk('private')->put($encryptedPath, substr($tampered, 0, -10));

        expect(fn () => $this->service->decryptFile($encryptedPath))->toThrow(Exception::class);
    });
});
