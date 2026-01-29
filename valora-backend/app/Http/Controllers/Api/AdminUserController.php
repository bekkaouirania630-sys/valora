<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    // List all users with filtering
    public function index()
    {
        return response()->json(User::with(['client', 'prestataire'])->paginate(20));
    }

    public function show($id)
    {
        $user = User::with(['client', 'prestataire'])->findOrFail($id);
        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Prevent deleting self? Handled by middleware mostly, but good check
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Impossible de se supprimer soi-même.'], 403);
        }
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé.']);
    }
}
