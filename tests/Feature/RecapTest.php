<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $this->get(route('recap.index'))
            ->assertRedirect(route('login'));
    }

    public function test_monthly_recap_returns_only_authenticated_users_transactions(): void
    {
        Carbon::setTestNow('2026-12-19 12:00:00');

        $user = User::factory()->create();
        $user->transactions()->create([
            'title' => 'Gaji',
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 5000000,
            'transaction_date' => '2026-12-10',
            'notes' => null,
        ]);
        $user->transactions()->create([
            'title' => 'Belanja',
            'type' => 'expense',
            'category' => 'Belanja',
            'amount' => 125000,
            'transaction_date' => '2026-12-12',
            'notes' => null,
        ]);

        $otherUser = User::factory()->create();
        $otherUser->transactions()->create([
            'title' => 'Transaksi lain',
            'type' => 'expense',
            'category' => 'Lainnya',
            'amount' => 999999,
            'transaction_date' => '2026-12-12',
            'notes' => null,
        ]);

        $response = $this->actingAs($user)->get(route('recap.index', [
            'period' => 'monthly',
            'offset' => 0,
        ]));

        $response
            ->assertOk()
            ->assertSee('Rekap Keuangan')
            ->assertSee('Rp 5.000.000')
            ->assertSee('Rp 125.000')
            ->assertDontSee('Rp 999.999')
            ->assertViewHas('totalIncome', 5000000)
            ->assertViewHas('totalExpense', 125000)
            ->assertViewHas('netBalance', 4875000)
            ->assertViewHas('totalCount', 2);
    }

    public function test_weekly_recap_builds_seven_chart_items(): void
    {
        Carbon::setTestNow('2026-12-19 12:00:00');

        $user = User::factory()->create();
        $user->transactions()->create([
            'title' => 'Kopi',
            'type' => 'expense',
            'category' => 'Makan',
            'amount' => 18000,
            'transaction_date' => '2026-12-19',
            'notes' => null,
        ]);

        $response = $this->actingAs($user)->get(route('recap.index', [
            'period' => 'weekly',
            'offset' => 0,
        ]));

        $response
            ->assertOk()
            ->assertSee('Grafik Harian')
            ->assertViewHas('period', 'weekly')
            ->assertViewHas('chartItems', function (array $chartItems): bool {
                return count($chartItems) === 7
                    && $chartItems[0]['label'] === 'Sen'
                    && $chartItems[6]['label'] === 'Min';
            });
    }

    public function test_invalid_period_and_future_offset_fall_back_to_current_month(): void
    {
        Carbon::setTestNow('2026-12-19 12:00:00');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('recap.index', [
            'period' => 'invalid',
            'offset' => 3,
        ]));

        $response
            ->assertOk()
            ->assertViewHas('period', 'monthly')
            ->assertViewHas('offset', 0)
            ->assertSee('Desember 2026');
    }
}
