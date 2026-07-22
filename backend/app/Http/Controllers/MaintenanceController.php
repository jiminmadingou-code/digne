<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('vehicle')->latest()->get();
        return view('maintenances.index', compact('maintenances'));
    }

    public function create(Request $request)
    {
        $vehicles = Vehicle::orderBy('brand')->get();
        $selected = $request->vehicle_id;
        return view('maintenances.create', compact('vehicles', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id'       => 'required|exists:vehicles,id',
            'type'             => 'required|string',
            'description'      => 'required|string',
            'mileage_at_service' => 'required|integer|min:0',
            'cost'             => 'required|numeric|min:0',
            'mechanic_name'    => 'required|string',
            'parts_replaced'   => 'nullable|string',
            'blockchain_hash'  => 'nullable|string',
            'service_date'     => 'required|date',
        ]);

        $data['user_id'] = auth()->id();
        Maintenance::create($data);

        // Mettre à jour la date de dernière maintenance du véhicule
        Vehicle::find($data['vehicle_id'])->update(['last_maintenance' => $data['service_date']]);

        return redirect()->route('maintenances.index')->with('success', 'Intervention enregistrée avec succès.');
    }

    public function show(Maintenance $maintenance)
    {
        return view('maintenances.show', compact('maintenance'));
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return back()->with('success', 'Intervention supprimée.');
    }
}
