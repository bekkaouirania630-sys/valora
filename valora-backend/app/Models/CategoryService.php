<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryService extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'slug'];

    public function prestataires()
    {
        return $this->belongsToMany(Prestataire::class, 'category_service_prestataire');
    }
}
