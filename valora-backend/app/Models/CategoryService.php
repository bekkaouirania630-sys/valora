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
        return $this->belongsToMany(PrestataireProfile::class, 'category_service_prestataire', 'category_service_id', 'prestataire_id');
    }
}
