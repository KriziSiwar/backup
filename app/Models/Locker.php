<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Locker extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'number',
        'location',
        'type',
        'status',
        'description',
    ];

    protected $casts = [
        'type' => 'string',
        'status' => 'string',
    ];

    /**
     * Relations
     */
    public function tyres()
    {
        return $this->hasMany(Tyre::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Accesseurs
     */
    public function getIsOccupiedAttribute()
    {
        return $this->status === 'occupe';
    }

    public function getIsAvailableAttribute()
    {
        return $this->status === 'disponible';
    }

    public function getIsUnderMaintenanceAttribute()
    {
        return $this->status === 'maintenance';
    }

    /**
     * Scopes
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible');
    }

    public function scopeOccupied($query)
    {
        return $query->where('status', 'occupe');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByNumber($query, $number)
    {
        return $query->where('number', 'like', '%' . $number . '%');
    }
}
