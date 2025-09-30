<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'chassis_number',
        'registration_number',
        'brand',
        'model',
        'class',
        'owner_first_name',
        'owner_last_name',
        'owner_phone',
        'owner_email',
        'status',
    ];

    protected $casts = [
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
    public function getFullOwnerNameAttribute()
    {
        return $this->owner_first_name . ' ' . $this->owner_last_name;
    }

    public function getFullVehicleNameAttribute()
    {
        return $this->brand . ' ' . $this->model . ' (' . $this->class . ')';
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByChassis($query, $chassis)
    {
        return $query->where('chassis_number', 'like', '%' . $chassis . '%');
    }

    public function scopeByRegistration($query, $registration)
    {
        return $query->where('registration_number', 'like', '%' . $registration . '%');
    }

    public function scopeByOwner($query, $owner)
    {
        return $query->where(function($q) use ($owner) {
            $q->where('owner_first_name', 'like', '%' . $owner . '%')
              ->orWhere('owner_last_name', 'like', '%' . $owner . '%');
        });
    }
}
