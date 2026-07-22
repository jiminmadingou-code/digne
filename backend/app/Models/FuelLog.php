<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelLog extends Model
{
    protected $fillable = [
        'vehicle_id', 'user_id', 'liters', 'price_per_liter',
        'total_cost', 'mileage_at_fill', 'station', 'fill_date',
    ];

    protected $casts = ['fill_date' => 'date'];

    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function user()    { return $this->belongsTo(User::class); }
}
