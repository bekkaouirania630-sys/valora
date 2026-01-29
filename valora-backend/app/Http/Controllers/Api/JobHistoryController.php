<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobHistory;

use Illuminate\Support\Facades\Auth;

class JobHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->client) {
            $jobs = JobHistory::where('client_id', $user->client->id)
                ->with('prestataire.user', 'demandeService')
                ->get();
        } elseif ($user->prestataire) {
            $jobs = JobHistory::where('prestataire_id', $user->prestataire->id)
                ->with('client.user', 'demandeService')
                ->get();
        } else {
            $jobs = collect();
        }

        return response()->json($jobs);
    }

    public function show($id)
    {
        $job = JobHistory::with('prestataire.user','client.user','demandeService')->findOrFail($id);
        $user = Auth::user();

        $clientId = $user->client ? $user->client->id : null;
        $prestataireId = $user->prestataire ? $user->prestataire->id : null;

        if ($job->client_id !== $clientId && $job->prestataire_id !== $prestataireId) {
             return response()->json(['message' => 'Non autorisé.'], 403);
        }

        return response()->json($job);
    }
}
