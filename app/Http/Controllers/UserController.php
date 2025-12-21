<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // Vérification simple du rôle admin au lieu de Gate
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $users = User::paginate(10);
        $commentairesEnAttente = \App\Models\Commentaire::where('statut', 'en_attente')
            ->with(['user', 'film'])
            ->latest()
            ->get();

        return view('admin.index', compact('users', 'commentairesEnAttente'));
    }

    // Affiche le formulaire de création
    // app/Http/Controllers/UserController.php

    // app/Http/Controllers/UserController.php

    public function create()
    {
        $user = new \App\Models\User();
        return view('admin.create', compact('user'));
    }

    // Stocke un nouvel utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    // Affiche le formulaire d'édition
    public function edit(User $user)
    {
        return view('admin.edit', compact('user'));
    }

    // Met à jour l'utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // L'email doit être unique SAUF pour l'utilisateur actuel
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // Le mot de passe n'est requis que s'il est rempli
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        $data = $request->only('name', 'email', 'role');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    // Supprime l'utilisateur
    public function destroy(User $user)
    {
        // Optionnel: Empêcher la suppression du dernier administrateur ou de l'utilisateur connecté
        if (auth()->user()->id === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
