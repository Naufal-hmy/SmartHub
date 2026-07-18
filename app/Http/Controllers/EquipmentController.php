<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        // Semua pengguna bisa melihat daftar peralatan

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
        return \Inertia\Inertia::render('Master/Index', [
            'equipments' => $equipments
        ]);
    }

    public function show(Equipment $equipment)
    {
        // Semua pengguna bisa melihat detail peralatan
        
        $history = $equipment->bookings()->with('user')->orderBy('created_at', 'desc')->get();
        return \Inertia\Inertia::render('Master/Show', [
            'equipment' => $equipment,
            'history' => $history
        ]);
    }

    public function create()
    {
        if (auth()->user()->role !== 'superadmin') abort(403);
        return \Inertia\Inertia::render('Master/Create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'superadmin') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:available,borrowed',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('equipments', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        Equipment::create($validated);
        return redirect()->route('equipments.index')->with('message', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment)
    {
        if (auth()->user()->role !== 'superadmin') abort(403);
        return \Inertia\Inertia::render('Master/Edit', [
            'equipment' => $equipment
        ]);
    }

    public function update(Request $request, Equipment $equipment)
    {
        if (auth()->user()->role !== 'superadmin') abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:available,borrowed',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('equipments', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        $equipment->update($validated);
        return redirect()->route('equipments.index')->with('message', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment)
    {
        if (auth()->user()->role !== 'superadmin') abort(403);
        $equipment->delete();
        return redirect()->route('equipments.index')->with('message', 'Equipment deleted successfully.');
    }
}
