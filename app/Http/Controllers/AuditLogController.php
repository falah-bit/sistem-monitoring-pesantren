<?php

namespace App\Http\Controllers;

use App\Enums\AksiAudit;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'aksi' => ['nullable', 'string', 'max:100'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $keyword = $filter['q'] ?? null;
        $aksi = $filter['aksi'] ?? null;

        $log = AuditLog::with('user')
            ->when($keyword, function ($query, string $keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('deskripsi', 'like', '%'.$keyword.'%')
                        ->orWhere('aksi', 'like', '%'.$keyword.'%')
                        ->orWhereHas('user', function ($query) use ($keyword) {
                            $query->where('nama', 'like', '%'.$keyword.'%');
                        });
                });
            })
            ->when($aksi, fn ($query, string $aksi) => $query->where('aksi', $aksi))
            ->when($filter['dari'] ?? null, fn ($query, string $dari) => $query->whereDate('created_at', '>=', $dari))
            ->when($filter['sampai'] ?? null, fn ($query, string $sampai) => $query->whereDate('created_at', '<=', $sampai))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('audit-log.index', [
            'log' => $log,
            'filter' => $filter,
            'aksiOptions' => AksiAudit::cases(),
        ]);
    }
}
