<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Badge;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        return response()->json($badges);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=> 'required|string',
            'criteria'=> 'required|string',
        ]);

        $badge = Badge::create($request->all());
        return response()->json($badge,201);
    }

    public function show($id)
    {
        $badge = Badge::findOrFail($id);
        return response()->json($badge);
    }

    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);
        $badge->update($request->only('name','criteria'));
        return response()->json($badge);
    }

    public function destroy($id)
    {
        $badge = Badge::findOrFail($id);
        $badge->delete();
        return response()->json(['message'=>'Badge supprimé.']);
    }
}
