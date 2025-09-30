<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockMovement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_id',
        'tyre_id',
        'locker_id',
        'user_id',
        'type',
        'status',
        'movement_date',
        'notes',
        'qr_code',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'type' => 'string',
        'status' => 'string',
    ];

    /**
     * Relations
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function tyre()
    {
        return $this->belongsTo(Tyre::class);
    }

    public function locker()
    {
        return $this->belongsTo(Locker::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accesseurs
     */
    public function getIsEntryAttribute()
    {
        return $this->type === 'entree';
    }

    public function getIsExitAttribute()
    {
        return $this->type === 'sortie';
    }

    public function getTypeLabelAttribute()
    {
        return $this->type === 'entree' ? 'Entrée' : 'Sortie';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'en_stock' => 'En Stock',
            'destocke' => 'Destocké',
            'archive' => 'Archivé'
        ];
        
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Scopes
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('movement_date', [$startDate, $endDate]);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    public function scopeEntries($query)
    {
        return $query->where('type', 'entree');
    }

    public function scopeExits($query)
    {
        return $query->where('type', 'sortie');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('movement_date', '>=', now()->subDays($days));
    }
}
