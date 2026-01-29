<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobHistory extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'prestataire_id', 'demande_service_id', 'completed_at'];

    public function client()
    {
        return $this->belongsTo(ClientProfile::class);
    }

    public function prestataire()
    {
        return $this->belongsTo(PrestataireProfile::class);
    }

    public function demandeService()
    {
        return $this->belongsTo(DemandeService::class);
    }
}
