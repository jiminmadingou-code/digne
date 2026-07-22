<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers  = User::where('role', 'chauffeur')->withCount('vehicles')->get();
        $vehicles = Vehicle::all();

        $stats = [
            'total'      => $drivers->count(),
            'en_mission' => Vehicle::where('status', 'en_mission')->whereNotNull('driver_name')->count(),
            'disponible' => $drivers->count() - Vehicle::where('status', 'en_mission')->whereNotNull('driver_name')->count(),
        ];

        return view('drivers.index', compact('drivers', 'vehicles', 'stats'));
    }

    public function assign(Request $request)
    {
        $data = $request->validate([
            'vehicle_id'  => 'required|exists:vehicles,id',
            'driver_name' => 'required|string|max:255',
            'status'      => 'required|in:disponible,en_mission,en_panne,maintenance',
        ]);

        Vehicle::find($data['vehicle_id'])->update([
            'driver_name' => $data['driver_name'],
            'status'      => $data['status'],
        ]);

        return back()->with('success', 'Chauffeur affecté avec succès.');
    }

    public function unassign(Vehicle $vehicle)
    {
        $vehicle->update(['driver_name' => null, 'status' => 'disponible']);
        return back()->with('success', 'Chauffeur désaffecté. Véhicule disponible.');
    }
}
