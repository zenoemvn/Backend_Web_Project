<?php

namespace App\Http\Controllers;

use App\Models\ProfileMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileMessageController extends Controller
{
    public function store(Request $request, $receiverId)
    {
        // V6: the receiver must exist; otherwise 404 instead of a database error.
        $receiver = User::findOrFail($receiverId);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        ProfileMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $receiver->id,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('status', 'Message posted on the profile!');
    }
}
