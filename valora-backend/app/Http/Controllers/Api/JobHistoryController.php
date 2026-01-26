<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobHistory;

class JobHistoryController extends Controller
{
    public function index()
    {
        $jobs = JobHistory::with('prestataire','serviceRequest')->get();
        return response()->json($jobs);
    }

    public function show($id)
    {
        $job = JobHistory::with('prestataire','serviceRequest')->findOrFail($id);
        return response()->json($job);
    }
}
