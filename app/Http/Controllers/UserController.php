<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Search method
    public function search(Request $request)
    {
        $validated = $request->validate([
            'query' => 'required|string|min:2|max:50',
        ]);

        // Search by name only and return only the public columns (V3).
        $users = User::select('id', 'name', 'username', 'image')
            ->where('name', 'LIKE', '%' . $validated['query'] . '%')
            ->orderBy('name')
            ->limit(20)
            ->get();

        return view('dashboard', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $isOwner = auth()->id() === $user->id;
    
        return view('profile.show', compact('user', 'isOwner'));
    }
    


}
