<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;

class DriverController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('driver.view');
        $drivers = Driver::where('branch_id', Auth::user()->branch_id)
            ->orderBy('name')
            ->paginate(10);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        $this->authorize('driver.create');
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $this->authorize('driver.create');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['branch_id'] = Auth::user()->branch_id;
        $validated['is_active'] = (bool)($validated['is_active'] ?? true);
        Driver::create($validated);
        return redirect()->route('drivers.index')->with('success', 'Driver berhasil ditambahkan');
    }

    public function edit(Driver $driver)
    {
        $this->authorize('driver.edit');
        abort_unless($driver->branch_id === Auth::user()->branch_id, 403);
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $this->authorize('driver.edit');
        abort_unless($driver->branch_id === Auth::user()->branch_id, 403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = (bool)($validated['is_active'] ?? false);
        $driver->update($validated);
        return redirect()->route('drivers.index')->with('success', 'Driver berhasil diperbarui');
    }

    public function destroy(Driver $driver)
    {
        $this->authorize('driver.delete');
        abort_unless($driver->branch_id === Auth::user()->branch_id, 403);
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver berhasil dihapus');
    }
}


