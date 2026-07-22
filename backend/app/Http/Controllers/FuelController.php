<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class FuelController extends Controller
{
    public function index()
    {
        $logs     = FuelLog::with('vehicle')->latest('fill_date')->get();
        $vehicles = Vehicle::all();
        $stats = [
            'total_cost'   => $logs->sum('total_cost'),
            'total_liters' => $logs->sum('liters'),
            'avg_per_fill' => $logs->count() ? round($logs->avg('liters'), 1) : 0,
        ];
        return view('fuel.index', compact('logs', 'vehicles', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id'      => 'required|exists:vehicles,id',
            'liters'          => 'required|numeric|min:0.1',
            'price_per_liter' => 'required|numeric|min:0',
            'mileage_at_fill' => 'required|integer|min:0',
            'station'         => 'nullable|string',
            'fill_date'       => 'required|date',
        ]);

        $data['user_id']    = auth()->id();
        $data['total_cost'] = round($data['liters'] * $data['price_per_liter'], 2);

        FuelLog::create($data);

        // Recalculer la consommation moyenne du véhicule
        $vehicle = Vehicle::find($data['vehicle_id']);
        $avg = $vehicle->avg_consumption;
        if ($avg) $vehicle->update(['fuel_consumption' => $avg]);

        return back()->with('success', 'Plein enregistré. Consommation moyenne mise à jour.');
    }

    public function destroy(FuelLog $fuelLog)
    {
        $fuelLog->delete();
        return back()->with('success', 'Entrée supprimée.');
    }
}
