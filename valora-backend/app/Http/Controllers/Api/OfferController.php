<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OffreService;
use App\Models\PrestataireProfile;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = OffreService::with('prestataire.user','category');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('prestataire_id')) {
            $query->where('prestataire_id', $request->prestataire_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $offers = $query->get();
        return response()->json($offers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=> 'required|string|max:255',
            'description'=> 'required|string',
            'category_id'=> 'required|exists:category_services,id',
            'status' => 'in:ouverte,en_cours,cloturee',
        ]);

        $prestataire = PrestataireProfile::where('user_id', Auth::id())->first();

        if (!$prestataire) {
            return response()->json(['message' => 'Vous devez être prestataire pour créer une offre.'], 403);
        }

        $offer = OffreService::create([
            'prestataire_id'=> $prestataire->id,
            'category_id'=> $request->category_id,
            'titre'=> $request->title,
            'description'=> $request->description,
            'status'=> $request->status ?? 'ouverte',
        ]);

        return response()->json($offer,201);
    }

    public function show($id)
    {
        $offer = OffreService::with('prestataire','category')->findOrFail($id);
        return response()->json($offer);
    }

    public function update(Request $request, $id)
    {
        $offer = OffreService::findOrFail($id);
        
        // Authorization check could go here via Policy

        $request->validate([
             'status' => 'in:ouverte,en_cours,cloturee',
             'category_id' => 'exists:category_services,id'
        ]);

        $data = $request->only('title','description','status','category_id');
        // Rename title to titre if passed (API usually keeps keys consistent, but DB column is 'titre')
        if ($request->has('title')) {
            $data['titre'] = $request->title;
            unset($data['title']);
        }

        $offer->update($data);
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = OffreService::findOrFail($id);
        $offer->delete();
        return response()->json(['message'=>'Offre supprimée.']);
    }
}
