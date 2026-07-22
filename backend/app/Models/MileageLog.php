<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MileageLog extends Model
{
    protected $fillable = [
        'vehicle_id', 'user_id', 'mileage', 'reason', 'blockchain_hash', 'recorded_at',
    ];

    protected $casts = ['recorded_at' => 'datetime'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getReasonLabelAttribute(): string
    {
        return match($this->reason) {
            'debut_mission' => 'Debut de mission',
            'fin_mission'   => 'Fin de mission',
            'controle'      => 'Controle',
            default         => ucfirst($this->reason),
        };
    }
}
