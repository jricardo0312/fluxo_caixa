<?PHP

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction; // Certifique-se de importar o modelo
use Carbon\Carbon; // Certifique-se de importar o Carbon

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Buscando as transações do usuário autenticado
        $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // 2. Calculando a receita e a despesa totais
        $totalRevenue = Transaction::where('user_id', auth()->id())
            ->where('type', 'revenue')
            ->sum('amount');

        $totalExpense = Transaction::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->sum('amount');

        // 3. Calculando o saldo de caixa (a variável que estava faltando)
        $cashBalance = $totalRevenue - $totalExpense;

        // 4. Passando todas as variáveis necessárias para a view
        return view('dashboard', compact('transactions', 'totalRevenue', 'totalExpense', 'cashBalance'));
    }
}
