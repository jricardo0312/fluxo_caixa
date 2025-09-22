@extends('components.app-layout')

@section('title', 'Categorias')

@section('header-buttons')
<a href="{{ route('categories.create') }}" class="btn btn-primary">
    ➕ Nova Categoria
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">🏷️ Gerenciar Categorias</h5>
    </div>
    <div class="card-body">
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Transações Vinculadas</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>
                            @if($category->type === 'revenue')
                            <span class="badge bg-success">📈 Receita</span>
                            @else
                            <span class="badge bg-danger">📉 Despesa</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $category->transactions_count ?? $category->transactions()->count() }}</span>
                            transações
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                    class="btn btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <form action="{{ route('categories.destroy', $category->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Tem certeza que deseja excluir esta categoria?')"
                                        title="Excluir">
                                        <i class="bi bi-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-tags" style="font-size: 3rem; color: #6c757d;"></i>
            </div>
            <h5 class="text-muted">Nenhuma categoria encontrada</h5>
            <p class="text-muted">Comece criando sua primeira categoria para organizar suas transações.</p>
            <a href="{{ route('categories.create') }}" class="btn btn-primary mt-3">
                ➕ Criar Primeira Categoria
            </a>
        </div>
        @endif
    </div>
</div>
@endsection