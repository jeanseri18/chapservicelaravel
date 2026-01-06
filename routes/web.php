<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TypeServiceController;
use App\Http\Controllers\TypeMagasinController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceOffreController;
use App\Http\Controllers\MagasinProduitController;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\CommandeMagasinController;
use App\Http\Controllers\PaiementController;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
});

// Route pour le formulaire de contact
Route::post('/contact', function (Illuminate\Http\Request $request) {
    // Validation des données
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|min:10'
    ]);
    
    // Logique de traitement du formulaire de contact
    // Ici vous pouvez ajouter l'envoi d'email ou l'enregistrement en base de données
    
    // Réponse JSON pour les requêtes AJAX
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Votre message a été envoyé avec succès!'
        ]);
    }
    
    // Réponse normale pour les requêtes non-AJAX
    return redirect()->back()->with('success', 'Votre message a été envoyé avec succès!');
})->name('contact.submit');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes admin protégées
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Types de services
    Route::get('/type-services', [TypeServiceController::class, 'index'])->name('admin.type-services.index');
    Route::get('/type-services/create', [TypeServiceController::class, 'create'])->name('admin.type-services.create');
    Route::post('/type-services', [TypeServiceController::class, 'store'])->name('admin.type-services.store');
    Route::get('/type-services/{typeService}', [TypeServiceController::class, 'show'])->name('admin.type-services.show');
    Route::get('/type-services/{typeService}/edit', [TypeServiceController::class, 'edit'])->name('admin.type-services.edit');
    Route::put('/type-services/{typeService}', [TypeServiceController::class, 'update'])->name('admin.type-services.update');
    Route::delete('/type-services/{typeService}', [TypeServiceController::class, 'destroy'])->name('admin.type-services.destroy');

    // Types de magasins
    Route::get('/type-magasins', [TypeMagasinController::class, 'index'])->name('admin.type-magasins.index');
    Route::get('/type-magasins/create', [TypeMagasinController::class, 'create'])->name('admin.type-magasins.create');
    Route::post('/type-magasins', [TypeMagasinController::class, 'store'])->name('admin.type-magasins.store');
    Route::get('/type-magasins/{typeMagasin}', [TypeMagasinController::class, 'show'])->name('admin.type-magasins.show');
    Route::get('/type-magasins/{typeMagasin}/edit', [TypeMagasinController::class, 'edit'])->name('admin.type-magasins.edit');
    Route::put('/type-magasins/{typeMagasin}', [TypeMagasinController::class, 'update'])->name('admin.type-magasins.update');
    Route::delete('/type-magasins/{typeMagasin}', [TypeMagasinController::class, 'destroy'])->name('admin.type-magasins.destroy');

    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('admin.services.show');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Offres de services
    Route::get('/service-offres', [ServiceOffreController::class, 'index'])->name('admin.service-offres.index');
    Route::get('/service-offres/create', [ServiceOffreController::class, 'create'])->name('admin.service-offres.create');
    Route::post('/service-offres', [ServiceOffreController::class, 'store'])->name('admin.service-offres.store');
    Route::get('/service-offres/{serviceOffre}', [ServiceOffreController::class, 'show'])->name('admin.service-offres.show');
    Route::get('/service-offres/{serviceOffre}/edit', [ServiceOffreController::class, 'edit'])->name('admin.service-offres.edit');
    Route::put('/service-offres/{serviceOffre}', [ServiceOffreController::class, 'update'])->name('admin.service-offres.update');
    Route::delete('/service-offres/{serviceOffre}', [ServiceOffreController::class, 'destroy'])->name('admin.service-offres.destroy');

    // Produits magasin
    Route::get('/magasin-produits', [MagasinProduitController::class, 'index'])->name('admin.magasin-produits.index');
    Route::get('/magasin-produits/create', [MagasinProduitController::class, 'create'])->name('admin.magasin-produits.create');
    Route::post('/magasin-produits', [MagasinProduitController::class, 'store'])->name('admin.magasin-produits.store');
    Route::get('/magasin-produits/{magasinProduit}', [MagasinProduitController::class, 'show'])->name('admin.magasin-produits.show');
    Route::get('/magasin-produits/{magasinProduit}/edit', [MagasinProduitController::class, 'edit'])->name('admin.magasin-produits.edit');
    Route::put('/magasin-produits/{magasinProduit}', [MagasinProduitController::class, 'update'])->name('admin.magasin-produits.update');
    Route::delete('/magasin-produits/{magasinProduit}', [MagasinProduitController::class, 'destroy'])->name('admin.magasin-produits.destroy');

    // Prestations
    Route::get('/prestations', [PrestationController::class, 'index'])->name('admin.prestations.index');
    Route::get('/prestations/{prestation}', [PrestationController::class, 'show'])->name('admin.prestations.show');
    Route::post('/prestations/{prestation}/valider', [PrestationController::class, 'valider'])->name('admin.prestations.valider');
    Route::post('/prestations/{prestation}/refuser', [PrestationController::class, 'refuser'])->name('admin.prestations.refuser');

    // Commandes magasin
    Route::get('/commandes-magasin', [CommandeMagasinController::class, 'index'])->name('admin.commandes-magasin.index');
    Route::get('/commandes-magasin/{commandeMagasin}', [CommandeMagasinController::class, 'show'])->name('admin.commandes-magasin.show');
    Route::put('/commandes-magasin/{commandeMagasin}/status', [CommandeMagasinController::class, 'updateStatus'])->name('admin.commandes-magasin.updateStatus');

    // Paiements
    Route::get('/paiements', [PaiementController::class, 'index'])->name('admin.paiements.index');
    Route::get('/paiements/{paiement}', [PaiementController::class, 'show'])->name('admin.paiements.show');
    Route::put('/paiements/{paiement}/status', [PaiementController::class, 'updateStatus'])->name('admin.paiements.updateStatus');
});
