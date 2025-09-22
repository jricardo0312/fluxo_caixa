<?PHP

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction; // Certifique-se de importar o modelo
use Carbon\Carbon; // Certifique-se de importar o Carbon
use Illuminate\Support\Facades\Auth; // Adicionar esta linha

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $user_id = Auth::id();

            if (!$user_id) {
                return redirect()->route('login')->with('error', 'Por favor, faça login.');
            }

            $currentMonth = now()->month;
            $currentYear = now()->year;

            // Receitas do mês atual
            $monthlyRevenue = Transaction::where('user_id', $user_id)
                ->where('type', 'revenue')
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', $currentYear)
                ->sum('amount') ?? 0;

            // Despesas do mês atual
            $monthlyExpense = Transaction::where('user_id', $user_id)
                ->where('type', 'expense')
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', $currentYear)
                ->sum('amount') ?? 0;

            // Saldo atual
            $balance = $monthlyRevenue - $monthlyExpense;

            // Total de transações do mês
            $monthlyTransactions = Transaction::where('user_id', $user_id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', $currentYear)
                ->count();

            // Últimas transações
            $recentTransactions = Transaction::where('user_id', $user_id)
                ->with('category')
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard', compact(
                'balance',
                'monthlyRevenue',
                'monthlyExpense',
                'monthlyTransactions',
                'recentTransactions'
            ));
        } catch (\Exception $e) {
            // Em caso de erro, retorna valores zerados
            return view('dashboard', [
                'balance' => 0,
                'monthlyRevenue' => 0,
                'monthlyExpense' => 0,
                'monthlyTransactions' => 0,
                'recentTransactions' => collect()
            ])->with('error', 'Erro ao carregar dados do dashboard.');
        }
    }
}
