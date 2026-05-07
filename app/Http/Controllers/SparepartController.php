<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SparepartController extends Controller
{
    public static function middleware(): array
    {
        return [
        new Middleware('permission:create sparepart', only:['create', 'store']),
        new Middleware('permission:update stok', only:['edit', 'update']),
        new Middleware('permission:delete sparepart', only:['destroy']),
        ];
    }
    
    public function index()
    {
        $sparepart = Sparepart::latest()->get();
        return view('spareparts.index', compact('sparepart'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('spareparts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'merk'  => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',

        ]);
        Sparepart::create($validated);

        return redirect()->route('spareparts.index')
                        ->with('status', 'Sparepart Berhasil ditambahkan');
    }

    public function edit(Sparepart $sparepart)
    {
        if (Auth::user()->hasRole('Staff')){
            return view('spareparts.edit-stok', compact('sparepart'));
        }
        return view('spareparts.edit', compact('sparepart'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sparepart $sparepart)
    {
        if (Auth::user()->hasRole('Staff')) {
            $validated = $request->validate([
                'stock' => 'required|numeric|min:0',
            ]);
            $sparepart->update($validated);
            return redirect()->route('spareparts.index')
                            ->with('status', 'Stok Sparepart Berhasil diperbarui!');
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'merk'  => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')
                        ->with('status', 'Sparepart Berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();
        return redirect()->route('spareparts.index')
                        ->with('status', 'Sparepart Berhasil dihapus');
    }
}
