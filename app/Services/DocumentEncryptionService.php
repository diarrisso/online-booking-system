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
     */
    public function isEncrypted(string $path): bool
    {
        return str_ends_with($path, '.enc');
    }

    /**
     * Migrate an unencrypted file to encrypted format
     *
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
     */
    public function getDecryptedSize(string $path): int
    {
        $decryptedContents = $this->decrypt($path);

        return strlen($decryptedContents);
    }

    /**
     * Check if user has access to document based on role
     *
     * @param  \App\Models\User  $user
     */
    public function canAccessDocument($user, string $documentType = 'medical'): bool
    {
        // Admin and doctors have full access to all medical documents
        if ($user->hasAnyRole(['admin', 'doctor'])) {
            return true;
        }

        // Patients can only access their own documents
        // This should be checked at the controller level
        return false;
    }

    /**
     * Log document access for audit trail
     */
    public function logAccess(int $userId, string $documentPath, string $documentType, string $action = 'view'): void
    {
        \Illuminate\Support\Facades\Log::channel('single')->info('Document Access', [
            'user_id' => $userId,
            'document_path' => $documentPath,
            'document_type' => $documentType,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        // Also log to database for better querying
        \Illuminate\Support\Facades\DB::table('document_access_logs')->insert([
            'user_id' => $userId,
            'document_path' => $documentPath,
            'document_type' => $documentType,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Encrypt PDF file that's already been generated
     *
     * @param  string  $pdfPath  Path to PDF file in storage
     * @param  string  $disk  Storage disk name
     * @return string New encrypted path
     */
    public function encryptPdf(string $pdfPath, string $disk = 'public'): string
    {
        if (! Storage::disk($disk)->exists($pdfPath)) {
            throw new \Exception('PDF file not found: '.$pdfPath);
        }

        // Read PDF content
        $pdfContent = Storage::disk($disk)->get($pdfPath);

        // Encrypt content
        $encryptedContent = Crypt::encryptString($pdfContent);

        // Generate encrypted path
        $pathInfo = pathinfo($pdfPath);
        $directory = $pathInfo['dirname'];
        $filename = $pathInfo['filename'];
        $extension = $pathInfo['extension'] ?? 'pdf';

        $encryptedPath = $directory.'/'.$filename.'_encrypted.'.$extension.'.enc';

        // Store encrypted file
        Storage::disk($disk)->put($encryptedPath, $encryptedContent);

        // Delete original unencrypted PDF
        Storage::disk($disk)->delete($pdfPath);

        return $encryptedPath;
    }

    /**
     * Decrypt PDF and return file path for streaming
     *
     * @return string Decrypted content
     */
    public function decryptPdf(string $encryptedPath, string $disk = 'public'): string
    {
        if (! Storage::disk($disk)->exists($encryptedPath)) {
            throw new \Exception('Encrypted PDF not found: '.$encryptedPath);
        }

        // Read encrypted content
        $encryptedContent = Storage::disk($disk)->get($encryptedPath);

        // Decrypt and return
        return Crypt::decryptString($encryptedContent);
    }

    /**
     * Stream decrypted PDF for download
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadDecryptedPdf(string $encryptedPath, string $originalFilename, string $disk = 'public')
    {
        $decryptedContent = $this->decryptPdf($encryptedPath, $disk);

        return response()->streamDownload(function () use ($decryptedContent) {
            echo $decryptedContent;
        }, $originalFilename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$originalFilename.'"',
        ]);
    }

    /**
     * Display decrypted PDF inline in browser
     *
     * @return \Illuminate\Http\Response
     */
    public function viewDecryptedPdf(string $encryptedPath, string $disk = 'public')
    {
        $decryptedContent = $this->decryptPdf($encryptedPath, $disk);

        return response($decryptedContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
        ]);
    }
}
