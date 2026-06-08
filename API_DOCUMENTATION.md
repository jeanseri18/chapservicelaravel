# Documentation API ChapService

Cette documentation décrit les endpoints de l'API REST pour l'application mobile Flutter.

**Base URL** : `http://votre-domaine.com/api` (ou `http://10.0.2.2:8000/api` pour l'émulateur Android en local)

**Format de Réponse Standard** :
Toutes les réponses suivent ce format JSON :

**Succès (HTTP 200/201)**
```json
{
    "status": true,
    "message": "Opération réussie",
    "data": { ... } // Objet ou Tableau de données
}
```

**Erreur (HTTP 400/401/403/404/422/500)**
```json
{
    "status": false,
    "message": "Message d'erreur principal",
    "data": { // Optionnel, détails de l'erreur (ex: validation)
        "email": ["L'email est invalide."],
        "password": ["Le mot de passe est trop court."]
    }
}
```

---

## 1. Authentification

### Inscription
*   **Endpoint** : `POST /register`
*   **Description** : Crée un nouveau compte utilisateur.
*   **Body (JSON)** :
    ```json
    {
        "nom": "Jean Dupont",
        "email": "jean@example.com",
        "password": "password123",
        "password_confirmation": "password123",
        "numero": "0102030405",
        "adresse": "Abidjan, Cocody"
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "User register successfully.",
        "data": {
            "access_token": "1|laravel_sanctum_token_exemple",
            "token_type": "Bearer",
            "user": {
                "id": 1,
                "nom": "Jean Dupont",
                "email": "jean@example.com",
                "numero": "0102030405",
                "adresse": "Abidjan, Cocody",
                "role": "client",
                "statut": "actif",
                "email_verified_at": null,
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        }
    }
    ```

### Connexion
*   **Endpoint** : `POST /login`
*   **Description** : Authentifie un utilisateur et retourne un token.
*   **Body (JSON)** :
    ```json
    {
        "email": "jean@example.com",
        "password": "password123"
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "User login successfully.",
        "data": {
            "access_token": "2|laravel_sanctum_token_exemple",
            "token_type": "Bearer",
            "user": {
                "id": 1,
                "nom": "Jean Dupont",
                "email": "jean@example.com",
                "numero": "0102030405",
                "adresse": "Abidjan, Cocody",
                "role": "client",
                "statut": "actif",
                "email_verified_at": "2024-01-01T10:00:00.000000Z",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        }
    }
    ```

### Déconnexion (Protégé)
*   **Endpoint** : `POST /logout`
*   **Headers** : `Authorization: Bearer <access_token>`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Successfully logged out.",
        "data": []
    }
    ```

### Profil Utilisateur (Protégé)
*   **Endpoint** : `GET /user`
*   **Headers** : `Authorization: Bearer <access_token>`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "User profile retrieved successfully.",
        "data": {
            "id": 1,
            "nom": "Jean Dupont",
            "email": "jean@example.com",
            "numero": "0102030405",
            "adresse": "Abidjan, Cocody",
            "role": "client",
            "statut": "actif",
            "email_verified_at": "2024-01-01T10:00:00.000000Z",
            "created_at": "2024-01-01T12:00:00.000000Z",
            "updated_at": "2024-01-01T12:00:00.000000Z"
        }
    }
    ```

---

## 2. Données de Référence (Magasins & Services)

### Types de Magasin
*   **Endpoint** : `GET /types-magasin`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Types de magasin récupérés avec succès.",
        "data": [
            {
                "id": 1,
                "nom": "Supermarché",
                "icon": "url_icon.png",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            },
            {
                "id": 2,
                "nom": "Boulangerie",
                "icon": "url_icon2.png",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        ]
    }
    ```

### Types de Service
*   **Endpoint** : `GET /types-services`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Types de service récupérés avec succès.",
        "data": [
            {
                "id": 1,
                "nom": "Nettoyage",
                "icon": "url_icon.png",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            },
            {
                "id": 2,
                "nom": "Plomberie",
                "icon": "url_icon2.png",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        ]
    }
    ```

---

## 3. Services & Offres

