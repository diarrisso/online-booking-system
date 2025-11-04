<?php

namespace App\Observers;

use App\Mail\AppointmentConfirmationMail;
use App\Models\AppointmentRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AppointmentRequestObserver
{
    public function creating(AppointmentRequest $appointmentRequest): void
    {
        if (! $appointmentRequest->reference_number) {
            $date = Carbon::now()->format('Ymd');
            $random = strtoupper(Str::random(6));
            $appointmentRequest->reference_number = "TR-{$date}-{$random}";
        }
    }

    /**
     * Handle the AppointmentRequest "created" event.
     */
    public function created(AppointmentRequest $appointmentRequest): void
    {
        Mail::to($appointmentRequest->email)->send(new AppointmentConfirmationMail($appointmentRequest));
    }

    /**
     * Handle the AppointmentRequest "updated" event.
     */
    public function updated(AppointmentRequest $appointmentRequest): void
    {

        if ($appointmentRequest->isDirty('status') && $appointmentRequest->status === 'confirmed') {
            Log::info('Termin wurden angenommen  :', [$appointmentRequest->reference_number]);
        }
    }

    /**
     * Handle the AppointmentRequest "deleted" event.
     */
    public function deleted(AppointmentRequest $appointmentRequest): void
    {
        Log::warning("is deleted : {$appointmentRequest->reference_number}");
    }

    /**
     * Handle the AppointmentRequest "restored" event.
     */
    public function restored(AppointmentRequest $appointmentRequest): void
    {
        //
    }

    /**
     * Handle the AppointmentRequest "force deleted" event.
     */
    public function forceDeleted(AppointmentRequest $appointmentRequest): void
    {
        //
    }
}
