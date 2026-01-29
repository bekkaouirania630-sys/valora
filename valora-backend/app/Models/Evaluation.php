<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model {
    use HasFactory;

    protected $fillable = ['prestataire_id','client_id','note','commentaire', 'demande_service_id'];

    public function prestataire() {
        return $this->belongsTo(PrestataireProfile::class, 'prestataire_id');
    }

    public function demandeService() {
        return $this->belongsTo(DemandeService::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }
}

