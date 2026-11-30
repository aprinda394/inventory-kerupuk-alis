<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Transaksi bahan baku lama yang belum punya kode.
        if (Schema::hasColumn('stock_transactions', 'transaction_code')) {
            DB::table('stock_transactions')
                ->whereNull('transaction_code')
                ->orderBy('id')
                ->chunkById(200, function ($rows) {
                    foreach ($rows as $row) {
                        $date = Carbon::parse($row->created_at ?? $row->transaction_date ?? now())->format('Ymd');

                        DB::table('stock_transactions')
                            ->where('id', $row->id)
                            ->update([
                                'transaction_code' => ($row->type === 'in' ? 'BBM' : 'BBK')
                                    . '-' . $date . '-'
                                    . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                            ]);
                    }
                });
        }

        // Transaksi produk jadi lama yang belum punya kode.
        if (Schema::hasColumn('product_stock_transactions', 'transaction_code')) {
            DB::table('product_stock_transactions')
                ->whereNull('transaction_code')
                ->orderBy('id')
                ->chunkById(200, function ($rows) {
                    foreach ($rows as $row) {
                        $date = Carbon::parse($row->created_at ?? $row->transaction_date ?? now())->format('Ymd');

                        if ($row->type === 'in') {
                            $prefix = 'PRM';
                        } elseif (str_starts_with((string) $row->description, 'Kerusakan Produk Jadi')) {
                            $prefix = 'RSK';
                        } else {
                            $prefix = 'DIST';
                        }

                        DB::table('product_stock_transactions')
                            ->where('id', $row->id)
                            ->update([
                                'transaction_code' => $prefix . '-' . $date . '-'
                                    . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                            ]);
                    }
                });
        }
    }

    public function down(): void
    {
        // Kode yang sudah terisi tidak dihapus.
    }
};