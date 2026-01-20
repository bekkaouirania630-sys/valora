<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model {
    use HasFactory;

    protected $fillable = ['prestataire_id','nom','description'];

    public function prestataire() {
        return $this->belongsTo(Prestataire::class);
    }
}
