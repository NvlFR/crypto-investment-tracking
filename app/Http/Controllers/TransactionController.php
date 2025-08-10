<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Services\TransactionService;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    // Manfaatkan Dependency Injection untuk memasukkan service kita
    public function __construct(protected TransactionService $transactionService)
    {
    }

    /**
     * Menampilkan form untuk membuat transaksi baru.
     */
    public function create(): Response
    {
        // Merender komponen Vue yang akan kita buat nanti
        return Inertia::render('Transactions/Create');
    }

    /**
     * Menyimpan transaksi baru ke database.
     */
    public function store(StoreTransactionRequest $request)
    {
        // Data sudah otomatis divalidasi oleh StoreTransactionRequest
        $this->transactionService->handleTransaction($request->validated());

        // Redirect ke dashboard dengan pesan sukses
        return to_route('dashboard')->with('message', 'Transaksi berhasil ditambahkan!');
    }
}
