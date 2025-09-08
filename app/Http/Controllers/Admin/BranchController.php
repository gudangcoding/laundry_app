<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('branch.view');
        $branches = Branch::orderBy('name')->paginate(10);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $this->authorize('branch.create');
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $this->authorize('branch.create');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:branches,code',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = (bool)($validated['is_active'] ?? true);
        Branch::create($validated);
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil ditambahkan');
    }

    public function edit(Branch $branch)
    {
        $this->authorize('branch.edit');
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $this->authorize('branch.edit');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:branches,code,' . $branch->id,
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = (bool)($validated['is_active'] ?? false);
        $branch->update($validated);
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil diperbarui');
    }

    public function destroy(Branch $branch)
    {
        $this->authorize('branch.delete');
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil dihapus');
    }
}


