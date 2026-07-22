<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    protected $fillable = [
        'vehicle_id', 'user_id', 'type', 'name',
        'file_path', 'file_hash', 'file_size', 'expiry_date',
    ];

    protected $casts = ['expiry_date' => 'date'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifyIntegrity(): bool
    {
        if (!Storage::disk('private')->exists($this->file_path)) {
            return false;
        }
        return hash_file('sha256', Storage::disk('private')->path($this->file_path)) === $this->file_hash;
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'carte_grise'        => 'Carte Grise',
            'assurance'          => 'Assurance',
            'facture'            => 'Facture',
            'controle_technique' => 'Controle Technique',
            default              => ucfirst($this->type),
        };
    }

    public function isExpiringSoon(): bool
    {
        return $this->expiry_date && now()->diffInDays($this->expiry_date, false) <= 30;
    }
}
