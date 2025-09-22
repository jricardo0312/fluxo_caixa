@extends('components.app-layout')

@section('title', $category->name)

@section('header-buttons')
<a href="{{ route('categories.index') }}" class="btn btn-secondary">
    ← Voltar
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">🔍 Detalhes da Categoria</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informações da Categoria</h6>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Nome:</th>
                                <td>{{ $category->name }}</td>
                            </tr>
                            <tr>
                                <th>Tipo:</th>
                                <td>
                                    @if($category->type === 'revenue')
                                    <span class="badge bg-success">📈 Receita</span>
                                    @else
                                    <span class="badge bg-danger">📉 Despesa</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Transações:</th>
                                <td>
                                    <span class="badge bg-primary">{{ $category->transactions()->count() }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Criada em:</th>
                                <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h6>Estatísticas</h6>
                        <div class="list-group">
                            <div class="list-group-item">
                                <strong>Total em Transações:</strong><br>
                                <span class="h5">
                                    R$ {{ number_format($category->transactions()->sum('amount'), 2, ',', '.') }}
                                </span>
                            </div>
                            <div class="list-group-item">
                                <strong>Maior Transação:</strong><br>
                                <span class="text-success">
                                    R$ {{ number_format($category->transactions()->max('amount') ?? 0, 2, ',', '.') }}
                                </span>
                            </div>
                            <div class="list-group-item">
                                <strong>Transação Mais Recente:</strong><br>
                                <small>
                                    @if($category->transactions()->latest()->first())
                                    {{ $category->transactions()->latest()->first()->date->format('d/m/Y') }}
                                    @else
                                    Nenhuma transação
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary">
                        ✏️ Editar Categoria
                    </a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Tem certeza que deseja excluir esta categoria?')">
                            🗑️ Excluir Categoria
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection