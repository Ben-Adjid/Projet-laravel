<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| 🔓 Routes publiques (accès sans authentification)
|--------------------------------------------------------------------------
*/

// Page de connexion
Route::get('/', [AuthController::class, 'login'])->name('login');

// Soumission du formulaire de connexion
Route::post('/', [AuthController::class, 'handleLogin'])->name('handleLogin');

// ✅ Validation du compte administrateur via lien email
Route::get('/validate-account/{email}/{code}', [AdminController::class, 'connexionViaEmail'])
    ->name('validate.account');

// 🧪 TEST EMAIL TEMPORAIRE - À SUPPRIMER APRÈS
Route::get('/test-email-direct', function() {
    \Log::info("=== TEST EMAIL DIRECT ===");
    
    try {
        \Mail::send([], [], function ($message) {
            $message->to('testdirect@yopmail.com')
                    ->subject('TEST DIRECT - Ça marche ?')
                    ->setBody('Ceci est un test direct. Si vous voyez ceci, ça marche !');
        });
        
        \Log::info("✅ Email test envoyé à testdirect@yopmail.com");
        return "Email test envoyé à testdirect@yopmail.com - Vérifiez yopmail.com?testdirect";
        
    } catch (Exception $e) {
        \Log::error("❌ Erreur: " . $e->getMessage());
        return "Erreur: " . $e->getMessage();
    }
});

/*
|--------------------------------------------------------------------------
| 🔒 Routes protégées par le middleware d’authentification
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Tableau de bord
    Route::get('/dashboard', [AppController::class, 'index'])->name('dashboard');

    // 🏢 Départements
    Route::prefix('departements')->name('departement.')->group(function () {
        Route::get('/', [DepartementController::class, 'index'])->name('index');
        Route::get('/create', [DepartementController::class, 'create'])->name('create');
        Route::post('/', [DepartementController::class, 'store'])->name('store');
        Route::get('/edit/{departement}', [DepartementController::class, 'edit'])->name('edit');
        Route::put('/{departement}', [DepartementController::class, 'update'])->name('update');
        Route::delete('/{departement}', [DepartementController::class, 'destroy'])->name('destroy');
    });

    // 👷 Employés
    Route::prefix('employers')->name('employer.')->group(function () {
        Route::get('/', [EmployerController::class, 'index'])->name('index');
        Route::get('/create', [EmployerController::class, 'create'])->name('create');
        Route::post('/', [EmployerController::class, 'store'])->name('store');
        Route::get('/edit/{employer}', [EmployerController::class, 'edit'])->name('edit');
        Route::put('/{employer}', [EmployerController::class, 'update'])->name('update');
        Route::delete('/{employer}', [EmployerController::class, 'destroy'])->name('destroy');
    });

    // ⚙️ Configurations
    Route::prefix('configurations')->name('configurations.')->group(function () {
        Route::get('/', [ConfigurationController::class, 'index'])->name('index');
        Route::get('/create', [ConfigurationController::class, 'create'])->name('create');
        Route::post('/', [ConfigurationController::class, 'store'])->name('store');
        Route::delete('/{id}', [ConfigurationController::class, 'destroy'])->name('destroy');
    });

    // 👨‍💼 Administrateurs
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/create', [AdminController::class, 'create'])->name('create');
        Route::post('/', [AdminController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');
    });

    // 🚪 Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});