@extends('components.app-layout')

@section('title', 'Transações')

@section('header-buttons')
<a href="{{ route('transactions.create') }}" class="btn btn-primary">
    ➕ Nova Transação
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">💳 Lista de Transações</h5>
    </div>
    <div class="card-body">
        @if($transactions->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->date->format('d/m/Y') }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td>
                            @if($transaction->category)
                            <span class="badge bg-secondary">{{ $transaction->category->name }}</span>
                            @else
                            <span class="badge bg-light text-dark">Sem categoria</span>
                            @endif
                        </td>
                        <td>
                            @if($transaction->type === 'revenue')
                            <span class="badge bg-success">Receita</span>
                            @else
                            <span class="badge bg-danger">Despesa</span>
                            @endif
                        </td>
                        <td class="{{ $transaction->type === 'revenue' ? 'text-success' : 'text-danger' }} fw-bold">
                            R$ {{ number_format($transaction->amount, 2, ',', '.') }}
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('transactions.edit', $transaction->id) }}"
                                    class="btn btn-outline-primary" title="Editar">
                                    ✏️
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Tem certeza que deseja excluir esta transação?')"
                                        title="Excluir">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-4">
            <p class="text-muted">Nenhuma transação encontrada.</p>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                ➕ Criar Primeira Transação
            </a>
        </div>
        @endif
    </div>
</div>
@endsection