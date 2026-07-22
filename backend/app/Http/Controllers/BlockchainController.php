<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\MileageLog;
use App\Models\Vehicle;

class BlockchainController extends Controller
{
    public function registre()
    {
        $vehicles     = Vehicle::whereNotNull('blockchain_hash')->latest()->get();
        $maintenances = Maintenance::whereNotNull('blockchain_hash')->with('vehicle')->latest()->get();
        $mileageLogs  = MileageLog::whereNotNull('blockchain_hash')->with('vehicle')->latest('recorded_at')->get();

        $stats = [
            'total_hashes'   => $vehicles->count() + $maintenances->count() + $mileageLogs->count(),
            'vehicles'       => $vehicles->count(),
            'maintenances'   => $maintenances->count(),
            'mileage_logs'   => $mileageLogs->count(),
        ];

        return view('blockchain.registre', compact('vehicles', 'maintenances', 'mileageLogs', 'stats'));
    }

    public function certifications()
    {
        $vehicles     = Vehicle::whereNotNull('blockchain_hash')->latest()->get();
        $maintenances = Maintenance::whereNotNull('blockchain_hash')->with('vehicle')->latest()->get();

        return view('blockchain.certifications', compact('vehicles', 'maintenances'));
    }
}
