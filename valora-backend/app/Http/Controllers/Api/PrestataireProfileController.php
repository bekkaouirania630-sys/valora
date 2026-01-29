<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrestataireProfile;
use Illuminate\Support\Facades\Auth;

class PrestataireProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = PrestataireProfile::with('user', 'categories', 'badges', 'disponibilites');

        if ($request->has('category_id')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('category_services.id', $request->category_id);
            });
        }

        if ($request->has('badge_id')) {
            $query->whereHas('badges', function($q) use ($request) {
                $q->where('badges.id', $request->badge_id);
            });
        }

        // Available date filter (checking disponibilites) - simple exact date match or range
        if ($request->has('available_date')) {
             $query->whereHas('disponibilites', function($q) use ($request) {
                 $q->where('date', $request->available_date)
                   ->where('status', 'disponible');
             });
        }

        $prestataires = $query->get();
        return response()->json($prestataires);
    }

    public function store(Request $request)
    {
        $request->validate([
            'description'=> 'nullable|string',
            'experience'=> 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:category_services,id',
            'badges' => 'nullable|array',
            'badges.*' => 'exists:badges,id',
        ]);

        $profile = PrestataireProfile::create([
            'user_id'=> Auth::id(),
            'description'=> $request->description,
            'experience'=> $request->experience,
        ]);

        if ($request->has('categories')) {
            $profile->categories()->sync($request->categories);
        }

        if ($request->has('badges')) {
            $profile->badges()->sync($request->badges);
        }

        return response()->json($profile->load('categories', 'badges'), 201);
    }

    public function getCategories($id)
    {
        $profile = PrestataireProfile::with('categories')->findOrFail($id);
        return response()->json($profile->categories);
    }

    public function updateCategories(Request $request, $id)
    {
        $profile = PrestataireProfile::findOrFail($id);

        if ($profile->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'exists:category_services,id',
        ]);

        $profile->categories()->sync($request->categories);

        return response()->json([
            'message' => 'Catégories mises à jour.',
            'categories' => $profile->categories
        ]);
    }

    public function show($id)
    {
        $profile = PrestataireProfile::with('user', 'categories', 'badges', 'disponibilites')->findOrFail($id);
        return response()->json($profile);
    }

    public function update(Request $request, $id)
    {
        $profile = PrestataireProfile::findOrFail($id);
        
        $request->validate([
             'categories' => 'nullable|array',
             'categories.*' => 'exists:category_services,id',
             'badges' => 'nullable|array',
             'badges.*' => 'exists:badges,id',
        ]);

        $profile->update($request->only('description','experience'));

        if ($request->has('categories')) {
            $profile->categories()->sync($request->categories);
        }
        
        if ($request->has('badges')) {
            $profile->badges()->sync($request->badges);
        }
        
        return response()->json($profile->load('categories', 'badges'));
    }

    public function destroy($id)
    {
        $profile = PrestataireProfile::findOrFail($id);
        $profile->delete();
        return response()->json(['message'=>'Profil prestataire supprimé.']);
    }
}
