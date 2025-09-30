<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tyre extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vehicle_id',
        'locker_id',
        'equipment_type',
        'front_tyres_dimension',
        'rear_tyres_dimension',
        'wheels_type',
        'front_dr_int',
        'front_dr_ext',
        'front_g_int',
        'front_g_ext',
        'rear_dr_int',
        'rear_dr_ext',
        'rear_g_int',
        'rear_g_ext',
        'qr_code',
        'status',
        'stored_at',
        'removed_at',
    ];

    protected $casts = [
        'stored_at' => 'datetime',
        'removed_at' => 'datetime',
        'status' => 'string',
    ];

    /**
     * Relations
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function locker()
    {
        return $this->belongsTo(Locker::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Accesseurs
     */
    public function getAverageWearAttribute()
    {
        $wearValues = [
            $this->front_dr_int,
            $this->front_dr_ext,
            $this->front_g_int,
            $this->front_g_ext,
            $this->rear_dr_int,
            $this->rear_dr_ext,
            $this->rear_g_int,
            $this->rear_g_ext,
        ];
        
        return round(array_sum($wearValues) / count($wearValues), 1);
    }

    public function getWearStatusAttribute()
    {
        $avgWear = $this->average_wear;
        
        if ($avgWear >= 7) return 'excellent';
        if ($avgWear >= 5) return 'bon';
        if ($avgWear >= 3) return 'moyen';
        return 'usé';
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByEquipmentType($query, $type)
    {
        return $query->where('equipment_type', $type);
    }

    public function scopeByWheelsType($query, $type)
    {
        return $query->where('wheels_type', $type);
    }

    public function scopeInStock($query)
    {
        return $query->where('status', 'en_stock');
    }

    public function scopeDestocked($query)
    {
        return $query->where('status', 'destocke');
    }
}
