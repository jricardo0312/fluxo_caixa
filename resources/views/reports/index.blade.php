@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Relatório de Fluxo de Caixa e DRE</h2>

    {{-- Formulário para seleção de período --}}
    <form action="{{ route('reports.index') }}" method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <label for="start_date">Data de Início:</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label for="end_date">Data de Fim:</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Gerar Relatório</button>
            </div>
        </div>
    </form>

    <div class="card p-4 mb-4">
        <h3>Demonstrativo do Resultado (Período)</h3>
        <p>Receita Total: **R$ {{ number_format($totalRevenue, 2, ',', '.') }}**</p>
        <p>Despesa Total: **R$ {{ number_format($totalExpense, 2, ',', '.') }}**</p>
        <hr>
        <h4>Lucro/Prejuízo Líquido: **R$ {{ number_format($netIncome, 2, ',', '.') }}**</h4>
    </div>

    <h3>Detalhes das Transações</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</td>
                <td>{{ $transaction->description }}</td>
                <td>{{ $transaction->type == 'revenue' ? 'Receita' : 'Despesa' }}</td>
                <td>R$ {{ number_format($transaction->amount, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection