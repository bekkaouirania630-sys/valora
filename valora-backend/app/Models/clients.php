<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clients extends Model {
    use HasFactory;

    protected $fillable = ['user_id','type_client'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function demandes() {
        return $this->hasMany(DemandeService::class);
    }
}
