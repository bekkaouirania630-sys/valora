<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffreService extends Model {
    use HasFactory;

    protected $fillable = ['prestataire_id','titre','description','status', 'category_id'];

    public function prestataire() {
        return $this->belongsTo(PrestataireProfile::class, 'prestataire_id');
    }

    public function category() {
        return $this->belongsTo(CategoryService::class, 'category_id');
    }

    public function demandes() {
        return $this->hasMany(DemandeService::class);
    }
}

