@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Adicionar Nova Transação</h2>

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="description">Descrição:</label>
            <input type="text" class="form-control" id="description" name="description" required>
        </div>

        <div class="form-group">
            <label for="amount">Valor (R$):</label>
            <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="type">Tipo:</label>
            <select class="form-control" id="type" name="type" required>
                <option value="revenue">Receita</option>
                <option value="expense">Despesa</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date">Data:</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label for="category_id">Categoria:</label>
            <select class="form-control" id="category_id" name="category_id">
                <option value="">Nenhuma</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Transação</button>
    </form>
</div>
@endsection