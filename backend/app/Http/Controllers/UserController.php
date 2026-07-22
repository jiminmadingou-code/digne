<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'super_admin') abort(403);
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);
        $data = $request->validate([
            'role' => 'required|in:super_admin,gestionnaire,chauffeur,garagiste,auditeur',
        ]);
        $user->update($data);
        return back()->with('success', 'Rôle mis à jour.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'super_admin') abort(403);
        if ($user->id === auth()->id()) return back()->with('error', 'Impossible de supprimer votre propre compte.');
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }
}
