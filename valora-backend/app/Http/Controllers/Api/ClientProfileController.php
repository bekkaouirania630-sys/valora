<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClientProfile;
use Illuminate\Support\Facades\Auth;

class ClientProfileController extends Controller
{
    // Liste des profils clients (admin ou filtrage selon besoin)
    public function index()
    {
        $this->authorize('viewAny', ClientProfile::class);
        $clients = ClientProfile::with('user')->get();
        return response()->json($clients);
    }

    // Créer un profil client
    public function store(Request $request)
    {
        $this->authorize('create', ClientProfile::class);

        $request->validate([
            'type'=> 'required|in:particulier,professionnel',
        ]);

        if (ClientProfile::where('user_id', Auth::id())->exists()) {
             return response()->json(['message' => 'Profil déjà existant.'], 409);
        }

        $profile = ClientProfile::create([
            'user_id'=> Auth::id(),
            'type_client'=> $request->type,
        ]);

        return response()->json($profile,201);
    }

    // Voir profil client
    public function show($id)
    {
        $profile = ClientProfile::with('user')->findOrFail($id);
        $this->authorize('view', $profile);
        return response()->json($profile);
    }

    // Mettre à jour
    public function update(Request $request, $id)
    {
        $profile = ClientProfile::findOrFail($id);
        $this->authorize('update', $profile);

        if ($request->has('type')) {
             $request->validate(['type'=> 'in:particulier,professionnel']);
             $profile->update(['type_client' => $request->type]);
        }
        
        return response()->json($profile);
    }

    // Supprimer profil
    public function destroy($id)
    {
        $profile = ClientProfile::findOrFail($id);
        $this->authorize('delete', $profile);
        $profile->delete();
        return response()->json(['message'=>'Profil client supprimé.']);
    }
}
