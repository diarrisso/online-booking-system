<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Service for encrypting and decrypting sensitive medical documents
 *
 * This service ensures GDPR compliance by encrypting documents at rest
 */
class DocumentEncryptionService
{
    /**
     * Encrypt and store a file
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  string  $directory
     * @return array ['path' => string, 'encrypted_name' => string]
     */
    public function encryptAndStore($file, string $directory = 'patient_documents'): array
    {
        // Read file contents
        $contents = file_get_contents($file->getRealPath());

        // Encrypt the contents
        $encryptedContents = Crypt::encryptString($contents);

        // Generate a unique encrypted filename
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $encryptedFileName = Str::random(40).'_encrypted.'.$extension.'.enc';

        // Store the encrypted file
        $path = $directory.'/'.date('Y/m').'/'.$encryptedFileName;
        Storage::put($path, $encryptedContents);

        return [
            'path' => $path,
            'encrypted_name' => $encryptedFileName,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];
    }

    /**
     * Decrypt a file and return its contents
     *
     * @param  string  $path
     * @return string
     *
     * @throws \Illuminate\Contracts\Encryption\DecryptException
     */
    public function decrypt(string $path): string
    {
        if (! Storage::exists($path)) {
            throw new \Exception('File not found: '.$path);
        }

        $encryptedContents = Storage::get($path);

        return Crypt::decryptString($encryptedContents);
    }

    /**
     * Decrypt and serve a file for download
     *
     * @param  string  $path
     * @param  string  $originalName
     * @param  string  $mimeType
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function decryptAndDownload(string $path, string $originalName, string $mimeType)
    {
        $decryptedContents = $this->decrypt($path);

        return response()->streamDownload(function () use ($decryptedContents) {
            echo $decryptedContents;
        }, $originalName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="'.$originalName.'"',
        ]);
    }

    /**
     * Decrypt and display a file inline (for viewing)
     *
     * @param  string  $path
     * @param  string  $mimeType
     * @return \Illuminate\Http\Response
     */
    public function decryptAndView(string $path, string $mimeType)
    {
        $decryptedContents = $this->decrypt($path);

        return response($decryptedContents, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
        ]);
    }

    /**
     * Delete an encrypted file
     *
     * @param  string  $path
     * @return bool
     */
    public function deleteEncrypted(string $path): bool
    {
        if (Storage::exists($path)) {
            return Storage::delete($path);
        }

        return false;
    }

    /**
     * Check if a file is encrypted
     *
     * @param  string  $path
     * @return bool
     */
    public function isEncrypted(string $path): bool
    {
        return str_ends_with($path, '.enc');
    }

    /**
     * Migrate an unencrypted file to encrypted format
     *
     * @param  string  $oldPath
     * @param  string  $directory
     * @return array ['path' => string, 'encrypted_name' => string]
     */
    public function migrateToEncrypted(string $oldPath, string $directory = 'patient_documents'): array
    {
        if (! Storage::exists($oldPath)) {
            throw new \Exception('File not found: '.$oldPath);
        }

        // Read unencrypted file
        $contents = Storage::get($oldPath);

        // Get file info
        $pathInfo = pathinfo($oldPath);
        $extension = $pathInfo['extension'] ?? 'bin';

        // Encrypt contents
        $encryptedContents = Crypt::encryptString($contents);

        // Generate new encrypted filename
        $encryptedFileName = Str::random(40).'_encrypted.'.$extension.'.enc';
        $newPath = $directory.'/'.date('Y/m').'/'.$encryptedFileName;

        // Store encrypted version
        Storage::put($newPath, $encryptedContents);

        // Delete old unencrypted file
        Storage::delete($oldPath);

        return [
            'path' => $newPath,
            'encrypted_name' => $encryptedFileName,
        ];
    }

    /**
     * Get file size of encrypted file (original size before encryption)
     *
     * @param  string  $path
     * @return int
     */
    public function getDecryptedSize(string $path): int
    {
        $decryptedContents = $this->decrypt($path);

        return strlen($decryptedContents);
    }
}
