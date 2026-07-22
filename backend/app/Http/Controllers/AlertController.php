<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;

class AlertController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['fuelLogs', 'maintenances'])->get();
        $alerts   = [];

        foreach ($vehicles as $v) {

            // Assurance
            if ($v->insurance_expiry) {
                $days = now()->diffInDays($v->insurance_expiry, false);
                if ($days <= 30) {
                    $alerts[] = [
                        'type'    => 'assurance',
                        'level'   => $days < 0 ? 'critical' : 'warning',
                        'vehicle' => $v,
                        'message' => $days < 0
                            ? 'Assurance expirée depuis ' . abs($days) . ' jour(s)'
                            : 'Assurance expire dans ' . $days . ' jour(s)',
                        'date'    => $v->insurance_expiry,
                        'days'    => $days,
                        'icon'    => '🛡️',
                    ];
                }
            }

            // Contrôle technique
            if ($v->technical_control_expiry) {
                $days = now()->diffInDays($v->technical_control_expiry, false);
                if ($days <= 30) {
                    $alerts[] = [
                        'type'    => 'controle',
                        'level'   => $days < 0 ? 'critical' : 'warning',
                        'vehicle' => $v,
                        'message' => $days < 0
                            ? 'Contrôle technique expiré depuis ' . abs($days) . ' jour(s)'
                            : 'Contrôle technique expire dans ' . $days . ' jour(s)',
                        'date'    => $v->technical_control_expiry,
                        'days'    => $days,
                        'icon'    => '🔍',
                    ];
                }
            }

            // Maintenance (180 jours sans intervention)
            if ($v->last_maintenance) {
                $daysSince = now()->diffInDays($v->last_maintenance, false) * -1;
                if ($daysSince >= 180) {
                    $alerts[] = [
                        'type'    => 'maintenance',
                        'level'   => 'warning',
                        'vehicle' => $v,
                        'message' => 'Aucune maintenance depuis ' . $daysSince . ' jours',
                        'date'    => $v->last_maintenance,
                        'days'    => -$daysSince,
                        'icon'    => '🔧',
                    ];
                }
            }

            // Vidange par kilométrage (tous les 15 000 km)
            $lastMaintenance = $v->maintenances
                ->whereIn('type', ['vidange', 'revision'])
                ->sortByDesc('mileage_at_service')
                ->first();

            $kmSinceLastOilChange = $lastMaintenance
                ? ($v->mileage - $lastMaintenance->mileage_at_service)
                : null;

            if ($kmSinceLastOilChange !== null && $kmSinceLastOilChange >= 13000) {
                $alerts[] = [
                    'type'    => 'vidange_km',
                    'level'   => $kmSinceLastOilChange >= 15000 ? 'critical' : 'warning',
                    'vehicle' => $v,
                    'message' => $kmSinceLastOilChange >= 15000
                        ? 'Vidange dépassée de ' . number_format($kmSinceLastOilChange - 15000, 0, ',', ' ') . ' km'
                        : 'Vidange dans ' . number_format(15000 - $kmSinceLastOilChange, 0, ',', ' ') . ' km',
                    'date'    => null,
                    'days'    => $kmSinceLastOilChange >= 15000 ? -1 : 0,
                    'km'      => $kmSinceLastOilChange,
                    'icon'    => '🛢️',
                ];
            }

            // Alerte si aucune maintenance enregistrée et kilométrage > 15 000
            if (!$lastMaintenance && $v->mileage > 15000) {
                $alerts[] = [
                    'type'    => 'vidange_km',
                    'level'   => 'warning',
                    'vehicle' => $v,
                    'message' => 'Aucune vidange enregistrée — ' . number_format($v->mileage, 0, ',', ' ') . ' km au compteur',
                    'date'    => null,
                    'days'    => 0,
                    'icon'    => '🛢️',
                ];
            }
        }

        usort($alerts, fn($a, $b) => $a['days'] <=> $b['days']);

        $stats = [
            'critical'    => count(array_filter($alerts, fn($a) => $a['level'] === 'critical')),
            'warning'     => count(array_filter($alerts, fn($a) => $a['level'] === 'warning')),
            'total'       => count($alerts),
            'assurance'   => count(array_filter($alerts, fn($a) => $a['type'] === 'assurance')),
            'controle'    => count(array_filter($alerts, fn($a) => $a['type'] === 'controle')),
            'maintenance' => count(array_filter($alerts, fn($a) => $a['type'] === 'maintenance')),
            'vidange'     => count(array_filter($alerts, fn($a) => $a['type'] === 'vidange_km')),
        ];

        return view('alerts.index', compact('alerts', 'stats'));
    }
}
