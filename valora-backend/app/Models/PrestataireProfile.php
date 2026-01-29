<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestataireProfile extends Model {
    use HasFactory;

    protected $table = 'prestataires'; // Force table name since model is PrestataireProfile

    protected $fillable = ['user_id','description','competences','anciennete', 'average_rating'];

    protected $casts = [
        'competences' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function categories() {
        return $this->belongsToMany(CategoryService::class, 'category_service_prestataire', 'prestataire_id', 'category_service_id');
    }

    public function badges() {
        return $this->belongsToMany(Badge::class, 'badge_prestataire', 'prestataire_id', 'badge_id');
    }

    public function offres() {
        return $this->hasMany(OffreService::class, 'prestataire_id');
    }

    public function evaluations() {
        return $this->hasMany(Evaluation::class, 'prestataire_id');
    }

    public function disponibilites() {
        return $this->hasMany(Disponibilite::class, 'prestataire_id');
    }
}

