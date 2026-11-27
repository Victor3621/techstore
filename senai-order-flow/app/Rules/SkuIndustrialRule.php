<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class SkuIndustrialRule implements ValidationRule
{
    /**
     * Valida o padrao industrial AAA-000 ou AAA-0000.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^[A-Z]{3}-\d{3,4}$/', (string) $value)) {
            $fail('O SKU deve seguir o padrão AAA-000 ou AAA-0000 (3 letras maiúsculas, hífen e 3 ou 4 dígitos).');
        }
    }
}
