<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ResetCodePassword;
use App\Notifications\SendEmailToAdminAfterRegistrationNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAdminRequest;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    // Liste des administrateurs
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('administrateur.index', compact('admins'));
    }

    // Formulaire d’ajout
    public function create()
    {
        return view('administrateur.create');
    }

    // Enregistrement d’un administrateur
    public function store(StoreAdminRequest $request)
    {
        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $tempPassword = rand(1000, 9999);
            $user->password = Hash::make($tempPassword);
            $user->role = 'admin';
            $user->save();

            // Création du code de validation
            ResetCodePassword::updateOrCreate(
                ['email' => $user->email],
                ['code' => $tempPassword, 'expires_at' => now()->addHours(24)]
            );

            // Notification par email
            $user->notify(new SendEmailToAdminAfterRegistrationNotification(
                $tempPassword,
                $user->email,
                $user->name
            ));

            return redirect()->route('administrateur.index')
                ->with('success_message', 'Administrateur créé avec succès. Un email a été envoyé.');
        } catch (\Exception $e) {
            Log::error("Erreur création admin: " . $e->getMessage());
            return redirect()->back()->with('error_message', 'Erreur lors de la création.')->withInput();
        }
    }

    // Formulaire de modification
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('administrateur.edit', compact('admin'));
    }

    // Mise à jour
    public function update(StoreAdminRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();

            return redirect()->route('administrateur.index')
                ->with('success_message', 'Administrateur mis à jour avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur mise à jour admin: " . $e->getMessage());
            return redirect()->back()->with('error_message', 'Erreur lors de la mise à jour.')->withInput();
        }
    }

    // Suppression
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('administrateur.index')
                ->with('success_message', 'Administrateur supprimé avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur suppression admin: " . $e->getMessage());
            return redirect()->back()->with('error_message', 'Erreur lors de la suppression.');
        }
    }
}
