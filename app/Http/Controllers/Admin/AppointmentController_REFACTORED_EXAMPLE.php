<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\QueryFilters\DateRangeFilter;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $appointments = QueryBuilder::for(Appointment::class)
            ->with(['patient', 'appointmentType', 'timeSlot', 'user', 'insurance'])
            ->allowedFilters([
                // Recherche par nom de patient
                AllowedFilter::custom('search', new SearchFilter([
                    'patient.first_name',
                    'patient.last_name',
                    'patient.email',
                ])),

                // Filtre de statut (all = pas de filtre)
                AllowedFilter::callback('status', function ($query, $value) {
                    if ($value !== 'all') {
                        $query->where('status', $value);
                    }
                }),

                // Filtre de plage de dates personnalisé
                AllowedFilter::custom('date_range', new DateRangeFilter(
                    fromParam: 'from_date',
                    toParam: 'to_date',
                    column: 'appointment_date'
                )),

                // Filtres exacts
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('appointment_type_id'),

                // Scopes
                AllowedFilter::scope('today'),
                AllowedFilter::scope('upcoming'),
                AllowedFilter::scope('past'),
            ])
            ->allowedSorts([
                'appointment_date',
                'created_at',
                'status',
            ])
            ->defaultSort('-appointment_date')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only([
                'status',
                'from_date',
                'to_date',
                'search',
                'doctor_id',
                'sort',
            ]),
        ]);
    }
}
