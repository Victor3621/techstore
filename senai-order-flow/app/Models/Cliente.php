<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'razao_social',
        'cnpj',
        'email',
        'telefone',
    ];

    // Relacionamento 1:1
    public function perfilFinanceiro(): HasOne
    {
        return $this->hasOne(PerfilFinanceiro::class);
    }

    // Relacionamento 1:N
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}
