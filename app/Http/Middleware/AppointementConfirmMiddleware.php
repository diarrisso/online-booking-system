<?php

namespace App\Http\Middleware;

use App\Models\Appointment;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointementConfirmMiddleware
{
    public function handle(Request $request, Closure $next)
    {

        $user = $request->user();

        \Log::info('User ID: ' . ($user ? $user->id : ' user not connect'));
        if (!$user) {
            return redirect()->route('login');
        }
        $latestAppointment = Appointment::where('appointments.user_id', $user->id)
            ->latest()
            ->first();

        if ($latestAppointment->confirmed_at === null) {

            return Inertia::render('auth/appointments/NeedsConfirmation', [
                'appointment' => $latestAppointment ?? []
            ]);
        }

        \Log::info('latestAppointment: ' . ($latestAppointment ? $latestAppointment->id : 'not latestAppointment fund'));

        return $next($request);
    }
}
