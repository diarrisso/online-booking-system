<?php

namespace App\Services;

use App\Models\User;

class SettingsMenuService
{
    /**
     * Get settings menu items based on user role
     */
    public function getMenuItems(User $user): array
    {
        $commonItems = $this->getCommonMenuItems();
        $roleSpecificItems = $this->getRoleSpecificMenuItems($user);

        return array_merge($commonItems, $roleSpecificItems);
    }

    /**
     * Get menu items available to all users
     */
    private function getCommonMenuItems(): array
    {
        return [
            [
                'title' => __('ui.settings.profile'),
                'href' => '/settings/profile',
                'icon' => 'User',
                'roles' => ['admin', 'doctor', 'patient', 'secretary'],
            ],
            [
                'title' => __('ui.settings.password'),
                'href' => '/settings/password',
                'icon' => 'Lock',
                'roles' => ['admin', 'doctor', 'patient', 'secretary'],
            ],
            [
                'title' => __('ui.settings.two_factor'),
                'href' => '/settings/two-factor',
                'icon' => 'Shield',
                'roles' => ['admin', 'doctor', 'patient', 'secretary'],
            ],
        ];
    }

    /**
     * Get menu items specific to user roles
     */
    private function getRoleSpecificMenuItems(User $user): array
    {
        $items = [];

        // Messages - for patients and doctors only
        if ($user->hasAnyRole(['patient', 'doctor'])) {
            $items[] = [
                'title' => __('ui.settings.messages'),
                'href' => '/settings/messages',
                'icon' => 'MessageSquare',
                'roles' => ['patient', 'doctor'],
            ];
        }

        // Video Conferences - for patients and doctors only
        if ($user->hasAnyRole(['patient', 'doctor'])) {
            $items[] = [
                'title' => __('ui.video_conferences.title'),
                'href' => $user->hasRole('doctor') ? '/doctor/video-conferences' : '/patient/video-conferences',
                'icon' => 'Video',
                'roles' => ['patient', 'doctor'],
            ];
        }

        // Application Settings (Facility Configuration) - for admin only
        if ($user->hasRole('admin')) {
            $items[] = [
                'title' => "Paramètres de l'Application",
                'href' => '/admin/settings/application',
                'icon' => 'Settings',
                'roles' => ['admin'],
            ];
        }

        // Appearance (Theme & Colors) - for admin only
        if ($user->hasRole('admin')) {
            $items[] = [
                'title' => __('ui.settings.appearance'),
                'href' => '/admin/settings/appearance',
                'icon' => 'Palette',
                'roles' => ['admin'],
            ];
        }

        return $items;
    }

    /**
     * Check if user has access to a specific menu item
     */
    public function canAccess(User $user, string $href): bool
    {
        $menuItems = $this->getMenuItems($user);

        foreach ($menuItems as $item) {
            if ($item['href'] === $href) {
                return true;
            }
        }

        return false;
    }
}
