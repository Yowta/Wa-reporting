<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branches = Branch::latest()->get();

        return view('branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('branches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_cabang' => 'required',
            'alamat' => 'required',
        ]);

        Branch::create([
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('branches.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branch $branch)
    {
        return view(
            'branches.edit',
            compact('branch')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Branch $branch
    ) {
        $request->validate([
            'nama_cabang' => 'required',
            'alamat' => 'required',
        ]);

        $branch->update([
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('branches.index')
            ->with(
                'success',
                'Cabang berhasil diperbarui'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()
            ->route('branches.index')
            ->with(
                'success',
                'Cabang berhasil dihapus'
            );
    }
}
