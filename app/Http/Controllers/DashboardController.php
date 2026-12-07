<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        return match (true) {
            $user->hasRole('wali_santri') => redirect()->route('dashboard.wali'),
            $user->hasRole('pengampu') => redirect()->route('dashboard.pengampu'),
            $user->hasRole('guru') => redirect()->route('dashboard.guru'),
            default => redirect()->route('dashboard.santri'),
        };
    }
}
