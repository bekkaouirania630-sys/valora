<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrestataireProfile;
use App\Models\OffreService;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function prestataires(Request $request)
    {
        $query = PrestataireProfile::with(['user', 'categories', 'badges', 'disponibilites']);

        // Filter by Category
        if ($request->has('category_id')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('category_services.id', $request->category_id);
            });
        }

        // Filter by Badge
        if ($request->has('badge_id')) {
            $query->whereHas('badges', function($q) use ($request) {
                $q->where('badges.id', $request->badge_id);
            });
        }

        // Filter by Min Rating
        if ($request->has('min_rating')) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Filter by Availability (Exact Date)
        if ($request->has('available_date')) {
            $query->whereHas('disponibilites', function($q) use ($request) {
                $q->where('date', $request->available_date)
                  ->where('status', 'disponible');
            });
        }

        return response()->json($query->paginate(20));
    }

    public function offers(Request $request)
    {
        $query = OffreService::with(['prestataire.user']);

        // Filter by Category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by Provider Attributes
        if ($request->hasAny(['min_rating', 'badge_id', 'available_date'])) {
            $query->whereHas('prestataire', function($q) use ($request) {
                
                // Min Rating
                if ($request->has('min_rating')) {
                    $q->where('average_rating', '>=', $request->min_rating);
                }

                // Badge
                if ($request->has('badge_id')) {
                    $q->whereHas('badges', function($bq) use ($request) {
                        $bq->where('badges.id', $request->badge_id);
                    });
                }

                // Availability
                if ($request->has('available_date')) {
                    $q->whereHas('disponibilites', function($dq) use ($request) {
                        $dq->where('date', $request->available_date)
                          ->where('status', 'disponible');
                    });
                }
            });
        }

        return response()->json($query->paginate(20));
    }
}
