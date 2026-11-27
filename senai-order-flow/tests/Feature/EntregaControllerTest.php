<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Entrega;
use App\Models\Pedido;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

final class EntregaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_listagem_retorna_entregas_com_pedido_e_cliente(): void
    {
        $entrega = $this->entrega();

        $this->getJson('/api/entregas')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.id', $entrega->id)
            ->assertJsonPath('data.0.pedido.numero_pedido', 'PED-1001')
            ->assertJsonPath('data.0.pedido.cliente.razao_social', 'Cliente Teste LTDA');
    }

    public function test_criacao_retorna_201_e_aplica_status_padrao(): void
    {
        $pedido = $this->pedido();

        $this->postJson('/api/entregas', [
            'pedido_id' => $pedido->id,
            'codigo_rastreio' => 'RAST-1001',
            'motorista' => 'João da Silva',
            'previsao_entrega' => '2026-12-01',
        ])
            ->assertCreated()
            ->assertJsonPath('data.codigo_rastreio', 'RAST-1001')
            ->assertJsonPath('data.status', 'AGUARDANDO')
            ->assertJsonPath('data.pedido.numero_pedido', 'PED-1001');

        $this->assertDatabaseHas('entregas', [
            'pedido_id' => $pedido->id,
            'codigo_rastreio' => 'RAST-1001',
            'status' => 'AGUARDANDO',
            'previsao_entrega' => '2026-12-01 00:00:00',
        ]);
    }

    public function test_criacao_rejeita_payload_vazio_com_mensagens_em_portugues(): void
    {
        $this->postJson('/api/entregas', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'pedido_id' => 'O pedido vinculado é obrigatório.',
                'codigo_rastreio' => 'O código de rastreio é obrigatório.',
                'motorista' => 'Informe o nome do motorista responsável.',
                'previsao_entrega' => 'Informe a data prevista para entrega.',
            ]);

        $this->assertDatabaseCount('entregas', 0);
    }

    public function test_exibicao_retorna_os_dados_da_entrega(): void
    {
        $entrega = $this->entrega();

        $this->getJson("/api/entregas/{$entrega->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $entrega->id)
            ->assertJsonPath('data.previsao_entrega', '2026-12-01')
            ->assertJsonPath('data.pedido.cliente.razao_social', 'Cliente Teste LTDA');
    }

    public function test_atualizacao_aceita_mesmo_codigo_e_altera_status(): void
    {
        $entrega = $this->entrega();

        $this->patchJson("/api/entregas/{$entrega->id}", [
            'codigo_rastreio' => 'RAST-1001',
            'status' => 'EM_ROTA',
            'motorista' => 'Maria Souza',
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'EM_ROTA')
            ->assertJsonPath('data.motorista', 'Maria Souza');

        $this->assertDatabaseHas('entregas', [
            'id' => $entrega->id,
            'codigo_rastreio' => 'RAST-1001',
            'status' => 'EM_ROTA',
            'motorista' => 'Maria Souza',
        ]);
    }

    public function test_atualizacao_rejeita_status_invalido(): void
    {
        $entrega = $this->entrega();

        $this->patchJson("/api/entregas/{$entrega->id}", ['status' => 'CANCELADO'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'status' => 'Status inválido. Use: AGUARDANDO, EM_ROTA, ENTREGUE ou OCORRENCIA.',
            ]);
    }

    public function test_remocao_retorna_204_e_exclui_entrega(): void
    {
        $entrega = $this->entrega();

        $this->deleteJson("/api/entregas/{$entrega->id}")->assertNoContent();

        $this->assertDatabaseMissing('entregas', ['id' => $entrega->id]);
    }

    private function entrega(): Entrega
    {
        return Entrega::create([
            'pedido_id' => $this->pedido()->id,
            'codigo_rastreio' => 'RAST-1001',
            'motorista' => 'João da Silva',
            'status' => 'AGUARDANDO',
            'previsao_entrega' => '2026-12-01',
        ]);
    }

    private function pedido(): Pedido
    {
        $cliente = Cliente::create([
            'razao_social' => 'Cliente Teste LTDA',
            'cnpj' => '12345678000195',
            'email' => 'contato@example.com',
            'telefone' => '11999999999',
        ]);

        return Pedido::create([
            'cliente_id' => $cliente->id,
            'numero_pedido' => 'PED-1001',
            'status' => 'APROVADO',
            'data_pedido' => '2026-11-27',
            'valor_total' => 150.00,
        ]);
    }
}
