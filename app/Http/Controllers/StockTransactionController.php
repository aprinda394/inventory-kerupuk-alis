<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi stok.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $type = $request->type;

        $transactions = StockTransaction::with([
            'rawMaterial',
            'user',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('rawMaterial', function ($materialQuery) use ($search) {
                        $materialQuery
                            ->where('code', 'like', '%' . $search . '%')
                            ->orWhere('name', 'like', '%' . $search . '%');
                    })
                    ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalIn = StockTransaction::where('type', 'in')
            ->sum('quantity');

        $totalOut = StockTransaction::where('type', 'out')
            ->sum('quantity');

        $totalTransactions = StockTransaction::count();

        return view(
            'stock-transactions.index',
            compact(
                'transactions',
                'search',
                'type',
                'totalIn',
                'totalOut',
                'totalTransactions'
            )
        );
    }


    /**
     * Menampilkan form tambah transaksi.
     */
    public function create()
    {
        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view(
            'stock-transactions.create',
            compact('rawMaterials')
        );
    }


    /**
     * Menyimpan transaksi stok.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'raw_material_id' => [
                'required',
                'exists:raw_materials,id',
            ],

            'type' => [
                'required',
                'in:in,out',
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'transaction_date' => [
                'required',
                'date',
            ],
        ], [
            'raw_material_id.required' =>
                'Bahan baku wajib dipilih.',

            'raw_material_id.exists' =>
                'Bahan baku tidak ditemukan.',

            'type.required' =>
                'Jenis transaksi wajib dipilih.',

            'type.in' =>
                'Jenis transaksi tidak valid.',

            'quantity.required' =>
                'Jumlah wajib diisi.',

            'quantity.numeric' =>
                'Jumlah harus berupa angka.',

            'quantity.min' =>
                'Jumlah transaksi minimal 0,01.',

            'description.max' =>
                'Keterangan maksimal 1000 karakter.',

            'transaction_date.required' =>
                'Tanggal transaksi wajib diisi.',

            'transaction_date.date' =>
                'Tanggal transaksi tidak valid.',
        ]);

        try {

            DB::transaction(function () use ($validated) {

                /*
                |--------------------------------------------------------------------------
                | Ambil bahan baku dan kunci record
                |--------------------------------------------------------------------------
                */

                $rawMaterial = RawMaterial::lockForUpdate()
                    ->findOrFail($validated['raw_material_id']);


                /*
                |--------------------------------------------------------------------------
                | Validasi stok keluar
                |--------------------------------------------------------------------------
                */

                if (
                    $validated['type'] === 'out' &&
                    $rawMaterial->stock < $validated['quantity']
                ) {
                    throw new \RuntimeException(
                        'Stok ' .
                        $rawMaterial->name .
                        ' tidak mencukupi. ' .
                        'Stok tersedia: ' .
                        number_format(
                            $rawMaterial->stock,
                            2,
                            ',',
                            '.'
                        ) .
                        ' ' .
                        $rawMaterial->unit .
                        '.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | Simpan transaksi
                |--------------------------------------------------------------------------
                */

                StockTransaction::create([
                    'raw_material_id' =>
                        $validated['raw_material_id'],

                    'user_id' =>
                        auth()->id(),

                    'type' =>
                        $validated['type'],

                    'quantity' =>
                        $validated['quantity'],

                    'description' =>
                        $validated['description'] ?? null,

                    'transaction_date' =>
                        $validated['transaction_date'],
                ]);


                /*
                |--------------------------------------------------------------------------
                | Update stok bahan baku
                |--------------------------------------------------------------------------
                */

                if ($validated['type'] === 'in') {

                    $rawMaterial->increment(
                        'stock',
                        $validated['quantity']
                    );

                } else {

                    $rawMaterial->decrement(
                        'stock',
                        $validated['quantity']
                    );
                }
            });


        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => $e->getMessage(),
                ]);

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->withErrors([
                    'quantity' =>
                        'Transaksi gagal disimpan. Silakan coba lagi.',
                ]);
        }


        return redirect()
            ->route('stock-transactions.index')
            ->with(
                'success',
                'Transaksi stok berhasil ditambahkan.'
            );
    }


    /**
     * Menampilkan detail transaksi.
     */
    public function show(StockTransaction $stockTransaction)
    {
        $stockTransaction->load([
            'rawMaterial',
            'user',
        ]);

        return view(
            'stock-transactions.show',
            compact('stockTransaction')
        );
    }


    /**
     * Menghapus transaksi dan mengembalikan perubahan stok.
     */
    public function destroy(StockTransaction $stockTransaction)
    {
        try {

            DB::transaction(function () use ($stockTransaction) {

                /*
                |--------------------------------------------------------------------------
                | Kunci bahan baku
                |--------------------------------------------------------------------------
                */

                $rawMaterial = RawMaterial::lockForUpdate()
                    ->findOrFail(
                        $stockTransaction->raw_material_id
                    );


                /*
                |--------------------------------------------------------------------------
                | Kembalikan stok
                |--------------------------------------------------------------------------
                */

                if ($stockTransaction->type === 'in') {

                    /*
                    | Jika transaksi masuk dihapus,
                    | stok harus dikurangi kembali.
                    */

                    if (
                        $rawMaterial->stock <
                        $stockTransaction->quantity
                    ) {
                        throw new \RuntimeException(
                            'Transaksi tidak dapat dihapus karena stok saat ini tidak mencukupi untuk mengembalikan perubahan.'
                        );
                    }

                    $rawMaterial->decrement(
                        'stock',
                        $stockTransaction->quantity
                    );

                } else {

                    /*
                    | Jika transaksi keluar dihapus,
                    | stok harus ditambahkan kembali.
                    */

                    $rawMaterial->increment(
                        'stock',
                        $stockTransaction->quantity
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | Hapus transaksi
                |--------------------------------------------------------------------------
                */

                $stockTransaction->delete();
            });


        } catch (\RuntimeException $e) {

            return back()
                ->with(
                    'error',
                    $e->getMessage()
                );

        } catch (\Throwable $e) {

            return back()
                ->with(
                    'error',
                    'Transaksi gagal dihapus. Silakan coba lagi.'
                );
        }


        return redirect()
            ->route('stock-transactions.index')
            ->with(
                'success',
                'Transaksi stok berhasil dihapus dan stok bahan baku telah diperbarui.'
            );
    }
}