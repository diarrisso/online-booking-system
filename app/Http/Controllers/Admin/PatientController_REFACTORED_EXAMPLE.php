<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientController extends Controller
{
    /**
     * Display a listing of patients with advanced filtering
     */
    public function index(Request $request): Response
    {
        $patients = QueryBuilder::for(Patient::class)
            ->with(['user', 'primaryDoctor.user'])
            ->allowedFilters([
                // Recherche multi-colonnes
                AllowedFilter::custom('search', new SearchFilter([
                    'first_name',
                    'last_name',
                    'phone',
                    'national_id',
                    'user.email', // Relations supportées!
                ])),

                // Filtres exacts
                AllowedFilter::exact('gender'),
                AllowedFilter::exact('blood_type'),
                AllowedFilter::exact('primary_doctor_id'),

                // Filtres scope (définis dans le modèle)
                AllowedFilter::scope('active'),
                AllowedFilter::scope('has_insurance'),

                // Filtres partiels
                AllowedFilter::partial('city'),
                AllowedFilter::partial('postal_code'),
            ])
            ->allowedSorts([
                'created_at',
                'first_name',
                'last_name',
                'date_of_birth',
            ])
            ->defaultSort('-created_at') // Tri par défaut
            ->paginate($request->get('per_page', 15))
            ->withQueryString(); // Préserve les paramètres URL

        // Get all doctors for the dropdown
        $doctors = \App\Models\Doctor::with('user')
            ->get()
            ->map(fn ($doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->user->name ?? 'N/A',
                'specialization' => $doctor->specialization->name ?? 'N/A',
            ]);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'doctors' => $doctors,
            'filters' => $request->only([
                'search',
                'gender',
                'blood_type',
                'primary_doctor_id',
                'sort',
                'per_page',
            ]),
        ]);
    }
}
