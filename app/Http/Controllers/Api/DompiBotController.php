<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DompiBotController extends Controller
{
    private function checkSecret(Request $request): ?JsonResponse
    {
        $expected = config('services.dompi.secret');
        $provided = $request->header('X-DOMPI-SECRET');

        if (! $expected || ! hash_equals((string) $expected, (string) $provided)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized bot request.',
            ], 401);
        }

        return null;
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    private function findUserByPhone(string $phone): ?User
    {
        return User::where('whatsapp_number', $this->normalizePhone($phone))->first();
    }

    private function getBalanceStats(User $user): array
    {
        $totalIncome = (int) Transaction::whereBelongsTo($user)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = (int) Transaction::whereBelongsTo($user)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        return [
            'balance' => $balance,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'balance_formatted' => 'Rp '.number_format($balance, 0, ',', '.'),
            'income_formatted' => 'Rp '.number_format($totalIncome, 0, ',', '.'),
            'expense_formatted' => 'Rp '.number_format($totalExpense, 0, ',', '.'),
        ];
    }

    public function storeTransaction(Request $request): JsonResponse
    {
        if ($authError = $this->checkSecret($request)) {
            return $authError;
        }

        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:1'],
            'title' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date'],
        ]);

        $user = $this->findUserByPhone($validated['whatsapp_number']);

        if (! $user) {
            return response()->json([
                'ok' => false,
                'code' => 'USER_NOT_LINKED',
                'reply' => "Halo! Nomor WhatsApp kamu belum terhubung ke akun DompetKu.\n\nSilakan login ke https://dompetku.hamumu.my.id -> Pengaturan Profil -> masukkan nomor WA kamu dulu ya!",
            ], 404);
        }

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'type' => $validated['type'],
            'amount' => (int) $validated['amount'],
            'title' => $validated['title'],
            'category' => $validated['category'] ?: 'Lainnya',
            'notes' => $validated['notes'] ?? 'Dicatat via Dompi AI WhatsApp',
            'transaction_date' => $validated['date'] ?? now()->toDateString(),
            'source' => 'whatsapp',
        ]);

        $stats = $this->getBalanceStats($user);
        $emoji = $transaction->type === 'income' ? '🟢' : '🔴';
        $label = $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran';
        $sign = $transaction->type === 'income' ? '+' : '-';
        $amountFormatted = 'Rp '.number_format($transaction->amount, 0, ',', '.');

        return response()->json([
            'ok' => true,
            'transaction_id' => $transaction->id,
            'stats' => $stats,
            'reply' => "{$emoji} *{$label} tercatat!*\n\n"
                ."• Judul: {$transaction->title}\n"
                ."• Nominal: {$sign} {$amountFormatted}\n"
                ."• Kategori: {$transaction->category}\n\n"
                ."💰 *Sisa saldo:* {$stats['balance_formatted']}",
        ], 201);
    }

    public function summary(Request $request): JsonResponse
    {
        if ($authError = $this->checkSecret($request)) {
            return $authError;
        }

        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string'],
        ]);

        $user = $this->findUserByPhone($validated['whatsapp_number']);

        if (! $user) {
            return response()->json([
                'ok' => false,
                'code' => 'USER_NOT_LINKED',
                'reply' => "Halo! Nomor WhatsApp kamu belum terhubung ke akun DompetKu.\n\nHubungkan dulu di https://dompetku.hamumu.my.id -> Pengaturan Profil ya!",
            ], 404);
        }

        $stats = $this->getBalanceStats($user);
        $count = Transaction::whereBelongsTo($user)->count();

        return response()->json([
            'ok' => true,
            'stats' => $stats,
            'reply' => "📊 *Ringkasan DompetKu ({$user->name})*\n\n"
                ."💰 *Sisa saldo:* {$stats['balance_formatted']}\n"
                ."🟢 Pemasukan: + {$stats['income_formatted']}\n"
                ."🔴 Pengeluaran: - {$stats['expense_formatted']}\n"
                ."🧾 Total transaksi: {$count}",
        ]);
    }
}
