<h1>Dashboard</h1>
<p>Saldo em Caixa: R$ {{ number_format($cashBalance, 2, ',', '.') }}</p>

<h2>Receitas e Despesas</h2>
<p>Receita Total: R$ {{ number_format($totalRevenue, 2, ',', '.') }}</p>
<p>Despesa Total: R$ {{ number_format($totalExpense, 2, ',', '.') }}</p>

<h2>Últimas Transações</h2>
<table>
    <thead>
        <tr>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Tipo</th>
            <th>Data</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->description }}</td>
            <td>R$ {{ number_format($transaction->amount, 2, ',', '.') }}</td>
            <td>{{ ucfirst($transaction->type) }}</td>
            <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>