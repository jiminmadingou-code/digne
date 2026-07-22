<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vin', 'model', 'brand', 'year', 'mileage', 'status',
        'driver_name', 'blockchain_hash', 'fuel_consumption',
        'insurance_expiry', 'technical_control_expiry', 'last_maintenance', 'plate',
    ];

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class)->latest('service_date');
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class)->latest('fill_date');
    }

    public function documents()
    {
        return $this->hasMany(Document::class)->latest();
    }

    public function mileageLogs()
    {
        return $this->hasMany(MileageLog::class)->latest('recorded_at');
    }

    public function transfers()
    {
        return $this->hasMany(\App\Models\VehicleTransfer::class)->latest();
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'disponible'  => 'green',
            'en_mission'  => 'cyan',
            'en_panne'    => 'red',
            'maintenance' => 'yellow',
            default       => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'disponible'  => 'Disponible',
            'en_mission'  => 'En Mission',
            'en_panne'    => 'En Panne',
            'maintenance' => 'Maintenance',
            default       => $this->status,
        };
    }

    public function isInsuranceExpiringSoon(): bool
    {
        return $this->insurance_expiry && now()->diffInDays($this->insurance_expiry, false) <= 30;
    }

    public function isTechnicalControlExpiringSoon(): bool
    {
        return $this->technical_control_expiry && now()->diffInDays($this->technical_control_expiry, false) <= 30;
    }

    public function getAvgConsumptionAttribute(): ?float
    {
        $logs = $this->fuelLogs()->orderBy('mileage_at_fill')->get();
        if ($logs->count() < 2) {
            return $this->fuel_consumption ?: null;
        }
        $totalLiters   = $logs->sum('liters');
        $totalDistance = $logs->last()->mileage_at_fill - $logs->first()->mileage_at_fill;
        return $totalDistance > 0 ? round($totalLiters / $totalDistance * 100, 2) : null;
    }
}
