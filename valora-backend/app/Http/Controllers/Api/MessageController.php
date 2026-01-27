<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('sender','receiver')->get();
        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id'=> 'required|exists:users,id',
            'message'=> 'required|string',
        ]);

        $msg = Message::create([
            'sender_id'=> Auth::id(),
            'receiver_id'=> $request->receiver_id,
            'contenu'=> $request->message,
        ]);

        return response()->json($msg,201);
    }

    public function show($id)
    {
        $msg = Message::with('sender','receiver')->findOrFail($id);
        return response()->json($msg);
    }

    public function destroy($id)
    {
        $msg = Message::findOrFail($id);
        $msg->delete();
        return response()->json(['message'=>'Message supprimé.']);
    }
}
