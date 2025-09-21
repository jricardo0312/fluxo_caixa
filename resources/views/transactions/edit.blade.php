@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Transação</h2>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Diretiva para indicar que o método é PUT --}}

        <div class="form-group">
            <label for="description">Descrição:</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ $transaction->description }}" required>
        </div>

        <div class="form-group">
            <label for="amount">Valor (R$):</label>
            <input type="number" class="form-control" id="amount" name="amount" step="0.01" value="{{ $transaction->amount }}" required>
        </div>

        <div class="form-group">
            <label for="type">Tipo:</label>
            <select class="form-control" id="type" name="type" required>
                <option value="revenue" {{ $transaction->type == 'revenue' ? 'selected' : '' }}>Receita</option>
                <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>Despesa</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date">Data:</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ $transaction->date }}" required>
        </div>

        <div class="form-group">
            <label for="category_id">Categoria:</label>
            <select class="form-control" id="category_id" name="category_id">
                <option value="">Nenhuma</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $transaction->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Transação</button>
    </form>
</div>
@endsection