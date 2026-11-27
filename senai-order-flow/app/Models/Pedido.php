<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'numero_pedido',
        'status',
        'data_pedido',
        'valor_total',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'itens_pedido')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    // Escopo Local: apenas pedidos aprovados
    public function scopeAprovados(Builder $query): Builder
    {
        return $query->where('status', 'APROVADO');
    }

    // Escopo Local: ordenacao cronologica decrescente
    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderByDesc('data_pedido');
    }
}
