<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model {
    use HasFactory;

    protected $fillable = ['nom','description','image'];

    public function prestataires() {
        return $this->belongsToMany(PrestataireProfile::class, 'badge_prestataire', 'badge_id', 'prestataire_id');
    }
}
