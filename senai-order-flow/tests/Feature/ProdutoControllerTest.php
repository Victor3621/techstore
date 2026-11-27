<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class ProdutoControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_renderiza_formulario_de_cadastro(): void
    {
        $this->categoria();

        $this->get(route('produtos.create'))
            ->assertOk()
            ->assertSee('Cadastrar Novo Produto Industrial')
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_cria_produto_com_sku_normalizado_e_imagem(): void
    {
        Storage::fake('public');
        $payload = $this->payload('prd-1042');
        $payload['imagem'] = UploadedFile::fake()->createWithContent(
            'fresa.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        );

        $this->post(route('produtos.store'), $payload)
            ->assertRedirect(route('produtos.index'))
            ->assertSessionHas('sucesso', 'Produto cadastrado com segurança!');

        $produto = Produto::where('sku', 'PRD-1042')->firstOrFail();
        $this->assertSame(180.0, (float) $produto->preco);
        $this->assertNotNull($produto->imagem);
        Storage::disk('public')->assertExists($produto->imagem);
    }

    #[DataProvider('skusInvalidos')]
    public function test_rejeita_sku_invalido_no_cadastro(string $sku): void
    {
        $this->post(route('produtos.store'), $this->payload($sku))
            ->assertSessionHasErrors([
                'sku' => 'O SKU deve seguir o padrão AAA-000 ou AAA-0000 (3 letras maiúsculas, hífen e 3 ou 4 dígitos).',
            ]);

        $this->assertDatabaseCount('produtos', 0);
    }

    public static function skusInvalidos(): array
    {
        return [
            'dois_digitos' => ['PRD-10'],
            'cinco_digitos' => ['PRD-12345'],
        ];
    }

    public function test_rejeita_sku_duplicado_no_cadastro(): void
    {
        Produto::create($this->payload('PRD-1042'));

        $this->post(route('produtos.store'), $this->payload('PRD-1042'))
            ->assertSessionHasErrors(['sku' => 'Este código SKU já está cadastrado no catálogo.']);

        $this->assertDatabaseCount('produtos', 1);
    }

    public function test_rejeita_arquivo_que_nao_e_imagem(): void
    {
        Storage::fake('public');
        $payload = $this->payload('PRD-1042');
        $payload['imagem'] = UploadedFile::fake()->create('notas.txt', 10, 'text/plain');

        $this->post(route('produtos.store'), $payload)
            ->assertSessionHasErrors(['imagem' => 'O arquivo enviado deve ser uma imagem válida.']);

        $this->assertDatabaseCount('produtos', 0);
    }

    public function test_atualiza_produto_mantendo_o_proprio_sku(): void
    {
        $produto = Produto::create($this->payload('IND-501'));

        $this->put(route('produtos.update', $produto), $this->payload('ind-501', ['nome' => 'Fresa Metal Duro 16mm']))
            ->assertRedirect(route('produtos.index'))
            ->assertSessionHas('sucesso', 'Produto atualizado com sucesso!');

        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'sku' => 'IND-501',
            'nome' => 'Fresa Metal Duro 16mm',
        ]);
    }

    public function test_rejeita_sku_duplicado_na_atualizacao(): void
    {
        $produto = Produto::create($this->payload('IND-501'));
        Produto::create($this->payload('PRD-1042'));

        $this->put(route('produtos.update', $produto), $this->payload('PRD-1042'))
            ->assertSessionHasErrors('sku');
    }

    private function categoria(): Categoria
    {
        return Categoria::firstOrCreate(
            ['slug' => 'usinagem-precisao'],
            ['nome' => 'Usinagem de Precisão'],
        );
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(string $sku, array $overrides = []): array
    {
        return array_merge([
            'categoria_id' => $this->categoria()->id,
            'sku' => $sku,
            'nome' => 'Fresa Metal Duro 12mm',
            'preco' => 180.00,
            'estoque' => 50,
        ], $overrides);
    }
}
