<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrestataireProfile;
use Illuminate\Support\Facades\Auth;

class PrestataireProfileController extends Controller
{
    public function index()
    {
        $prestataires = PrestataireProfile::with('user')->get();
        return response()->json($prestataires);
    }

    public function store(Request $request)
    {
        $request->validate([
            'description'=> 'nullable|string',
            'experience'=> 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:category_services,id',
        ]);

        $profile = PrestataireProfile::create([
            'user_id'=> Auth::id(),
            'description'=> $request->description,
            'experience'=> $request->experience,
        ]);

        if ($request->has('categories')) {
            $profile->categories()->sync($request->categories);
        }

        return response()->json($profile->load('categories'),201);
    }

    public function show($id)
    {
        $profile = PrestataireProfile::with('user', 'categories', 'badges')->findOrFail($id);
        return response()->json($profile);
    }

    public function update(Request $request, $id)
    {
        $profile = PrestataireProfile::findOrFail($id);
        
        $request->validate([
             'categories' => 'nullable|array',
             'categories.*' => 'exists:category_services,id',
        ]);

        $profile->update($request->only('description','experience'));

        if ($request->has('categories')) {
            $profile->categories()->sync($request->categories);
        }
        
        return response()->json($profile->load('categories'));
    }

    public function destroy($id)
    {
        $profile = PrestataireProfile::findOrFail($id);
        $profile->delete();
        return response()->json(['message'=>'Profil prestataire supprimé.']);
    }
}