### Liste des Services
*   **Endpoint** : `GET /services`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Services récupérés avec succès.",
        "data": [
            {
                "id": 1,
                "nom": "Ménage à domicile",
                "detail": "Service complet de nettoyage.",
                "prix": 5000.00,
                "est_apartir_de": true,
                "image": "url_image.jpg",
                "type_service_id": 1,
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z",
                "type_service": {
                    "id": 1,
                    "nom": "Nettoyage",
                    "icon": "url_icon.png",
                    "statut": "actif",
                    "created_at": "2024-01-01T12:00:00.000000Z",
                    "updated_at": "2024-01-01T12:00:00.000000Z"
                }
            }
        ]
    }
    ```

### Détail d'un Service
*   **Endpoint** : `GET /services/{id}`
*   **Exemple** : `/services/1`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Détails du service récupérés avec succès.",
        "data": {
            "id": 1,
            "nom": "Ménage à domicile",
            "detail": "Service complet de nettoyage.",
            "prix": 5000.00,
            "est_apartir_de": true,
            "image": "url_image.jpg",
            "type_service_id": 1,
            "statut": "actif",
            "created_at": "2024-01-01T12:00:00.000000Z",
            "updated_at": "2024-01-01T12:00:00.000000Z",
            "type_service": {
                "id": 1,
                "nom": "Nettoyage",
                "icon": "url_icon.png",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            },
            "service_offres": [
                {
                    "id": 1,
                    "nom": "Ménage Express",
                    "detail": "2h de ménage",
                    "prix": 2000.00,
                    "service_id": 1,
                    "image": "url_image_offre.jpg",
                    "statut": "actif",
                    "created_at": "2024-01-01T12:00:00.000000Z",
                    "updated_at": "2024-01-01T12:00:00.000000Z"
                }
            ]
        }
    }
    ```

### Offres d'un Service
*   **Endpoint** : `GET /services/{id}/offres`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Offres du service récupérées avec succès.",
        "data": [
            {
                "id": 1,
                "nom": "Ménage Express",
                "detail": "2h de ménage",
                "prix": 2000.00,
                "service_id": 1,
                "image": "url_image_offre.jpg",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        ]
    }
    ```

---

## 4. Produits (Magasin)

### Liste des Produits
*   **Endpoint** : `GET /magasin-produits`
*   **Paramètres Optionnels (Query)** :
    *   `type_magasin_id` : Filtrer par type de magasin (ex: `?type_magasin_id=1`)
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Produits récupérés avec succès.",
        "data": [
            {
                "id": 1,
                "nom": "Pain Baguette",
                "detail": "Pain frais du jour",
                "prix": 150.00,
                "quantite": 50,
                "image": "url_pain.jpg",
                "type_magasin_id": 2,
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z",
                "type_magasin": {
                    "id": 2,
                    "nom": "Boulangerie",
                    "icon": "url_icon.png",
                    "statut": "actif",
                    "created_at": "2024-01-01T12:00:00.000000Z",
                    "updated_at": "2024-01-01T12:00:00.000000Z"
                }
            }
        ]
    }
    ```

### Produits par Type de Magasin
*   **Endpoint** : `GET /types-magasin/{id}/produits`
*   **Réponse Succès** : Retourne la liste des produits pour ce type de magasin spécifique (même format que ci-dessus).

---

## 5. Commandes (Achats Magasin) - Protégé
Nécessite Header `Authorization: Bearer <token>`

