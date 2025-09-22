@extends('components.app-layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Saldo Atual -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Saldo Atual
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ {{ number_format($balance, 2, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        💰
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receitas do Mês -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Receitas (Mês)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-success">
                            R$ {{ number_format($monthlyRevenue, 2, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-up fa-2x text-gray-300"></i>
                        📈
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Despesas do Mês -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Despesas (Mês)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-danger">
                            R$ {{ number_format($monthlyExpense, 2, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-arrow-down fa-2x text-gray-300"></i>
                        📉
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transações do Mês -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Transações (Mês)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $monthlyTransactions }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                        🔄
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Últimas Transações -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">📋 Últimas Transações</h5>
            </div>
            <div class="card-body">
                @if($recentTransactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Tipo</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $transaction)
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
                                <td class="{{ $transaction->type === 'revenue' ? 'amount-positive' : 'amount-negative' }}">
                                    R$ {{ number_format($transaction->amount, 2, ',', '.') }}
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
    </div>
</div>
@endsection