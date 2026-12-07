<?php

namespace App\Http\Controllers;

use App\Services\PortalWali;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalWaliController extends Controller
{
    public function __construct(private readonly PortalWali $portal) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()->hasRole('wali_santri'), 403);

        return view('portal-wali.index', [
            'anak' => $this->portal->ringkasan($request->user()),
        ]);
    }
}
