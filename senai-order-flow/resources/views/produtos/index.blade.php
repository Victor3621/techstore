@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded shadow">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1 class="text-2xl font-bold">Catálogo de Produtos Industriais</h1>
        <a href="{{ route('produtos.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Novo Produto</a>
    </div>

    @if (session('sucesso'))
        <div class="mt-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('sucesso') }}
        </div>
    @endif

    <table class="w-full mt-4">
        <thead>
            <tr>
                <th>Foto</th>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th style="text-align: right;">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>
                        @if ($produto->imagem)
                            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span style="color: #94a3b8;">Sem foto</span>
                        @endif
                    </td>
                    <td><code>{{ $produto->sku }}</code></td>
                    <td><strong>{{ $produto->nome }}</strong></td>
                    <td>{{ $produto->categoria->nome }}</td>
                    <td>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
                    <td>{{ $produto->estoque }} un</td>
                    <td style="text-align: right;">
                        <a href="{{ route('produtos.edit', $produto) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; padding: 20px;">Nenhum produto cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $produtos->links() }}</div>
</div>
@endsection
