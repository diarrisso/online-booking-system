<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use App\Mcp\Tools\GetAppointments;

class AppointmentServer extends Server
{
    public string $serverName = 'Appointment Server';

    public string $serverVersion = '0.0.1';

    public string $instructions = 'This server provides access to the online booking system appointments data.';

    public array $tools = [
        GetAppointments::class,
    ];

    public array $resources = [
        // ExampleResource::class,
    ];

    public array $prompts = [
        // ExamplePrompt::class,
    ];
}
