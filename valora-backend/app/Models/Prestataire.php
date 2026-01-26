<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestataire extends Model {
    use HasFactory;

    protected $fillable = ['user_id','description','competences','anciennete'];

    protected $casts = [
        'competences' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function categories() {
        return $this->belongsToMany(CategoryService::class, 'category_service_prestataire');
    }

    public function badges() {
        return $this->belongsToMany(Badge::class, 'badge_prestataire'); // Assuming pivot exists or will be created? Wait, requirement said N-N badges. 
    }

    public function offres() {
        return $this->hasMany(OffreService::class);
    }

    public function evaluations() {
        return $this->hasMany(Evaluation::class);
    }

    public function disponibilites() {
        return $this->hasMany(Disponibilite::class);
    }
}

