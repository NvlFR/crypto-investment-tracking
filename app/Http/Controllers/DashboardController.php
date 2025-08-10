<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index(): Response
    {
        // Ambil semua holdings milik user yang sedang login
        // berkat relasi yang kita buat, kodenya jadi sangat bersih!
        $holdings = Auth::user()->holdings()->orderBy('total_cost_basis_rp', 'desc')->get();

        // Render komponen Vue 'Dashboard/Index' dan kirim data 'holdings' ke dalamnya
        return Inertia::render('Dashboard/Index', [
            'holdings' => $holdings,
        ]);
    }
}
