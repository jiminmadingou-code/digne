<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleTransfer;
use Illuminate\Http\Request;

class VehicleTransferController extends Controller
{
    public function index()
    {
        $transfers = VehicleTransfer::with(['vehicle', 'requestedBy', 'approvedBy'])->latest()->get();
        return view('transfers.index', compact('transfers'));
    }

    public function create(Vehicle $vehicle)
    {
        return view('transfers.create', compact('vehicle'));
    }

    public function store(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'buyer_name'  => 'required|string|max:255',
            'buyer_email' => 'required|email',
            'price'       => 'nullable|numeric|min:0',
            'notes'       => 'nullable|string',
        ]);

        VehicleTransfer::create([
            ...$data,
            'vehicle_id'   => $vehicle->id,
            'requested_by' => auth()->id(),
            'status'       => 'pending',
        ]);

        return redirect()->route('transfers.index')->with('success', 'Demande de transfert créée. En attente de validation admin.');
    }

    // Étape 1 : admin approuve + signe avec son wallet
    public function adminApprove(Request $request, VehicleTransfer $transfer)
    {
        $request->validate(['admin_signature' => 'required|string']);

        if (auth()->user()->role !== 'super_admin') abort(403);
        if ($transfer->status !== 'pending') abort(422, 'Statut invalide.');

        $transfer->update([
            'status'           => 'admin_approved',
            'admin_approved_by'=> auth()->id(),
            'admin_approved_at'=> now(),
            'admin_signature'  => $request->admin_signature,
        ]);

        return back()->with('success', 'Transfert approuvé par l\'admin. En attente de la signature acheteur.');
    }

    // Étape 2 : acheteur (public) signe avec son wallet pour finaliser
    public function buyerSign(Request $request, VehicleTransfer $transfer)
    {
        $request->validate([
            'buyer_signature'    => 'required|string',
            'blockchain_tx_hash' => 'nullable|string',
        ]);

        if ($transfer->status !== 'admin_approved') abort(422, 'En attente d\'approbation admin.');

        $transfer->update([
            'status'             => 'completed',
            'buyer_signature'    => $request->buyer_signature,
            'blockchain_tx_hash' => $request->blockchain_tx_hash,
        ]);

        // Marquer le véhicule comme disponible (nouveau propriétaire)
        $transfer->vehicle->update(['driver_name' => null, 'status' => 'disponible']);

        return back()->with('success', 'Transfert finalisé ! Double signature enregistrée on-chain.');
    }

    public function reject(VehicleTransfer $transfer)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);
        $transfer->update(['status' => 'rejected']);
        return back()->with('success', 'Transfert rejeté.');
    }

    // Page publique pour l'acheteur (pas besoin d'être connecté)
    public function publicSign(string $token)
    {
        $transfer = VehicleTransfer::where('id', $token)
            ->with('vehicle')
            ->firstOrFail();
        return view('transfers.public-sign', compact('transfer'));
    }
}
