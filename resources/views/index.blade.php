<form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta transação?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
</form>