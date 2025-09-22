@extends('components.app-layout')

@section('title', 'Nova Categoria')

@section('header-buttons')
<a href="{{ route('categories.index') }}" class="btn btn-secondary">
    ← Voltar
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">🏷️ Nova Categoria</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da Categoria *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name') }}"
                            placeholder="Ex: Alimentação, Salário, Transporte..." required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo *</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">Selecione o tipo...</option>
                            <option value="revenue" {{ old('type') == 'revenue' ? 'selected' : '' }}>
                                📈 Receita (Entrada de dinheiro)
                            </option>
                            <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                📉 Despesa (Saída de dinheiro)
                            </option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Escolha se esta categoria será usada para receitas (entradas) ou despesas (saídas).
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Limpar</button>
                        <button type="submit" class="btn btn-primary">Salvar Categoria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection