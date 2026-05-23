<?php

namespace App\Http\Controllers;

use App\Models\FgChildPart;
use Illuminate\Http\Request;

class FgChildPartController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $data = FgChildPart::when($search, function ($query) use ($search) {
                $query->where('fg_part', 'like', "%$search%")
                    ->orWhere('fg_name', 'like', "%$search%")
                    ->orWhere('child_part', 'like', "%$search%")
                    ->orWhere('child_name', 'like', "%$search%");
            })
            ->orderBy('fg_part', 'asc')
            ->paginate(10);

        return view('fg_childpart.index', compact('data', 'search'));
    }

    public function create()
    {
        return view('fg_childpart.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fg_part' => 'required',
            'child_part' => 'required',
            'qty_per_fg' => 'required|integer',
            'stock_child' => 'required|integer',
            'minimum_stock' => 'required|integer',
        ]);

        $status = $request->stock_child <= $request->minimum_stock ? 'LOW STOCK' : 'OK';

        FgChildPart::create([
            'fg_part' => $request->fg_part,
            'fg_name' => $request->fg_name,
            'child_part' => $request->child_part,
            'child_name' => $request->child_name,
            'qty_per_fg' => $request->qty_per_fg,
            'stock_child' => $request->stock_child,
            'minimum_stock' => $request->minimum_stock,
            'status' => $status,
        ]);

        return redirect()->route('fg-childpart.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $row = FgChildPart::findOrFail($id);

        return view('fg_childpart.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = FgChildPart::findOrFail($id);

        $status = $request->stock_child <= $request->minimum_stock ? 'LOW STOCK' : 'OK';

        $row->update([
            'fg_part' => $request->fg_part,
            'fg_name' => $request->fg_name,
            'child_part' => $request->child_part,
            'child_name' => $request->child_name,
            'qty_per_fg' => $request->qty_per_fg,
            'stock_child' => $request->stock_child,
            'minimum_stock' => $request->minimum_stock,
            'status' => $status,
        ]);

        return redirect()->route('fg-childpart.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        FgChildPart::findOrFail($id)->delete();

        return redirect()->route('fg-childpart.index')
            ->with('success', 'Data berhasil dihapus');
    }
}