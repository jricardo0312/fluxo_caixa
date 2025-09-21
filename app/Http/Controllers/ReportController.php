<?php

// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Método para exibir o relatório de Fluxo de Caixa e DRE
    public function index(Request $request)
    {
        // Define o período padrão: os últimos 30 dias
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // Busca todas as transações do usuário no período selecionado
        $transactions = Transaction::where('user_id', auth()->id())
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        // Agrupa as transações por tipo (receita e despesa)
        $revenue = $transactions->where('type', 'revenue');
        $expense = $transactions->where('type', 'expense');

        // Calcula os totais do período para o DRE
        $totalRevenue = $revenue->sum('amount');
        $totalExpense = $expense->sum('amount');
        $netIncome = $totalRevenue - $totalExpense;

        return view('reports.index', compact('transactions', 'totalRevenue', 'totalExpense', 'netIncome', 'startDate', 'endDate'));
    }

    // Método para exibir o Balanço Patrimonial simplificado
    public function balanceSheet(Request $request)
    {
        // Calcula o Saldo de Caixa Total (Ativo Circulante)
        $totalRevenue = Transaction::where('user_id', auth()->id())->where('type', 'revenue')->sum('amount');
        $totalExpense = Transaction::where('user_id', auth()->id())->where('type', 'expense')->sum('amount');
        $cashBalance = $totalRevenue - $totalExpense;

        // Em um cenário real, você buscaria outras informações como Contas a Receber e a Pagar
        // Aqui, para simplificar, usaremos o saldo de caixa como o principal ativo circulante.
        $totalAssets = $cashBalance;

        // A Patrimônio Líquido é o lucro acumulado, que é o nosso Saldo em Caixa neste momento.
        $totalEquity = $cashBalance;

        // Como não temos dívidas e capital social, os passivos são 0.
        $totalLiabilities = 0;

        return view('reports.balance_sheet', compact('totalAssets', 'totalLiabilities', 'totalEquity'));
    }
}
