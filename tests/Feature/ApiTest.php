<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\TypeMagasin;
use App\Models\TypeService;
use App\Models\Service;
use App\Models\ServiceOffre;
use App\Models\Magasin;
use App\Models\MagasinProduit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register()
    {
        $response = $this->postJson('/api/register', [
            'nom' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'numero' => '1234567890',
            'adresse' => 'Test Address',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'access_token',
                    'token_type',
                    'user'
                ]
            ]);
    }

    public function test_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'access_token',
                    'token_type',
                    'user'
                ]
            ]);
    }

    public function test_get_types_magasin()
    {
        TypeMagasin::create(['nom' => 'Supermarché', 'statut' => 'actif']);

        $response = $this->getJson('/api/types-magasin');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'nom', 'statut']
                ]
            ]);
    }

    public function test_get_types_services()
    {
        TypeService::create(['nom' => 'Nettoyage', 'statut' => 'actif']);

        $response = $this->getJson('/api/types-services');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'nom', 'statut']
                ]
            ]);
    }

    public function test_get_services()
    {
        $typeService = TypeService::create(['nom' => 'Nettoyage', 'statut' => 'actif']);
        Service::create([
            'nom' => 'Ménage',
            'type_service_id' => $typeService->id,
            'prix' => 100,
            'statut' => 'actif'
        ]);

        $response = $this->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'nom', 'prix', 'type_service']
                ]
            ]);
    }

    public function test_get_magasin_produits()
    {
        $typeMagasin = TypeMagasin::create(['nom' => 'Supermarché', 'statut' => 'actif']);
        $magasin = Magasin::create([
            'type_magasin_id' => $typeMagasin->id,
            'nom' => 'Magasin Test',
            'statut' => 'actif',
        ]);
        MagasinProduit::create([
            'nom' => 'Pain',
            'magasin_id' => $magasin->id,
            'prix' => 1.50,
            'quantite' => 100,
            'statut' => 'actif'
        ]);

        $response = $this->getJson('/api/magasin-produits');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => ['id', 'nom', 'prix', 'type_magasin']
                ]
            ]);
    }

    public function test_create_commande()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $typeMagasin = TypeMagasin::create(['nom' => 'Supermarché', 'statut' => 'actif']);
        $magasin = Magasin::create([
            'type_magasin_id' => $typeMagasin->id,
            'nom' => 'Magasin Test',
            'statut' => 'actif',
        ]);
        $produit = MagasinProduit::create([
            'nom' => 'Pain',
            'magasin_id' => $magasin->id,
            'prix' => 1.50,
            'quantite' => 100,
            'statut' => 'actif'
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/commandes', [
                'adresse_livraison' => 'My Address',
                'produits' => [
                    [
                        'produit_id' => $produit->id,
                        'quantite' => 2,
                        'prix_unitaire' => 1.50
                    ]
                ]
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Commande créée avec succès.'
            ]);
    }

    public function test_create_prestation()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $typeService = TypeService::create(['nom' => 'Nettoyage', 'statut' => 'actif']);
        $service = Service::create([
            'nom' => 'Ménage',
            'type_service_id' => $typeService->id,
            'prix' => 100,
            'statut' => 'actif'
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/prestations', [
                'service_id' => $service->id,
                'prix' => 100,
                'quantite' => 1,
                'adresse_livraison' => 'My Address',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Prestation créée avec succès.'
            ]);
    }
}
