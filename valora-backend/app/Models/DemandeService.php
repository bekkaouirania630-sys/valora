<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeService extends Model {
    use HasFactory;

    protected $fillable = ['client_id','offre_service_id','status'];

    public function client() {
        return $this->belongsTo(ClientProfile::class, 'client_id');
    }

    public function offreService() {
        return $this->belongsTo(OffreService::class, 'offre_service_id');
    }
}

