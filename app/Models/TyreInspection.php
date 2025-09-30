<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TyreInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'tyre_id',
        'user_id',
        'photo_path',
        'ai_analysis',
        'predictions',
        'wear_percentage',
        'condition_score',
        'km_remaining',
        'status',
        'notes',
        'inspection_date'
    ];

    protected $casts = [
        'ai_analysis' => 'array',
        'predictions' => 'array',
        'inspection_date' => 'datetime',
        'wear_percentage' => 'integer',
        'condition_score' => 'integer',
        'km_remaining' => 'integer'
    ];

    /**
     * Relation avec le pneu
     */
    public function tyre(): BelongsTo
    {
        return $this->belongsTo(Tyre::class);
    }

    /**
     * Relation avec l'utilisateur qui a fait l'inspection
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtenir l'URL complète de la photo
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : '';
    }

    /**
     * Obtenir le label du statut
     */
    public function getStatusLabelAttribute(): string
    {
        switch($this->status) {
            case 'replace_immediately':
                return 'Remplacer immédiatement';
            case 'replace_soon':
                return 'Remplacer bientôt';
            case 'monitor_closely':
                return 'Surveiller de près';
            case 'rotation_recommended':
                return 'Rotation recommandée';
            case 'good_condition':
                return 'Bon état';
            default:
                return 'État inconnu';
        }
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatusColorAttribute(): string
    {
        switch($this->status) {
            case 'replace_immediately':
                return 'danger';
            case 'replace_soon':
                return 'warning';
            case 'monitor_closely':
                return 'info';
            case 'rotation_recommended':
                return 'primary';
            case 'good_condition':
                return 'success';
            default:
                return 'secondary';
        }
    }

    /**
     * Scope pour les inspections récentes
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('inspection_date', '>=', now()->subDays($days));
    }

    /**
     * Scope pour un statut spécifique
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
