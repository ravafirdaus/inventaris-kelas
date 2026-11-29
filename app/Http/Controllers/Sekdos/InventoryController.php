<?php

namespace App\Http\Controllers\Sekdos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sekdos\StoreInventoryRequest;
use App\Http\Requests\Sekdos\UpdateInventoryRequest;
use App\Models\Inventory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inventory::query();

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $inventories = $query->orderBy('category')
            ->orderBy('item_code')
            ->paginate(15)
            ->withQueryString();

        return view('sekdos.inventories.index', compact('inventories'));
    }

    public function create(): View
    {
        return view('sekdos.inventories.create');
    }

    public function store(StoreInventoryRequest $request): RedirectResponse
    {
        Inventory::create($request->validated());

        return redirect()
            ->route('sekdos.inventories.index')
            ->with('success', 'Item inventaris berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory): View
    {
        return view('sekdos.inventories.edit', compact('inventory'));
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory): RedirectResponse
    {
        $inventory->update($request->validated());

        return redirect()
            ->route('sekdos.inventories.index')
            ->with('success', 'Item inventaris berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        // Cegah hapus jika item sedang dipinjam
        if ($inventory->status === 'borrowed') {
            return back()->withErrors([
                'inventory' => 'Item tidak bisa dihapus karena sedang dipinjam.',
            ]);
        }

        $inventory->delete();

        return redirect()
            ->route('sekdos.inventories.index')
            ->with('success', 'Item inventaris berhasil dihapus.');
    }
}
