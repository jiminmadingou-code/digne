<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'vehicle_id', 'user_id', 'type', 'description', 'mileage_at_service',
        'cost', 'mechanic_name', 'parts_replaced', 'blockchain_hash', 'service_date',
    ];

    protected $casts = ['service_date' => 'date'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'vidange'     => 'Vidange & Filtres',
            'freins'      => 'Freins',
            'pneus'       => 'Pneus',
            'revision'    => 'Revision Generale',
            'carrosserie' => 'Carrosserie',
            default       => ucfirst($this->type),
        };
    }
}
