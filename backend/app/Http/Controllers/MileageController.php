<?php

namespace App\Http\Controllers;

use App\Models\MileageLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MileageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id'      => 'required|exists:vehicles,id',
            'mileage'         => 'required|integer|min:0',
            'reason'          => 'required|in:debut_mission,fin_mission,controle,autre',
            'blockchain_hash' => 'nullable|string',
        ]);

        $data['user_id']     = auth()->id();
        $data['recorded_at'] = now();

        MileageLog::create($data);

        // Mettre à jour le kilométrage du véhicule si supérieur
        $vehicle = Vehicle::find($data['vehicle_id']);
        if ($data['mileage'] > $vehicle->mileage) {
            $vehicle->update(['mileage' => $data['mileage']]);
        }

        return back()->with('success', 'Relevé kilométrique enregistré et horodaté.');
    }
}
