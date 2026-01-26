<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('client','category')->get();
        return response()->json($offers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=> 'required|string|max:255',
            'description'=> 'required|string',
            'category_id'=> 'required|exists:categories,id',
        ]);

        $offer = Offer::create([
            'client_id'=> Auth::id(),
            'category_id'=> $request->category_id,
            'title'=> $request->title,
            'description'=> $request->description,
            'status'=> 'open',
        ]);

        return response()->json($offer,201);
    }

    public function show($id)
    {
        $offer = Offer::with('client','category')->findOrFail($id);
        return response()->json($offer);
    }

    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);
        $offer->update($request->only('title','description','status','category_id'));
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();
        return response()->json(['message'=>'Offre supprimée.']);
    }
}
