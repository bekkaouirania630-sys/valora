<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffreService extends Model {
    use HasFactory;

    protected $fillable = ['prestataire_id','titre','description','status'];

    public function prestataire() {
        return $this->belongsTo(Prestataire::class);
    }

    public function demandes() {
        return $this->hasMany(DemandeService::class);
    }
}

