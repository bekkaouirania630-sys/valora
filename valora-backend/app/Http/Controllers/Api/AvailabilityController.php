<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Disponibilite;
use App\Models\PrestataireProfile;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Disponibilite::query();

        // If a specific provider is requested (for clients to view)
        if ($request->has('prestataire_id')) {
            $query->where('prestataire_id', $request->prestataire_id);
            // Optionally: only show 'disponible' or 'indisponible'?
            // Assuming we show all for calendar view
        } elseif (Auth::user()->role === 'prestataire') {
            // If provider, show own
            $query->where('prestataire_id', Auth::user()->prestataire->id);
        } else {
            // Client without specific provider: return empty or error?
            return response()->json([]);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        // Enforce Provider Role
        if (Auth::user()->role !== 'prestataire') {
            return response()->json(['message' => 'Réservé aux prestataires.'], 403);
        }

        $request->validate([
            'date'=> 'required|date',
            'start_time'=> 'required',
            'end_time'=> 'required|after:start_time',
            'status' => 'in:disponible,indisponible,reserve'
        ]);

        $availability = Disponibilite::create([
            'prestataire_id'=> Auth::user()->prestataire->id,
            'date'=> $request->date,
            'start_time'=> $request->start_time,
            'end_time'=> $request->end_time,
            'status' => $request->status ?? 'disponible',
        ]);

        return response()->json($availability,201);
    }

    public function show($id)
    {
        $availability = Disponibilite::findOrFail($id);
        return response()->json($availability);
    }

    public function update(Request $request, $id)
    {
        $availability = Disponibilite::findOrFail($id);

        if (Auth::user()->role !== 'prestataire' || $availability->prestataire_id !== Auth::user()->prestataire->id) {
             return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $availability->update($request->only('date','start_time','end_time', 'status'));
        return response()->json($availability);
    }

    public function destroy($id)
    {
        $availability = Disponibilite::findOrFail($id);

        if (Auth::user()->role !== 'prestataire' || $availability->prestataire_id !== Auth::user()->prestataire->id) {
             return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $availability->delete();
        return response()->json(['message'=>'Disponibilité supprimée.']);
    }
}
