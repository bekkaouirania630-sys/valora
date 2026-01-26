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
        $clients = ClientProfile::with('user')->get();
        return response()->json($clients);
    }

    // Créer un profil client
    public function store(Request $request)
    {
        $request->validate([
            'type'=> 'required|in:particulier,professionnel',
        ]);

        $profile = ClientProfile::create([
            'user_id'=> Auth::id(),
            'type'=> $request->type,
        ]);

        return response()->json($profile,201);
    }

    // Voir profil client
    public function show($id)
    {
        $profile = ClientProfile::with('user')->findOrFail($id);
        return response()->json($profile);
    }

    // Mettre à jour
    public function update(Request $request, $id)
    {
        $profile = ClientProfile::findOrFail($id);
        $profile->update($request->only('type'));
        return response()->json($profile);
    }

    // Supprimer profil
    public function destroy($id)
    {
        $profile = ClientProfile::findOrFail($id);
        $profile->delete();
        return response()->json(['message'=>'Profil client supprimé.']);
    }
}
