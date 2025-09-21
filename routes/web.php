<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/balance-sheet', [ReportController::class, 'balanceSheet'])->name('reports.balance_sheet');

    Route::resource('transactions', TransactionController::class);
    // As rotas de resource já criam automaticamente:
    // GET /transactions -> index (lista todas as transações)
    // GET /transactions/create -> create (formulário de nova transação)
    // POST /transactions -> store (salva a nova transação)
    // GET /transactions/{transaction}/edit -> edit (formulário de edição)
    // PUT/PATCH /transactions/{transaction} -> update (atualiza a transação)
    // DELETE /transactions/{transaction} -> destroy (deleta a transação)

});

require __DIR__ . '/auth.php';
