@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Balanço Patrimonial Simplificado</h2>

    <div class="row">
        {{-- Ativos --}}
        <div class="col-md-6">
            <div class="card p-4">
                <h3>Ativos</h3>
                <p>Caixa e Equivalentes de Caixa: **R$ {{ number_format($totalAssets, 2, ',', '.') }}**</p>
                <hr>
                <h4>Total de Ativos: **R$ {{ number_format($totalAssets, 2, ',', '.') }}**</h4>
            </div>
        </div>

        {{-- Passivos e Patrimônio Líquido --}}
        <div class="col-md-6">
            <div class="card p-4">
                <h3>Passivos e Patrimônio Líquido</h3>
                <p>Passivos: **R$ {{ number_format($totalLiabilities, 2, ',', '.') }}**</p>
                <p>Patrimônio Líquido: **R$ {{ number_format($totalEquity, 2, ',', ',', '.') }}**</p>
                <hr>
                <h4>Total de Passivos e PL: **R$ {{ number_format($totalLiabilities + $totalEquity, 2, ',', '.') }}**</h4>
            </div>
        </div>
    </div>
</div>
@endsection