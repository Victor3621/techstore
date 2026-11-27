@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Editar Produto Industrial</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul class="list-disc ml-5 mt-1">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="categoria_id" class="block font-medium">Categoria</label>
            <select name="categoria_id" id="categoria_id" class="w-full border rounded p-2">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="sku" class="block font-medium">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku', $produto->sku) }}" class="w-full border rounded p-2">
            @error('sku')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="nome" class="block font-medium">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome) }}" class="w-full border rounded p-2">
            @error('nome')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label for="preco" class="block font-medium">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $produto->preco) }}" class="w-full border rounded p-2">
                @error('preco')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estoque" class="block font-medium">Estoque</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque) }}" class="w-full border rounded p-2">
                @error('estoque')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="imagem" class="block font-medium">Trocar Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            @if ($produto->imagem)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;">
                </div>
            @endif
            <input type="file" name="imagem" id="imagem" class="w-full border rounded p-2">
            @error('imagem')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Atualizar Produto
        </button>
    </form>
</div>
@endsection
