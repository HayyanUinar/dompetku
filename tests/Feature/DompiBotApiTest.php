<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DompiBotApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.dompi.secret', 'test-dompi-secret');
    }

    private function botHeaders(): array
    {
        return ['X-DOMPI-SECRET' => 'test-dompi-secret'];
    }

    public function test_store_transaction_returns_unauthorized_without_valid_secret(): void
    {
        $response = $this->postJson('/api/bot/transactions', [
            'whatsapp_number' => '6281234567890',
            'type' => 'expense',
            'amount' => 25000,
            'title' => 'Es Kopi Susu',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJson([
                'ok' => false,
                'message' => 'Unauthorized bot request.',
            ]);
    }

    public function test_store_transaction_normalizes_local_phone_and_persists_whatsapp_source(): void
    {
        $user = User::factory()->create([
            'whatsapp_number' => '6281234567890',
        ]);

        $response = $this->postJson('/api/bot/transactions', [
            'whatsapp_number' => '081234567890',
            'type' => 'expense',
            'amount' => 25000,
            'title' => 'Es Kopi Susu',
            'category' => 'Makanan & Minuman',
            'date' => '2026-12-19',
        ], $this->botHeaders());

        $response
            ->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('stats.balance', -25000)
            ->assertJsonPath('stats.total_expense', 25000);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'title' => 'Es Kopi Susu',
            'amount' => 25000,
            'source' => 'whatsapp',
        ]);

        $transaction = Transaction::findOrFail($response->json('transaction_id'));
        $this->assertSame('2026-12-19', $transaction->transaction_date->toDateString());
    }

    public function test_store_transaction_returns_user_not_linked_404(): void
    {
        $response = $this->postJson('/api/bot/transactions', [
            'whatsapp_number' => '6289999999999',
            'type' => 'income',
            'amount' => 100000,
            'title' => 'Gaji',
        ], $this->botHeaders());

        $response
            ->assertNotFound()
            ->assertJsonPath('ok', false)
            ->assertJsonPath('code', 'USER_NOT_LINKED');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_summary_returns_balance_for_linked_whatsapp_user(): void
    {
        $user = User::factory()->create([
            'whatsapp_number' => '6281234567890',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'title' => 'Gaji',
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 5000000,
            'transaction_date' => '2026-12-19',
            'notes' => null,
            'source' => 'web',
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'title' => 'Belanja',
            'type' => 'expense',
            'category' => 'Belanja',
            'amount' => 125000,
            'transaction_date' => '2026-12-19',
            'notes' => null,
            'source' => 'whatsapp',
        ]);

        $response = $this->getJson(
            '/api/bot/summary?whatsapp_number=081234567890',
            $this->botHeaders(),
        );

        $response
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('stats.balance', 4875000)
            ->assertJsonPath('stats.total_income', 5000000)
            ->assertJsonPath('stats.total_expense', 125000);
    }
}
