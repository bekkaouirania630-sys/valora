<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DemandeService;
use App\Models\Evaluation;
use App\Models\CategoryService;

class AdminController extends Controller
{
    // Statistiques globales
    public function index()
    {
        return response()->json([
            'users_count' => User::count(),
            'services_completed_count' => DemandeService::where('status', 'terminée')->count(),
            'evaluations_count' => Evaluation::count(),
            'categories_count' => CategoryService::count(),
        ]);
    }

    // Gestion des utilisateurs
    public function users()
    {
        return response()->json(User::with(['client', 'prestataire'])->paginate(20));
    }

    // Gestion des catégories
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:category_services,name',
            'description' => 'nullable|string',
            'slug' => 'required|string|unique:category_services,slug',
        ]);

        $category = CategoryService::create($validated);
        return response()->json($category, 201);
    }
    
    // (Optional) Add methods to block users or delete content if needed
}
