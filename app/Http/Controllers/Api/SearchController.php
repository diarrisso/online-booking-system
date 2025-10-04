<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchPatients(Request $request)
    {
        $query = $request->input('q');

        if (empty($query) || strlen($query) < 2) {
            return response()->json(['patients' => []]);
        }

        $patients = Patient::with('user')
            ->where(function ($q) use ($query) {
                // Search by user name, email, phone
                $q->whereHas('user', function ($userQuery) use ($query) {
                    $userQuery->where('first_name', 'like', "%{$query}%")
                        ->orWhere('last_name', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%");
                })
                // Search by patient-specific fields
                ->orWhere('social_security_number', 'like', "%{$query}%")
                ->orWhere('patient_number', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json(['patients' => $patients]);
    }
}
