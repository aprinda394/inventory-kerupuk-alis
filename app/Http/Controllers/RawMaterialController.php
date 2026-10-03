<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    /**
     * Menampilkan daftar bahan baku.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $rawMaterials = RawMaterial::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('unit', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $totalStock = RawMaterial::sum('stock');

        return view(
            'raw-materials.index',
            compact(
                'rawMaterials',
                'totalMaterials',
                'lowStock',
                'totalStock',
                'search'
            )
        );
    }

    /**
     * Form tambah bahan baku.
     */
    public function create()
    {
        return view('raw-materials.create');
    }

    /**
     * Menyimpan bahan baku.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:raw_materials,code',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'unit' => [
                'required',
                'string',
                'max:30',
            ],

            'stock' => [
                'required',
                'numeric',
                'min:0',
            ],

            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'code.required' => 'Kode bahan baku wajib diisi.',
            'code.unique' => 'Kode bahan baku sudah digunakan.',
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
        ]);

        RawMaterial::create($validated);

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    /**
     * Detail bahan baku.
     */
    public function show(RawMaterial $rawMaterial)
    {
        $rawMaterial->load([
            'stockTransactions' => function ($query) {
                $query
                    ->latest('transaction_date')
                    ->latest('id');
            },
        ]);

        return view(
            'raw-materials.show',
            compact('rawMaterial')
        );
    }

    /**
     * Form edit.
     */
    public function edit(RawMaterial $rawMaterial)
    {
        return view(
            'raw-materials.edit',
            compact('rawMaterial')
        );
    }

    /**
     * Update bahan baku.
     */
    public function update(
        Request $request,
        RawMaterial $rawMaterial
    ) {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:raw_materials,code,' . $rawMaterial->id,
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'unit' => [
                'required',
                'string',
                'max:30',
            ],

            'stock' => [
                'required',
                'numeric',
                'min:0',
            ],

            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
            ],
        ], [
            'code.required' => 'Kode bahan baku wajib diisi.',
            'code.unique' => 'Kode bahan baku sudah digunakan.',
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
        ]);

        $rawMaterial->update($validated);

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    /**
     * Hapus bahan baku.
     */
    public function destroy(RawMaterial $rawMaterial)
    {
        $rawMaterial->delete();

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}