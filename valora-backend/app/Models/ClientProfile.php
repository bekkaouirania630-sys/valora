<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProfile extends Model {
    use HasFactory;

    protected $table = 'clients'; // Explicitly set table since model name doesn't match 'clients' automatically (ClientProfile -> client_profiles)

    protected $fillable = ['user_id','type_client'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function demandes() {
        return $this->hasMany(DemandeService::class);
    }
}
