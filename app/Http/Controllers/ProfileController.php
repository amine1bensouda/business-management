<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher le profil de l'utilisateur connecté
     */
    public function show()
    {
        $user = Auth::user();
        $user->load(['roles']);
        
        return view('profile.show-simple', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit()
    {
        $user = Auth::user();
        
        return view('profile.edit-simple', compact('user'));
    }

    /**
     * Mettre à jour le profil de l'utilisateur
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Vérifier le mot de passe actuel si un nouveau mot de passe est fourni
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                    ->withInput();
            }
        }

        // Mettre à jour les informations de base
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        // Mettre à jour le mot de passe si fourni
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Gérer l'avatar
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancien avatar s'il existe
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Stocker le nouvel avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->save();

        return redirect()->route('profile.show')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Supprimer l'avatar
     */
    public function deleteAvatar()
    {
        $user = Auth::user();
        
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return redirect()->back()
            ->with('success', 'Avatar supprimé avec succès.');
    }

    /**
     * Afficher l'historique des connexions
     */
    public function activity()
    {
        $user = Auth::user();
        
        // Récupérer les activités récentes (si vous avez un système d'activités)
        $activities = collect([
            [
                'action' => 'Connexion',
                'description' => 'Connexion au système',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]
        ]);

        return view('profile.activity-simple', compact('user', 'activities'));
    }

    /**
     * Afficher les préférences utilisateur
     */
    public function preferences()
    {
        $user = Auth::user();
        
        return view('profile.preferences-simple', compact('user'));
    }

    /**
     * Mettre à jour les préférences
     */
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:fr,en,ar',
            'timezone' => 'required|string',
            'date_format' => 'required|string|in:Y-m-d,d/m/Y,m/d/Y',
            'time_format' => 'required|string|in:H:i,h:i A',
            'currency' => 'required|string|in:MAD,EUR,USD',
            'notifications' => 'array',
            'notifications.email' => 'boolean',
            'notifications.sms' => 'boolean',
            'notifications.push' => 'boolean',
        ]);

        $user = Auth::user();
        
        // Mettre à jour les préférences
        $preferences = [
            'language' => $request->language,
            'timezone' => $request->timezone,
            'date_format' => $request->date_format,
            'time_format' => $request->time_format,
            'currency' => $request->currency,
            'notifications' => $request->notifications ?? [],
        ];

        $user->preferences = json_encode($preferences);
        $user->save();

        return redirect()->back()
            ->with('success', 'Préférences mises à jour avec succès.');
    }

    /**
     * Exporter les données personnelles
     */
    public function exportData()
    {
        $user = Auth::user();
        
        $data = [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
            'roles' => $user->roles->pluck('name'),
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'preferences' => $user->preferences,
            'export_date' => now()->toISOString(),
        ];

        $filename = 'user_data_' . $user->id . '_' . now()->format('Y_m_d_H_i_s') . '.json';
        
        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'confirmation' => 'required|string|in:DELETE',
        ]);

        $user = Auth::user();

        // Vérifier le mot de passe
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'Le mot de passe est incorrect.']);
        }

        // Vérifier la confirmation
        if ($request->confirmation !== 'DELETE') {
            return redirect()->back()
                ->withErrors(['confirmation' => 'La confirmation est incorrecte.']);
        }

        // Supprimer l'avatar
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Déconnecter l'utilisateur
        Auth::logout();

        // Supprimer le compte
        $user->delete();

        return redirect()->route('login')
            ->with('success', 'Votre compte a été supprimé avec succès.');
    }
}
