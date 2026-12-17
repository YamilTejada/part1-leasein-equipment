<?php

namespace Tests\Feature;

use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => ':memory:',
        ]);
    }

    public function test_equipment_is_returned_as_a_list_with_the_required_fields(): void
    {
        $this->seed(EquipmentSeeder::class);

        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonCount(12)
            ->assertJsonPath('0.codigo', 'EQ001')
            ->assertJsonPath('0.fecha_entrega', '2026-11-18')
            ->assertJsonStructure([
                '*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'],
            ]);
    }

    public function test_validation_preserves_input_order_and_matches_literal_substrings(): void
    {
        $this->seed(EquipmentSeeder::class);

        $this->postJson('/api/validar-equipos', [
            'codigos' => ['  eq  ', 'A12', 'EQ999', '%', '_', 'EQ001'],
        ])->assertOk()->assertExactJson([
            'encontrados' => ['eq', 'A12', 'EQ001'],
            'no_encontrados' => ['EQ999', '%', '_'],
        ]);
    }

    #[DataProvider('invalidRequests')]
    public function test_invalid_codes_return_json_validation_errors(array $input, string $field): void
    {
        $this->postJson('/api/validar-equipos', $input)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);
    }

    public static function invalidRequests(): iterable
    {
        yield 'missing list' => [[], 'codigos'];
        yield 'empty list' => [['codigos' => []], 'codigos'];
        yield 'associative object' => [['codigos' => ['code' => 'EQ001']], 'codigos'];
        yield 'numeric item' => [['codigos' => [123]], 'codigos.0'];
        yield 'blank item' => [['codigos' => ['  ']], 'codigos.0'];
        yield 'long item' => [['codigos' => [str_repeat('A', 101)]], 'codigos.0'];
        yield 'too many items' => [['codigos' => array_fill(0, 501, 'EQ')], 'codigos'];
    }
}
