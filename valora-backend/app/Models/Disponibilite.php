<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disponibilite extends Model
{
    protected $fillable = ['prestataire_id', 'date', 'start_time', 'end_time', 'status'];

    public function prestataire()
    {
        return $this->belongsTo(PrestataireProfile::class, 'prestataire_id');
    }
}
