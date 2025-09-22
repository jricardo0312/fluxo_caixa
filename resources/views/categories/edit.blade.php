@extends('components.app-layout')

@section('title', 'Editar Categoria')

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
                <h5 class="card-title mb-0">✏️ Editar Categoria</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da Categoria *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Tipo *</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="revenue" {{ old('type', $category->type) == 'revenue' ? 'selected' : '' }}>
                                📈 Receita
                            </option>
                            <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>
                                📉 Despesa
                            </option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="alert alert-info">
                            <small>
                                <strong>💡 Informação:</strong> Esta categoria possui
                                <strong>{{ $category->transactions()->count() }}</strong>
                                transações vinculadas.
                            </small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary me-md-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection