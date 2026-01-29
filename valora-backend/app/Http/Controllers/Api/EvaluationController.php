<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;
use App\Models\DemandeService;
use App\Models\PrestataireProfile;
use App\Services\BadgeService;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with('prestataire','serviceRequest')->get();
        return response()->json($evaluations);
    }

    protected $badgeService;

    public function __construct(BadgeService $badgeService)
    {
        $this->badgeService = $badgeService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'demande_service_id'=> 'required|exists:demande_services,id',
            'note'=> 'required|integer|min:1|max:5',
            'comment'=> 'nullable|string',
        ]);

        $demande = DemandeService::with('offreService')->findOrFail($request->demande_service_id);

        // Verification 1: User must be the client of the request
        if ($demande->client_id !== Auth::user()->client->id && $demande->client_id !== Auth::id()) {
             $userClient = Auth::user()->client;
             if (!$userClient || $demande->client_id !== $userClient->id) {
                 return response()->json(['message' => 'Non autorisé. Vous devez être le client de cette demande.'], 403);
             }
        }

        // Verification 2: Request must be completed
        if ($demande->status !== 'terminee') {
             return response()->json(['message' => 'La demande doit être terminée pour être évaluée.'], 400);
        }

        // Verification 3: Check existing evaluation
        if (Evaluation::where('demande_service_id', $demande->id)->exists()) {
             return response()->json(['message' => 'Cette demande a déjà été évaluée.'], 409);
        }

        $prestataire_id = $demande->offreService->prestataire_id; 

        $evaluation = Evaluation::create([
            'demande_service_id' => $demande->id,
            'client_id' => Auth::user()->client->id, 
            'prestataire_id' => $prestataire_id, 
            'note' => $request->note,
            'commentaire' => $request->comment,
        ]);

        // Recalculate Average Rating
        $average = Evaluation::where('prestataire_id', $prestataire_id)->avg('note');
        $profile = PrestataireProfile::find($prestataire_id);
        $profile->update(['average_rating' => $average]);

        // Award Badges
        $this->badgeService->checkAndAwardBadges($profile);

        return response()->json($evaluation,201);
    }

    public function show($id)
    {
        $evaluation = Evaluation::with('prestataire','serviceRequest')->findOrFail($id);
        return response()->json($evaluation);
    }

    public function update(Request $request, $id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $evaluation->update($request->only('note','comment'));
        return response()->json($evaluation);
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $evaluation->delete();
        return response()->json(['message'=>'Évaluation supprimée.']);
    }
}
