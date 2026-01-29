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
}
