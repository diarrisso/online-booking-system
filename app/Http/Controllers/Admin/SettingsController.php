<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Index');
    }

    public function update(Request $request)
    {
        // TODO: Implement settings update logic
        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Paramètres mis à jour avec succès'
        ]);
    }
}
