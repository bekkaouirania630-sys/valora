<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

use App\Notifications\NewMessageNotification;
use App\Models\User;

class MessageController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $messages = Message::where('sender_id', $userId)
                         ->orWhere('receiver_id', $userId)
                         ->with('sender','receiver')
                         ->orderBy('created_at', 'desc')
                         ->get();
        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id'=> 'required|exists:users,id',
            'message'=> 'required|string',
        ]);

        if ($request->receiver_id == Auth::id()) {
            return response()->json(['message' => 'Vous ne pouvez pas vous envoyer de message.'], 400);
        }

        $msg = Message::create([
            'sender_id'=> Auth::id(),
            'receiver_id'=> $request->receiver_id,
            'message'=> $request->message,
        ]);

        // Send Notification
        $receiver = User::findOrFail($request->receiver_id);
        $receiver->notify(new NewMessageNotification($request->message, Auth::user()->name ?? 'Utilisateur'));

        return response()->json($msg,201);
    }

    public function show($id)
    {
        $msg = Message::with('sender','receiver')->findOrFail($id);
        
        if ($msg->sender_id !== Auth::id() && $msg->receiver_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        return response()->json($msg);
    }

    public function destroy($id)
    {
        $msg = Message::findOrFail($id);
        
        if ($msg->sender_id !== Auth::id() && $msg->receiver_id !== Auth::id()) {
             return response()->json(['message' => 'Non autorisé.'], 403);
        }
        
        $msg->delete();
        return response()->json(['message'=>'Message supprimé.']);
    }
}
