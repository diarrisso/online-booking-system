<?php

namespace App\Mcp\Tools;

use App\Models\Appointment;
use Generator;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\Title;
use Laravel\Mcp\Server\Tools\ToolInputSchema;
use Laravel\Mcp\Server\Tools\ToolResult;

#[Title('Get Appointments')]
class GetAppointments extends Tool
{
    /**
     * A description of the tool.
     */
    public function description(): string
    {
        return 'Retrieve appointments from the booking system with optional filters for date and patient.';
    }

    /**
     * The input schema of the tool.
     */
    public function schema(ToolInputSchema $schema): ToolInputSchema
    {
        $schema->string('date')
            ->description('Filter appointments by date (Y-m-d format)');

        $schema->integer('patient_id')
            ->description('Filter appointments by patient ID');

        $schema->integer('limit')
            ->description('Limit number of results (default: 10)');

        return $schema;
    }

    /**
     * Execute the tool call.
     *
     * @return ToolResult|Generator
     */
    public function handle(array $arguments): ToolResult|Generator
    {
        $query = Appointment::with(['patient', 'doctor', 'appointmentType']);

        if (isset($arguments['date'])) {
            $query->whereDate('date', $arguments['date']);
        }

        if (isset($arguments['patient_id'])) {
            $query->where('patient_id', $arguments['patient_id']);
        }

        $limit = $arguments['limit'] ?? 10;
        $appointments = $query->limit($limit)->get();

        return ToolResult::json($appointments->toArray());
    }
}
