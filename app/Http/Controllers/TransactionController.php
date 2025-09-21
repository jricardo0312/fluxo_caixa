<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTransactionRequest;


class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        Transaction::create($data);

        return redirect()->route('dashboard')->with('success', 'Transação criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        // 1. Garante que o usuário só pode editar as próprias transações.
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado.');
        }

        // 2. Busca todas as categorias do usuário para o selectbox.
        $categories = auth()->user()->categories;

        // 3. Retorna a view 'transactions.edit' com os dados da transação e categorias.
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        // 1. Garante novamente que o usuário só pode editar as próprias transações.
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado.');
        }

        // 2. Valida os dados do formulário usando a Form Request.
        $validatedData = $request->validated();

        // 3. Atualiza a transação com os novos dados.
        $transaction->update($validatedData);

        // 4. Redireciona o usuário de volta para a dashboard.
        return redirect()->route('dashboard')->with('success', 'Transação atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // 1. Garante que o usuário só pode excluir as próprias transações.
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado.');
        }

        // 2. Deleta a transação do banco de dados.
        $transaction->delete();

        // 3. Redireciona o usuário de volta para a dashboard.
        return redirect()->route('dashboard')->with('success', 'Transação excluída com sucesso!');
    }
}
