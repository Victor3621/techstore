<?php

declare(strict_types=1);

namespace Tests\Feature\Rules;

use App\Rules\SkuIndustrialRule;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SkuIndustrialRuleTest extends TestCase
{
    #[DataProvider('skusValidos')]
    public function test_aceita_skus_industriais_validos(string $sku): void
    {
        $validator = Validator::make(['sku' => $sku], ['sku' => [new SkuIndustrialRule]]);

        $this->assertTrue($validator->passes());
    }

    public static function skusValidos(): array
    {
        return [
            'tres_digitos' => ['IND-501'],
            'quatro_digitos' => ['PRD-1042'],
        ];
    }

    #[DataProvider('skusInvalidos')]
    public function test_rejeita_skus_fora_do_padrao(string $sku): void
    {
        $validator = Validator::make(['sku' => $sku], ['sku' => [new SkuIndustrialRule]]);

        $this->assertFalse($validator->passes());
        $this->assertSame(
            'O SKU deve seguir o padrão AAA-000 ou AAA-0000 (3 letras maiúsculas, hífen e 3 ou 4 dígitos).',
            $validator->errors()->first('sku'),
        );
    }

    public static function skusInvalidos(): array
    {
        return [
            'minusculas' => ['prd-1042'],
            'dois_digitos' => ['PRD-10'],
            'cinco_digitos' => ['PRD-12345'],
            'digito_no_prefixo' => ['PR1-1042'],
            'sem_hifen' => ['PRD1042'],
        ];
    }
}
