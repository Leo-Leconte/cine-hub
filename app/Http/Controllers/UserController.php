<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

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

        // 1. Restriction de la création du rôle 'admin' pour les non-admins
        if (! Gate::allows('update-user-role') && $request->role === 'admin') {
            // update-user-role est notre Gate qui vérifie si l'utilisateur est 'admin'
            abort(403, 'Seul un administrateur peut créer un utilisateur avec le rôle administrateur.');
        }

        // 2. Validation mise à jour (inclure 'gestionnaire' dans la liste des rôles valides)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,gestionnaire,user', // Assurez-vous que 'gestionnaire' est valide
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
        $currentUser = auth()->user();
        if ($currentUser) {
            Log::warning('Tentative de modification par l\'utilisateur ID: ' . $currentUser->id . ' avec le rôle: ' . $currentUser->role);
        }

        if ($request->role !== $user->role) {
            if ( Gate::allows('update-user-role')) {
                abort(403, 'Seul un administrateur peut modifier le rôle des utilisateurs.');
            }
        }

        // 2. Validation mise à jour (inclure 'gestionnaire' et 'in' pour la liste des rôles valides)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,gestionnaire,user',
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

        // 1. Empêcher la suppression d'un administrateur par un non-administrateur
        if ($user->role === 'admin' && ! Gate::allows('update-user-role')) {
            abort(403, 'Seul un administrateur peut supprimer un utilisateur avec le rôle administrateur.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
