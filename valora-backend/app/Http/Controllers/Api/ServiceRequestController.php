<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DemandeService;
use App\Models\OffreService;
use App\Models\JobHistory;
use App\Services\BadgeService;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ServiceAcceptedNotification;
use App\Notifications\ServiceRefusedNotification;
use App\Notifications\ServiceCompletedNotification;

class ServiceRequestController extends Controller
{
    protected $badgeService;

    public function __construct(BadgeService $badgeService)
    {
        $this->badgeService = $badgeService;
    }

    // Lister les demandes selon l'utilisateur
    public function index()
    {
        $user = Auth::user();

        if ($user->client) {
            // Les demandes envoyées par le client
            $demandes = DemandeService::where('client_id', $user->client->id)
                ->with('offreService')
                ->get();
        } elseif ($user->prestataire) {
            // Les demandes liées aux offres du prestataire
            $demandes = DemandeService::whereHas('offreService', function($q) use ($user) {
                $q->where('prestataire_id', $user->prestataire->id);
            })->with('client', 'offreService')->get();
        } else {
            $demandes = collect(); // utilisateur non concerné
        }

        return response()->json($demandes);
    }

    // Créer une demande (seulement client)
    public function store(Request $request)
    {
        $request->validate([
            'offre_service_id' => 'required|exists:offre_services,id',
        ]);

        $client = Auth::user()->client;
        if (!$client) {
            return response()->json(['message' => 'User is not a client'], 403);
        }

        $demande = DemandeService::create([
            'offre_service_id' => $request->offre_service_id,
            'client_id' => $client->id,
            'status' => 'envoyee',
        ]);

        return response()->json($demande, 201);
    }

    // Voir une demande
    public function show($id)
    {
        $demande = DemandeService::with('offreService.prestataire','client')->findOrFail($id);

        $this->authorize('view', $demande); // Policy

        return response()->json($demande);
    }

    // Mettre à jour une demande (status)
    public function update(Request $request, $id)
    {
        $demande = DemandeService::findOrFail($id);

        $this->authorize('update', $demande); // Policy

        $request->validate([
            'status' => 'required|in:envoyee,acceptee,refusee,terminee',
        ]);

        $previousStatus = $demande->status;
        $demande->update(['status' => $request->status]);

        // Si terminé → créer l’historique + badges
        if ($request->status === 'terminee' && $previousStatus !== 'terminee') {
            $offre = $demande->offreService;
            
            JobHistory::create([
                'client_id' => $demande->client_id,
                'prestataire_id' => $offre->prestataire_id,
                'demande_service_id' => $demande->id,
                'completed_at' => now(),
            ]);

            // Attribution automatique des badges
            $this->badgeService->checkAndAwardBadges($offre->prestataire);

            // Notify Client
            $demande->client->user->notify(new ServiceCompletedNotification($demande));
        }

        return response()->json($demande);
    }

    // Supprimer une demande
    public function destroy($id)
    {
        // ... (unchanged)
        $demande = DemandeService::findOrFail($id);
        $this->authorize('delete', $demande);
        $demande->delete();
        return response()->json(['message' => 'Demande supprimée']);
    }

    // Accepter une demande (prestataire)
    public function accept($id)
    {
        $demande = DemandeService::findOrFail($id);
        $this->authorize('accept', $demande); // Policy

        $demande->update(['status' => 'acceptee']);
        
        $demande->client->user->notify(new ServiceAcceptedNotification($demande));
        
        return response()->json(['message' => 'Demande acceptée', 'demande' => $demande]);
    }

    // Refuser une demande (prestataire)
    public function refuse($id)
    {
        $demande = DemandeService::findOrFail($id);
        $this->authorize('refuse', $demande); // Policy

        $demande->update(['status' => 'refusee']);

        $demande->client->user->notify(new ServiceRefusedNotification($demande));

        return response()->json(['message' => 'Demande refusée', 'demande' => $demande]);
    }
}
