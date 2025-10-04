<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class TimeSlotController extends Controller
{
    /**
     * Display a listing of time slots
     */
    public function index(Request $request): Response
    {
        $query = TimeSlot::with('doctor');

        // Filtres
        if ($request->has('doctor_id') && $request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->has('is_available')) {
            $query->where('is_available', $request->is_available);
        }

        $timeSlots = $query->orderBy('date', 'desc')
            ->orderBy('start_time', 'asc')
            ->paginate(20);

        $doctors = Doctor::with('user')->get();

        return Inertia::render('Admin/TimeSlots/Index', [
            'timeSlots' => $timeSlots,
            'doctors' => $doctors,
            'filters' => $request->only(['doctor_id', 'date', 'is_available'])
        ]);
    }

    /**
     * Store a newly created time slot
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_available' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            // Calculer le jour de la semaine
            $date = \Carbon\Carbon::parse($validated['date']);
            $validated['day_of_week'] = $date->dayOfWeek;

            // Vérifier si le créneau existe déjà
            $exists = TimeSlot::where('doctor_id', $validated['doctor_id'])
                ->where('date', $validated['date'])
                ->where('start_time', $validated['start_time'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau horaire existe déjà pour ce médecin.'
                ], 422);
            }

            $timeSlot = TimeSlot::create($validated);

            DB::commit();

            Log::info('Time slot created', [
                'time_slot_id' => $timeSlot->id,
                'doctor_id' => $timeSlot->doctor_id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau horaire créé avec succès',
                'timeSlot' => $timeSlot->load('doctor')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create time slot', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du créneau : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified time slot
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $timeSlot = TimeSlot::findOrFail($id);

        $validated = $request->validate([
            'doctor_id' => 'sometimes|exists:doctors,id',
            'date' => 'sometimes|date',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i|after:start_time',
            'is_available' => 'sometimes|boolean',
        ]);

        DB::beginTransaction();

        try {
            // Recalculer day_of_week si la date change
            if (isset($validated['date'])) {
                $date = \Carbon\Carbon::parse($validated['date']);
                $validated['day_of_week'] = $date->dayOfWeek;
            }

            $timeSlot->update($validated);

            DB::commit();

            Log::info('Time slot updated', [
                'time_slot_id' => $timeSlot->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau horaire modifié avec succès',
                'timeSlot' => $timeSlot->load('doctor')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update time slot', [
                'time_slot_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification'
            ], 500);
        }
    }

    /**
     * Remove the specified time slot
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $timeSlot = TimeSlot::findOrFail($id);

            // Vérifier si le créneau a un rendez-vous
            if ($timeSlot->appointments()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer ce créneau car il a des rendez-vous associés.'
                ], 422);
            }

            $timeSlot->delete();

            Log::info('Time slot deleted', [
                'time_slot_id' => $id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau horaire supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to delete time slot', [
                'time_slot_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }

    /**
     * Bulk create time slots
     */
    public function bulkCreate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'integer|between:0,6',
            'time_slots' => 'required|array|min:1',
            'time_slots.*.start_time' => 'required|date_format:H:i',
            'time_slots.*.end_time' => 'required|date_format:H:i|after:time_slots.*.start_time',
        ]);

        DB::beginTransaction();

        try {
            $created = 0;
            $startDate = \Carbon\Carbon::parse($validated['start_date']);
            $endDate = \Carbon\Carbon::parse($validated['end_date']);

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                // Vérifier si c'est un jour de travail
                if (!in_array($date->dayOfWeek, $validated['working_days'])) {
                    continue;
                }

                foreach ($validated['time_slots'] as $slot) {
                    TimeSlot::firstOrCreate([
                        'doctor_id' => $validated['doctor_id'],
                        'date' => $date->format('Y-m-d'),
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'],
                    ], [
                        'day_of_week' => $date->dayOfWeek,
                        'is_available' => true,
                    ]);
                    $created++;
                }
            }

            DB::commit();

            Log::info('Bulk time slots created', [
                'count' => $created,
                'doctor_id' => $validated['doctor_id'],
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$created} créneaux horaires créés avec succès",
                'count' => $created
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to bulk create time slots', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création en masse'
            ], 500);
        }
    }
}
