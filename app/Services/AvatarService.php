<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AvatarService
{
    /**
     * Upload and process avatar image
     *
     * @return string Path to stored avatar
     */
    public function upload(UploadedFile $file, ?string $oldAvatar = null): string
    {
        // Delete old avatar if exists
        if ($oldAvatar) {
            $this->delete($oldAvatar);
        }

        // Generate unique filename
        $filename = uniqid('avatar_').'.'.$file->getClientOriginalExtension();

        // Store in public disk under avatars folder
        $path = $file->storeAs('avatars', $filename, 'public');

        return $path;
    }

    /**
     * Delete avatar image
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Get avatar URL
     */
    public function getUrl(?string $path, string $defaultName = 'User'): string
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        // Generate initials avatar using ui-avatars.com
        return 'https://ui-avatars.com/api/?name='.urlencode($defaultName).
            '&color=7F9CF5&background=EBF4FF&size=300';
    }
}
