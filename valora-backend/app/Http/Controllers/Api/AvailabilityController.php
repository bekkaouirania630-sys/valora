<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Availability;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    public function index()
    {
        $availabilities = Availability::where('prestataire_id',Auth::id())->get();
        return response()->json($availabilities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'day'=> 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time'=> 'required',
            'end_time'=> 'required|after:start_time',
        ]);

        $availability = Availability::create([
            'prestataire_id'=> Auth::id(),
            'day'=> $request->day,
            'start_time'=> $request->start_time,
            'end_time'=> $request->end_time,
        ]);

        return response()->json($availability,201);
    }

    public function show($id)
    {
        $availability = Availability::findOrFail($id);
        return response()->json($availability);
    }

    public function update(Request $request, $id)
    {
        $availability = Availability::findOrFail($id);
        $availability->update($request->only('day','start_time','end_time'));
        return response()->json($availability);
    }

    public function destroy($id)
    {
        $availability = Availability::findOrFail($id);
        $availability->delete();
        return response()->json(['message'=>'Disponibilité supprimée.']);
    }
}
