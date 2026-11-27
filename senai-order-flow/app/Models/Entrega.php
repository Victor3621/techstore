<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Entrega extends Model
{
    protected $attributes = [
        'status' => 'AGUARDANDO',
    ];

    protected $fillable = [
        'pedido_id',
        'codigo_rastreio',
        'motorista',
        'status',
        'previsao_entrega',
        'entregue_em',
        'observacoes',
    ];

    protected $casts = [
        'previsao_entrega' => 'date',
        'entregue_em' => 'datetime',
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
