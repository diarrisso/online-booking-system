<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'module'
    ];

    /**
     * Permission constants
     */
    // Appointments
    const MANAGE_APPOINTMENTS = 'manage_appointments';
    const VIEW_APPOINTMENTS = 'view_appointments';
    const CREATE_APPOINTMENTS = 'create_appointments';
    const EDIT_APPOINTMENTS = 'edit_appointments';
    const DELETE_APPOINTMENTS = 'delete_appointments';

    // Patients
    const MANAGE_PATIENTS = 'manage_patients';
    const VIEW_PATIENTS = 'view_patients';
    const CREATE_PATIENTS = 'create_patients';
    const EDIT_PATIENTS = 'edit_patients';
    const DELETE_PATIENTS = 'delete_patients';

    // Documents
    const MANAGE_DOCUMENTS = 'manage_documents';
    const VIEW_DOCUMENTS = 'view_documents';
    const UPLOAD_DOCUMENTS = 'upload_documents';
    const DOWNLOAD_DOCUMENTS = 'download_documents';
    const DELETE_DOCUMENTS = 'delete_documents';

    // Doctors
    const MANAGE_DOCTORS = 'manage_doctors';
    const VIEW_DOCTORS = 'view_doctors';

    // Settings
    const MANAGE_SETTINGS = 'manage_settings';
    const VIEW_SETTINGS = 'view_settings';

    // Statistics
    const VIEW_STATISTICS = 'view_statistics';
    const VIEW_DASHBOARD = 'view_dashboard';

    /**
     * Get all roles that have this permission
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'permission_role')
            ->withTimestamps();
    }
}
