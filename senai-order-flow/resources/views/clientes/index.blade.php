@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card">
    <h2 style="color: #38bdf8; margin: 0 0 15px 0;">{{ $titulo }}</h2>

    <table>
        <thead>
            <tr>
                <th>Razão Social</th>
                <th>CNPJ</th>
                <th>Contato</th>
                <th>Limite de Crédito (1:1)</th>
                <th>Condição Faturamento</th>
                <th>Total Pedidos (1:N)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $c)
                <tr>
                    <td><strong>{{ $c->razao_social }}</strong></td>
                    <td><code>{{ $c->cnpj }}</code></td>
                    <td>{{ $c->email }}</td>
                    <td style="color: #4ade80; font-weight: bold;">
                        R$ {{ number_format((float)$c->perfilFinanceiro->limite_credito, 2, ',', '.') }}
                    </td>
                    <td>{{ $c->perfilFinanceiro->dias_faturamento }} dias</td>
                    <td>{{ $c->pedidos_count }} pedidos</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
