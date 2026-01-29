<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];

    public function prestataire() {
        return $this->hasOne(PrestataireProfile::class);
    }

    public function client() {
        return $this->hasOne(ClientProfile::class);
    }
}
