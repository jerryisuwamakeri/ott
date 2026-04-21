<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNote;
use App\Models\User;
use Illuminate\Http\Request;

class AdminNoteController extends Controller
{
    public function store(Request $request, User $user)
    {
        $request->validate(['note' => 'required|string|max:2000']);

        AdminNote::create([
            'user_id'  => $user->id,
            'admin_id' => auth()->id(),
            'note'     => $request->note,
        ]);

        return back()->with('success', 'Note saved.');
    }

    public function destroy(AdminNote $note)
    {
        $note->delete();
        return back()->with('success', 'Note deleted.');
    }
}