### Liste des Commandes
*   **Endpoint** : `GET /commandes`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Commandes récupérées avec succès.",
        "data": [
            {
                "id": 10,
                "user_id": 1,
                "montant_total": 800.00,
                "total_produits": 3,
                "adresse_livraison": "Cocody, Rue des Jardins",
                "nom_client": "Jean Dupont",
                "numero_client": "0102030405",
                "statut": "en_attente",
                "created_at": "2024-01-01T14:00:00.000000Z",
                "updated_at": "2024-01-01T14:00:00.000000Z",
                "commande_lignes": [
                    {
                        "id": 1,
                        "commande_magasin_id": 10,
                        "produit_id": 1,
                        "quantite": 2,
                        "prix_unitaire": 150.00,
                        "created_at": "2024-01-01T14:00:00.000000Z",
                        "updated_at": "2024-01-01T14:00:00.000000Z",
                        "produit": {
                            "id": 1,
                            "nom": "Pain Baguette",
                            "detail": "Pain frais",
                            "prix": 150.00,
                            "image": "url.jpg",
                            "quantite": 50,
                            "type_magasin_id": 2,
                            "statut": "actif",
                            "created_at": "2024-01-01T12:00:00.000000Z",
                            "updated_at": "2024-01-01T12:00:00.000000Z"
                        }
                    },
                    {
                        "id": 2,
                        "commande_magasin_id": 10,
                        "produit_id": 5,
                        "quantite": 1,
                        "prix_unitaire": 500.00,
                        "created_at": "2024-01-01T14:00:00.000000Z",
                        "updated_at": "2024-01-01T14:00:00.000000Z",
                        "produit": {
                             "id": 5,
                             "nom": "Autre Produit",
                             "prix": 500.00,
                             "quantite": 10,
                             "type_magasin_id": 1,
                             "statut": "actif",
                             "created_at": "2024-01-01T12:00:00.000000Z",
                             "updated_at": "2024-01-01T12:00:00.000000Z"
                        }
                    }
                ]
            }
        ]
    }
    ```

### Créer une Commande
*   **Endpoint** : `POST /commandes`
*   **Body (JSON)** :
    ```json
    {
        "adresse_livraison": "Cocody, Rue des Jardins",
        "produits": [
            {
                "produit_id": 1,
                "quantite": 2,
                "prix_unitaire": 150.00
            },
            {
                "produit_id": 5,
                "quantite": 1,
                "prix_unitaire": 500.00
            }
        ]
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Commande créée avec succès.",
        "data": {
            "id": 10,
            "user_id": 1,
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "adresse_livraison": "Cocody, Rue des Jardins",
            "statut": "en_attente",
            "montant_total": 800.00,
            "total_produits": 3,
            "created_at": "2024-01-01T14:00:00.000000Z",
            "updated_at": "2024-01-01T14:00:00.000000Z",
            "commande_lignes": [
                {
                    "id": 1,
                    "commande_magasin_id": 10,
                    "produit_id": 1,
                    "quantite": 2,
                    "prix_unitaire": 150.00,
                    "created_at": "2024-01-01T14:00:00.000000Z",
                    "updated_at": "2024-01-01T14:00:00.000000Z"
                },
                {
                    "id": 2,
                    "commande_magasin_id": 10,
                    "produit_id": 5,
                    "quantite": 1,
                    "prix_unitaire": 500.00,
                    "created_at": "2024-01-01T14:00:00.000000Z",
                    "updated_at": "2024-01-01T14:00:00.000000Z"
                }
            ]
        }
    }
    ```

### Détail Commande
*   **Endpoint** : `GET /commandes/{id}`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Détails de la commande récupérés avec succès.",
        "data": {
            "id": 10,
            "user_id": 1,
            "montant_total": 800.00,
            "total_produits": 3,
            "adresse_livraison": "Cocody, Rue des Jardins",
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "statut": "en_attente",
            "created_at": "2024-01-01T14:00:00.000000Z",
            "updated_at": "2024-01-01T14:00:00.000000Z",
            "commande_lignes": [
                {
                    "id": 1,
                    "commande_magasin_id": 10,
                    "produit_id": 1,
                    "quantite": 2,
                    "prix_unitaire": 150.00,
                    "created_at": "2024-01-01T14:00:00.000000Z",
                    "updated_at": "2024-01-01T14:00:00.000000Z",
                    "produit": {
                        "id": 1,
                        "nom": "Pain Baguette",
                        "detail": "Pain frais",
                        "prix": 150.00,
                        "quantite": 50,
                        "image": "url.jpg",
                        "type_magasin_id": 2,
                        "statut": "actif",
                        "created_at": "2024-01-01T12:00:00.000000Z",
                        "updated_at": "2024-01-01T12:00:00.000000Z"
                    }
                }
            ]
        }
    }
    ```

### Modifier Commande
*   **Endpoint** : `PUT /commandes/{id}`
*   **Body (JSON)** :
    ```json
    {
        "adresse_livraison": "Nouvelle adresse",
        "statut": "annulé" // Si autorisé
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Commande mise à jour avec succès.",
        "data": {
            "id": 10,
            "user_id": 1,
            "montant_total": 800.00,
            "total_produits": 3,
            "adresse_livraison": "Nouvelle adresse",
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "statut": "annulé",
            "created_at": "2024-01-01T14:00:00.000000Z",
            "updated_at": "2024-01-01T15:00:00.000000Z"
        }
    }
    ```

