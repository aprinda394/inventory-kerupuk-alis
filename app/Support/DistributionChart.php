<?php

namespace App\Support;

use App\Models\ProductStockTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DistributionChart
{
    /**
     * Membuat data grafik distribusi produk.
     * Semua jumlah menggunakan satuan Kg.
     */
    public static function build(Request $request): array
    {
        $timezone = 'Asia/Jakarta';

        $allowedPeriods = [
            'daily' => ['default' => 7, 'max' => 365],
            'weekly' => ['default' => 8, 'max' => 104],
            'monthly' => ['default' => 12, 'max' => 120],
            'yearly' => ['default' => 5, 'max' => 50],
        ];

        $period = $request->query('period', 'daily');

        if (!array_key_exists($period, $allowedPeriods)) {
            $period = 'daily';
        }

        $amount = filter_var(
            $request->query('amount'),
            FILTER_VALIDATE_INT
        );

        if ($amount === false || $amount === null) {
            $amount = $allowedPeriods[$period]['default'];
        }

        $amount = max(
            1,
            min($amount, $allowedPeriods[$period]['max'])
        );

        $now = Carbon::now($timezone);

        switch ($period) {
            case 'weekly':
                $endDate = $now->copy()->endOfWeek(Carbon::SUNDAY);
                $startDate = $now->copy()
                    ->startOfWeek(Carbon::MONDAY)
                    ->subWeeks($amount - 1);
                break;

            case 'monthly':
                $endDate = $now->copy()->endOfMonth();
                $startDate = $now->copy()
                    ->startOfMonth()
                    ->subMonths($amount - 1);
                break;

            case 'yearly':
                $endDate = $now->copy()->endOfYear();
                $startDate = $now->copy()
                    ->startOfYear()
                    ->subYears($amount - 1);
                break;

            default:
                $endDate = $now->copy()->endOfDay();
                $startDate = $now->copy()
                    ->startOfDay()
                    ->subDays($amount - 1);
                break;
        }

        $transactions = ProductStockTransaction::distribution()
            ->whereBetween('transaction_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->get([
                'transaction_date',
                'quantity',
                'stock_quantity',
            ]);

        $totals = [];

        foreach ($transactions as $transaction) {
            $date = Carbon::parse(
                $transaction->transaction_date,
                $timezone
            );

            $key = self::getPeriodKey($date, $period);

            // Gunakan stock_quantity jika tidak NULL,
            // termasuk ketika nilainya benar-benar 0.
            $quantity = (float) (
                $transaction->stock_quantity !== null
                    ? $transaction->stock_quantity
                    : $transaction->quantity
            );

            $totals[$key] = ($totals[$key] ?? 0) + $quantity;
        }

        $labels = [];
        $data = [];

        $cursor = $startDate->copy();

        for ($i = 0; $i < $amount; $i++) {
            $key = self::getPeriodKey($cursor, $period);

            $labels[] = self::getPeriodLabel($cursor, $period);
            $data[] = round((float) ($totals[$key] ?? 0), 2);

            switch ($period) {
                case 'weekly':
                    $cursor->addWeek();
                    break;

                case 'monthly':
                    $cursor->addMonth();
                    break;

                case 'yearly':
                    $cursor->addYear();
                    break;

                default:
                    $cursor->addDay();
                    break;
            }
        }

        return [
            'distributionChartPeriod' => $period,
            'distributionChartAmount' => $amount,
            'distributionChartLabels' => $labels,
            'distributionChartData' => $data,
        ];
    }

    private static function getPeriodKey(
        Carbon $date,
        string $period
    ): string {
        return match ($period) {
            'weekly' => $date->format('o-W'),
            'monthly' => $date->format('Y-m'),
            'yearly' => $date->format('Y'),
            default => $date->format('Y-m-d'),
        };
    }

    private static function getPeriodLabel(
        Carbon $date,
        string $period
    ): string {
        return match ($period) {
            'weekly' => $date->copy()
                ->startOfWeek(Carbon::MONDAY)
                ->translatedFormat('d M'),

            'monthly' => $date->translatedFormat('M Y'),

            'yearly' => $date->format('Y'),

            default => $date->translatedFormat('d/m'),
        };
    }
}