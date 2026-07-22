<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\MileageLog;
use App\Models\Vehicle;

class AuditController extends Controller
{
    // Page publique — pas besoin d'être connecté
    public function show(string $vin)
    {
        $vehicle = Vehicle::where('vin', $vin)
            ->with(['maintenances', 'mileageLogs', 'documents'])
            ->firstOrFail();

        // Timeline fusionnée : maintenances certifiées + relevés km certifiés
        $timeline = collect();

        foreach ($vehicle->maintenances as $m) {
            $timeline->push([
                'type'     => 'maintenance',
                'date'     => $m->service_date,
                'label'    => $m->type_label,
                'detail'   => $m->mechanic_name . ($m->parts_replaced ? ' — ' . $m->parts_replaced : ''),
                'hash'     => $m->blockchain_hash,
                'certified'=> (bool) $m->blockchain_hash,
                'km'       => $m->mileage_at_service,
            ]);
        }

        foreach ($vehicle->mileageLogs as $ml) {
            $timeline->push([
                'type'     => 'mileage',
                'date'     => $ml->recorded_at,
                'label'    => $ml->reason_label,
                'detail'   => number_format($ml->mileage, 0, ',', ' ') . ' km',
                'hash'     => $ml->blockchain_hash,
                'certified'=> (bool) $ml->blockchain_hash,
                'km'       => $ml->mileage,
            ]);
        }

        $timeline = $timeline->sortByDesc('date')->values();

        return view('audit.show', compact('vehicle', 'timeline'));
    }

    public function search()
    {
        return view('audit.search');
    }
}