### Supprimer Commande
*   **Endpoint** : `DELETE /commandes/{id}`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Commande supprimée avec succès.",
        "data": []
    }
    ```

---

## 6. Prestations (Demandes de Service) - Protégé
Nécessite Header `Authorization: Bearer <token>`

### Liste des Prestations
*   **Endpoint** : `GET /prestations`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Prestations récupérées avec succès.",
        "data": [
            {
                "id": 5,
                "user_id": 1,
                "service_id": 1,
                "service_offre_id": 2,
                "prix": 5000.00,
                "quantite": 1,
                "adresse_livraison": "Marcory, Zone 4",
                "nom_client": "Jean Dupont",
                "numero_client": "0102030405",
                "statut": "en_attente",
                "created_at": "2024-01-01T15:00:00.000000Z",
                "updated_at": "2024-01-01T15:00:00.000000Z",
                "service": {
                    "id": 1,
                    "nom": "Ménage à domicile",
                    "detail": "Service complet...",
                    "prix": 5000.00,
                    "est_apartir_de": true,
                    "image": "url.jpg",
                    "type_service_id": 1,
                    "statut": "actif",
                    "created_at": "2024-01-01T12:00:00.000000Z",
                    "updated_at": "2024-01-01T12:00:00.000000Z"
                },
                "service_offre": {
                    "id": 2,
                    "nom": "Offre Spéciale",
                    "detail": "Offre detail",
                    "prix": 5000.00,
                    "service_id": 1,
                    "image": "url.jpg",
                    "statut": "actif",
                    "created_at": "2024-01-01T12:00:00.000000Z",
                    "updated_at": "2024-01-01T12:00:00.000000Z"
                }
            }
        ]
    }
    ```

### Créer une Demande de Prestation
*   **Endpoint** : `POST /prestations`
*   **Body (JSON)** :
    ```json
    {
        "service_id": 1,
        "service_offre_id": 2, // Optionnel (null si pas d'offre spécifique)
        "prix": 5000.00,
        "quantite": 1,
        "adresse_livraison": "Marcory, Zone 4"
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Prestation créée avec succès.",
        "data": {
            "id": 5,
            "user_id": 1,
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "service_id": 1,
            "service_offre_id": 2,
            "prix": 5000.00,
            "quantite": 1,
            "adresse_livraison": "Marcory, Zone 4",
            "statut": "en_attente",
            "created_at": "2024-01-01T15:00:00.000000Z",
            "updated_at": "2024-01-01T15:00:00.000000Z"
        }
    }
    ```

### Détail Prestation
*   **Endpoint** : `GET /prestations/{id}`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Détails de la prestation récupérés avec succès.",
        "data": {
            "id": 5,
            "user_id": 1,
            "service_id": 1,
            "service_offre_id": 2,
            "prix": 5000.00,
            "quantite": 1,
            "adresse_livraison": "Marcory, Zone 4",
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "statut": "en_attente",
            "created_at": "2024-01-01T15:00:00.000000Z",
            "updated_at": "2024-01-01T15:00:00.000000Z",
            "service": {
                "id": 1,
                "nom": "Ménage à domicile",
                "detail": "Service complet...",
                "prix": 5000.00,
                "est_apartir_de": true,
                "image": "url.jpg",
                "type_service_id": 1,
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            },
            "service_offre": {
                "id": 2,
                "nom": "Offre Spéciale",
                "detail": "Offre detail",
                "prix": 5000.00,
                "service_id": 1,
                "image": "url.jpg",
                "statut": "actif",
                "created_at": "2024-01-01T12:00:00.000000Z",
                "updated_at": "2024-01-01T12:00:00.000000Z"
            }
        }
    }
    ```

### Modifier Prestation
*   **Endpoint** : `PUT /prestations/{id}`
*   **Body (JSON)** :
    ```json
    {
        "adresse_livraison": "Nouvelle adresse",
        "date_prestation": "2024-01-01" // Si applicable
    }
    ```
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Prestation mise à jour avec succès.",
        "data": {
            "id": 5,
            "user_id": 1,
            "service_id": 1,
            "service_offre_id": 2,
            "prix": 5000.00,
            "quantite": 1,
            "adresse_livraison": "Nouvelle adresse",
            "nom_client": "Jean Dupont",
            "numero_client": "0102030405",
            "statut": "en_attente",
            "created_at": "2024-01-01T15:00:00.000000Z",
            "updated_at": "2024-01-01T16:00:00.000000Z"
        }
    }
    ```

### Supprimer Prestation
*   **Endpoint** : `DELETE /prestations/{id}`
*   **Réponse Succès** :
    ```json
    {
        "status": true,
        "message": "Prestation supprimée avec succès.",
        "data": []
    }
    ```
