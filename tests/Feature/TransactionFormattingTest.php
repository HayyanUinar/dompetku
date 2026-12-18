<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionFormattingTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_accepts_formatted_rupiah_amount(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('transactions.store'), [
                'title' => 'Gaji Bulanan',
                'type' => 'income',
                'category' => 'Gaji',
                'amount' => '1.250.000',
                'transaction_date' => '2026-12-19',
                'notes' => '',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'title' => 'Gaji Bulanan',
            'amount' => 1250000,
        ]);
    }

    public function test_update_accepts_formatted_rupiah_amount(): void
    {
        $user = User::factory()->create();
        $transaction = $user->transactions()->create([
            'title' => 'Makan Siang',
            'type' => 'expense',
            'category' => 'Makan',
            'amount' => 45000,
            'transaction_date' => '2026-12-19',
            'notes' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('transactions.update', $transaction), [
                'title' => 'Makan Malam',
                'type' => 'expense',
                'category' => 'Makan',
                'amount' => '75.500',
                'transaction_date' => '2026-12-19',
                'notes' => '',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('transactions.index'));

        $transaction->refresh();

        $this->assertSame('Makan Malam', $transaction->title);
        $this->assertSame(75500, $transaction->amount);
    }
}
