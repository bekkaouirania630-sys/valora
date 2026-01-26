<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with('prestataire','serviceRequest')->get();
        return response()->json($evaluations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_request_id'=> 'required|exists:service_requests,id',
            'prestataire_id'=> 'required|exists:users,id',
            'note'=> 'required|integer|min:1|max:5',
            'comment'=> 'nullable|string',
        ]);

        $evaluation = Evaluation::create($request->all());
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
