@extends('layouts.app')

@section('titulo', 'Gestão de Pedidos B2B')

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="color: #38bdf8; margin: 0;">Pedidos & Suprimentos Industriais</h2>
        <span style="font-size: 0.85rem; color: #4ade80; font-weight: bold;">Eager Loading Ativo (Zero N+1)</span>
    </div>

    <div class="grid-stats">
        <div style="background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155; text-align: center;">
            <span style="font-size: 0.78rem; color: #94a3b8; font-weight: bold;">Total de Pedidos</span>
            <strong style="display: block; font-size: 1.8rem; color: #38bdf8; margin-top: 6px;">{{ $totalPedidos }}</strong>
        </div>
        <div style="background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155; text-align: center;">
            <span style="font-size: 0.78rem; color: #94a3b8; font-weight: bold;">Faturamento Aprovado</span>
            <strong style="display: block; font-size: 1.8rem; color: #4ade80; margin-top: 6px;">R$ {{ number_format($totalFaturado, 2, ',', '.') }}</strong>
        </div>
    </div>

    {{-- Filtro por Status via Query String --}}
    <div style="margin: 20px 0; display: flex; gap: 8px;">
        <a href="{{ route('pedidos.index') }}" class="btn" style="background: {{ $statusFiltro === '' ? '#0284c7' : '#334155' }};">Todos</a>
        <a href="{{ route('pedidos.index', ['status' => 'aprovado']) }}" class="btn" style="background: {{ $statusFiltro === 'aprovado' ? '#0284c7' : '#334155' }};">Aprovados</a>
        <a href="{{ route('pedidos.index', ['status' => 'pendente']) }}" class="btn" style="background: {{ $statusFiltro === 'pendente' ? '#0284c7' : '#334155' }};">Pendentes</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Cliente Industrial (1:N)</th>
                <th>Classificação de Crédito (1:1)</th>
                <th>Qtd Itens (withCount)</th>
                <th>Valor Total</th>
                <th>Status</th>
                <th style="text-align: right;">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $p)
                <tr>
                    <td><strong>{{ $p->numero_pedido }}</strong></td>
                    <td>{{ $p->cliente->razao_social }}</td>
                    <td><x-badge-status :status="$p->cliente->perfilFinanceiro->status_credito ?? 'NORMAL'" /></td>
                    <td>{{ $p->produtos_count }} itens</td>
                    <td style="color: #38bdf8; font-weight: bold;">R$ {{ number_format((float)$p->valor_total, 2, ',', '.') }}</td>
                    <td><x-badge-status :status="$p->status" /></td>
                    <td style="text-align: right;">
                        <a href="{{ route('pedidos.show', $p->numero_pedido) }}" class="btn">Ver Itens (N:N)</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; color: #94a3b8;">Nenhum pedido localizado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
