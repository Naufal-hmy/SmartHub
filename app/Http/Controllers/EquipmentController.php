<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized. Hanya Admin yang dapat mengakses halaman ini.');
        }

        // Auto-sync status: Pastikan status sinkron dengan data check-in nyata
        $equipments_list = Equipment::all();
        foreach ($equipments_list as $eq) {
            $hasActive = \App\Models\Booking::where('equipment_id', $eq->id)
                ->whereNotNull('checked_in_at')
                ->whereNull('checked_out_at')
                ->exists();
            $eq->update(['status' => $hasActive ? 'borrowed' : 'available']);
        }

        $equipments = Equipment::all();
        return view('equipments.index', compact('equipments'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('equipments.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:available,borrowed'
        ]);

        Equipment::create($validated);
        return redirect()->route('equipments.index')->with('success', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:available,borrowed'
        ]);

        $equipment->update($validated);
        return redirect()->route('equipments.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $equipment->delete();
        return redirect()->route('equipments.index')->with('success', 'Equipment deleted successfully.');
    }
}
