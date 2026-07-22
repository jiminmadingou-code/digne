<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleTransfer extends Model
{
    protected $fillable = [
        'vehicle_id', 'requested_by', 'buyer_name', 'buyer_email', 'price',
        'status', 'admin_approved_by', 'admin_approved_at', 'admin_signature',
        'buyer_signature', 'blockchain_tx_hash', 'notes',
    ];

    protected $casts = ['admin_approved_at' => 'datetime'];

    public function vehicle()      { return $this->belongsTo(Vehicle::class); }
    public function requestedBy()  { return $this->belongsTo(User::class, 'requested_by'); }
    public function approvedBy()   { return $this->belongsTo(User::class, 'admin_approved_by'); }

    public function isCompleted(): bool { return $this->status === 'completed'; }
    public function isPending(): bool   { return $this->status === 'pending'; }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'        => 'En attente admin',
            'admin_approved' => 'Approuvé — attente signature acheteur',
            'completed'      => 'Transfert finalisé',
            'rejected'       => 'Rejeté',
            default          => $this->status,
        };
    }
}
