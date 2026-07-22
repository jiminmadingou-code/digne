<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::all();
        $alerts   = $vehicles->filter(fn($v) => $v->isInsuranceExpiringSoon() || $v->isTechnicalControlExpiringSoon());
        $stats = [
            'total'       => $vehicles->count(),
            'disponible'  => $vehicles->where('status', 'disponible')->count(),
            'en_mission'  => $vehicles->where('status', 'en_mission')->count(),
            'en_panne'    => $vehicles->where('status', 'en_panne')->count(),
            'maintenance' => $vehicles->where('status', 'maintenance')->count(),
            'alerts'      => $alerts->count(),
            'blockchain'  => $vehicles->whereNotNull('blockchain_hash')->count(),
        ];
        return view('dashboard', compact('vehicles', 'stats', 'alerts'));
    }

    public function list()
    {
        $vehicles = Vehicle::latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vin'                      => 'required|string|unique:vehicles',
            'brand'                    => 'required|string',
            'model'                    => 'required|string',
            'year'                     => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'plate'                    => 'required|string',
            'mileage'                  => 'required|integer|min:0',
            'status'                   => 'required|in:disponible,en_mission,en_panne,maintenance',
            'driver_name'              => 'nullable|string',
            'fuel_consumption'         => 'nullable|numeric|min:0',
            'insurance_expiry'         => 'nullable|date',
            'technical_control_expiry' => 'nullable|date',
            'last_maintenance'         => 'nullable|date',
            'blockchain_hash'          => 'nullable|string',
        ]);

        Vehicle::create($data);
        return redirect()->route('vehicles.index')->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['maintenances', 'mileageLogs', 'documents', 'fuelLogs']);

        // Timeline fusionnée blockchain + backend
        $timeline = collect();

        // Enregistrement initial
        $timeline->push([
            'type'     => 'registration',
            'date'     => $vehicle->created_at,
            'label'    => 'Enregistrement du véhicule',
            'detail'   => 'VIN : ' . $vehicle->vin,
            'hash'     => $vehicle->blockchain_hash,
            'certified'=> (bool) $vehicle->blockchain_hash,
            'km'       => $vehicle->mileage,
            'color'    => '#9d50bb',
            'icon'     => '🚗',
        ]);

        foreach ($vehicle->maintenances as $m) {
            $timeline->push([
                'type'     => 'maintenance',
                'date'     => $m->service_date,
                'label'    => $m->type_label,
                'detail'   => $m->mechanic_name . ($m->parts_replaced ? ' — ' . $m->parts_replaced : ''),
                'hash'     => $m->blockchain_hash,
                'certified'=> (bool) $m->blockchain_hash,
                'km'       => $m->mileage_at_service,
                'color'    => '#f5c518',
                'icon'     => '🔧',
                'cost'     => $m->cost,
            ]);
        }

        foreach ($vehicle->mileageLogs as $ml) {
            $timeline->push([
                'type'     => 'mileage',
                'date'     => $ml->recorded_at,
                'label'    => $ml->reason_label,
                'detail'   => number_format($ml->mileage, 0, ',', ' ') . ' km enregistrés',
                'hash'     => $ml->blockchain_hash,
                'certified'=> (bool) $ml->blockchain_hash,
                'km'       => $ml->mileage,
                'color'    => '#00d4ff',
                'icon'     => '📍',
            ]);
        }

        foreach ($vehicle->documents as $doc) {
            $timeline->push([
                'type'     => 'document',
                'date'     => $doc->created_at,
                'label'    => $doc->type_label,
                'detail'   => $doc->name,
                'hash'     => $doc->file_hash,
                'certified'=> true,
                'km'       => null,
                'color'    => '#00e676',
                'icon'     => '📄',
            ]);
        }

        foreach ($vehicle->fuelLogs as $fl) {
            $timeline->push([
                'type'     => 'fuel',
                'date'     => $fl->fill_date,
                'label'    => 'Plein de carburant',
                'detail'   => $fl->liters . ' L — ' . number_format($fl->total_cost, 2, ',', ' ') . ' €' . ($fl->station ? ' @ ' . $fl->station : ''),
                'hash'     => null,
                'certified'=> false,
                'km'       => $fl->mileage_at_fill,
                'color'    => '#ff9800',
                'icon'     => '⛽',
            ]);
        }

        $timeline = $timeline->sortByDesc('date')->values();

        return view('vehicles.show', compact('vehicle', 'timeline'));
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'brand'                    => 'required|string',
            'model'                    => 'required|string',
            'year'                     => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'plate'                    => 'required|string',
            'mileage'                  => 'required|integer|min:0',
            'status'                   => 'required|in:disponible,en_mission,en_panne,maintenance',
            'driver_name'              => 'nullable|string',
            'fuel_consumption'         => 'nullable|numeric|min:0',
            'insurance_expiry'         => 'nullable|date',
            'technical_control_expiry' => 'nullable|date',
            'last_maintenance'         => 'nullable|date',
            'blockchain_hash'          => 'nullable|string',
        ]);

        $vehicle->update($data);
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Véhicule supprimé.');
    }
}
