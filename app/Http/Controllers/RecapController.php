<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecapController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $period = $request->string('period')->toString();
        if (! in_array($period, ['weekly', 'monthly'], true)) {
            $period = 'monthly';
        }

        $offset = (int) $request->query('offset', 0);
        if ($offset > 0) {
            $offset = 0;
        }

        Carbon::setLocale('id');
        $now = Carbon::now();

        if ($period === 'weekly') {
            $start = $now->copy()->startOfWeek(Carbon::MONDAY)->addWeeks($offset);
            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);
            $periodLabel = $start->translatedFormat('d M').' – '.$end->translatedFormat('d M Y');
        } else {
            $start = $now->copy()->startOfMonth()->addMonths($offset);
            $end = $start->copy()->endOfMonth();
            $periodLabel = $start->translatedFormat('F Y');
        }

        $transactions = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('transaction_date')
            ->get();

        $totalIncome = (int) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (int) $transactions->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        $totalCount = $transactions->count();

        $chartItems = [];
        if ($period === 'weekly') {
            for ($i = 0; $i < 7; $i++) {
                $day = $start->copy()->addDays($i);
                $dayTransactions = $transactions->filter(
                    fn (Transaction $transaction): bool => $transaction->transaction_date->toDateString() === $day->toDateString()
                );

                $chartItems[] = [
                    'label' => $day->translatedFormat('D'),
                    'income' => (int) $dayTransactions->where('type', 'income')->sum('amount'),
                    'expense' => (int) $dayTransactions->where('type', 'expense')->sum('amount'),
                ];
            }
        } else {
            $cursor = $start->copy();
            $weekNumber = 1;
            while ($cursor->lte($end)) {
                $weekStart = $cursor->copy();
                $weekEnd = $cursor->copy()->addDays(6);
                if ($weekEnd->gt($end)) {
                    $weekEnd = $end->copy();
                }

                $weekTransactions = $transactions->filter(
                    fn (Transaction $transaction): bool => $transaction->transaction_date->between($weekStart, $weekEnd)
                );

                $chartItems[] = [
                    'label' => 'Mg '.$weekNumber,
                    'income' => (int) $weekTransactions->where('type', 'income')->sum('amount'),
                    'expense' => (int) $weekTransactions->where('type', 'expense')->sum('amount'),
                ];

                $cursor->addDays(7);
                $weekNumber++;
            }
        }

        $maxChartValue = max(
            1,
            collect($chartItems)->max(fn (array $item): int => max($item['income'], $item['expense']))
        );

        $expenseByCategory = $transactions->where('type', 'expense')
            ->groupBy('category')
            ->map(function ($group, $category) use ($totalExpense): array {
                $sum = (int) $group->sum('amount');

                return [
                    'category' => $category ?: 'Lainnya',
                    'total' => $sum,
                    'count' => $group->count(),
                    'percent' => $totalExpense > 0 ? round(($sum / $totalExpense) * 100) : 0,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $incomeByCategory = $transactions->where('type', 'income')
            ->groupBy('category')
            ->map(function ($group, $category) use ($totalIncome): array {
                $sum = (int) $group->sum('amount');

                return [
                    'category' => $category ?: 'Lainnya',
                    'total' => $sum,
                    'count' => $group->count(),
                    'percent' => $totalIncome > 0 ? round(($sum / $totalIncome) * 100) : 0,
                ];
            })
            ->sortByDesc('total')
            ->values();

        return view('recap.index', compact(
            'period',
            'offset',
            'periodLabel',
            'totalIncome',
            'totalExpense',
            'netBalance',
            'totalCount',
            'chartItems',
            'maxChartValue',
            'expenseByCategory',
            'incomeByCategory'
        ));
    }
}
