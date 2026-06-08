<?php

namespace Database\Seeders;

use App\Models\CommandeLigne;
use App\Models\CommandesMagasin;
use App\Models\Magasin;
use App\Models\MagasinProduit;
use App\Models\Paiement;
use App\Models\Prestation;
use App\Models\Service;
use App\Models\ServiceOffre;
use App\Models\TypeMagasin;
use App\Models\TypeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Aligné sur service.md :
 * - (TYPE SERVICE) → type_services
 * - (SERVICE)      → services (une ligne par prestation marquée)
 * - Lignes sans (SERVICE) mais tarifs / tableau → service_offres liées au service parent indiqué dans le doc
 */
class ChapServiceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->clearCatalogue();

        $this->seedLocationVehicules();
        $this->seedPressing();
        $this->seedDemenagement();
        $this->seedEntretien();
        $this->seedNettoyage();
        $this->seedMenuiserie();
        $this->seedElectricite();
        $this->seedPlomberie();
        $this->seedMecanique();
        $this->seedRemorquage();
        $this->seedPeinture();
        $this->seedLivraison();
        $this->seedFerronnerie();
        $this->seedDecoration();
        $this->seedLocationMaterielsCeremonie();
        $this->seedOrganisationCeremonie();
        $this->seedTypesMagasin();
        $this->seedMagasinsEtProduits();
    }

    private function clearCatalogue(): void
    {
        DB::transaction(function () {
            Prestation::query()->delete();
            CommandeLigne::query()->delete();
            CommandesMagasin::query()->delete();
            Paiement::query()->delete();
            ServiceOffre::query()->delete();
            Service::query()->delete();
            TypeService::query()->delete();
            MagasinProduit::query()->delete();
            Magasin::query()->delete();
            TypeMagasin::query()->delete();
        });
    }

    private function createTypeService(string $nom, ?string $detail = null, ?string $icon = null): TypeService
    {
        return TypeService::create([
            'nom' => $nom,
            'icon' => $icon,
            'detail' => $detail !== null && $detail !== '' ? trim($detail) : null,
            'statut' => 'actif',
        ]);
    }

    private function createService(
        TypeService $type,
        string $nom,
        ?string $detail = null,
        float $prix = 0,
        bool $estApartirDe = true,
        ?string $accroche = null,
        ?string $image = null
    ): Service {
        return Service::create([
            'nom' => $nom,
            'detail' => $detail !== null && $detail !== '' ? trim($detail) : null,
            'accroche' => $accroche !== null && $accroche !== '' ? trim($accroche) : null,
            'prix' => $prix,
            'est_apartir_de' => $estApartirDe,
            'image' => $image !== null && $image !== '' ? trim($image) : null,
            'type_service_id' => $type->id,
            'statut' => 'actif',
        ]);
    }

    /**
     * @param  list<array{nom: string, detail?: ?string, prix?: float}>  $offres
     */
    private function attachOffres(Service $service, array $offres): void
    {
        foreach ($offres as $o) {
            ServiceOffre::create([
                'nom' => $o['nom'],
                'detail' => $o['detail'] ?? null,
                'prix' => $o['prix'] ?? 0,
                'service_id' => $service->id,
                'image' => null,
                'statut' => 'actif',
            ]);
        }
    }

    private function seedLocationVehicules(): void
    {
        $type = $this->createTypeService('Location de véhicules', null, 'location_vehicules');
        $this->createService(
            $type,
            'Location pour séjour',
            null,
            0,
            true,
            'Louez à la journée, à la semaine ou au mois.',
            'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&w=800&q=80'
        );
        $this->createService(
            $type,
            'Location pour mariage',
            null,
            0,
            true,
            'Rendez votre jour unique avec des véhicules élégants.',
            'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&w=800&q=80'
        );
        $this->createService(
            $type,
            'Location pour tout type d\'événement',
            null,
            0,
            true,
            'Sorties, cérémonies, voyages, tournages, et plus encore.',
            'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&w=800&q=80'
        );
        $this->createService(
            $type,
            'Location pour transport de marchandises',
            null,
            0,
            true,
            'Camions et utilitaires pour vos besoins professionnels ou personnels.',
            'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&w=800&q=80'
        );
    }

    private function seedPressing(): void
    {
        $detailTypePressing = <<<'TXT'
NB : ramassage et livraison gratuits à partir de 5 000 F à Abidjan.
Livraison après 5h du ramassage
Ramassage sur Cocody et Bingerville chaque lundi et jeudi
Ramassage sur Marcory et Treichville chaque mardi et vendredi
Ramassage sur Yopougon chaque mercredi et samedi
TXT;

        $type = $this->createTypeService('Pressing', trim($detailTypePressing), 'pressing');

        $lavage = $this->createService(
            $type,
            'Lavage, séchage, repassage et parfumage',
            null,
            0,
            true,
            'Formule complète : lavage, séchage, repassage et finition.'
        );
        $this->attachOffres($lavage, [
            ['nom' => 'Tarif : drap et serviette simple', 'detail' => '100 F / Kg', 'prix' => 100],
            ['nom' => 'Blouson', 'detail' => '1 blouson / 500 F', 'prix' => 500],
        ]);

        $this->createService($type, '15 habits à 5.000 FCFA', null, 5000, false, 'Forfait au meilleur rapport quantité / prix.');
        $this->createService($type, '10 habits à 4.000 FCFA', null, 4000, false, 'Idéal pour un panier moyen.');
        $this->createService($type, '5 habits à 2.500 FCFA', null, 2500, false, 'Petit volume, prix tout compris.');

        foreach ($this->tarifsTableau() as $row) {
            $this->createService(
                $type,
                $row['nom'],
                null,
                $row['prix'],
                false,
                'Prix à la pièce, selon étiquette et état.'
            );
        }
    }

    /**
     * @return list<array{nom: string, detail: string, prix: float}>
     */
    private function tarifsTableau(): array
    {
        return [
            ['nom' => 'Pantalon', 'detail' => '700f - 1.000f', 'prix' => 700],
            ['nom' => 'Jean', 'detail' => '700f', 'prix' => 700],
            ['nom' => 'Tee-shirt', 'detail' => '500f', 'prix' => 500],
            ['nom' => 'Polo', 'detail' => '700f', 'prix' => 700],
            ['nom' => 'Costume (2 pièces)', 'detail' => '2.000f - 3.000f', 'prix' => 2000],
            ['nom' => 'Manteau', 'detail' => '2.500f', 'prix' => 2500],
            ['nom' => 'Chemise', 'detail' => '700f - 1.000f', 'prix' => 700],
            ['nom' => 'Culotte', 'detail' => '500f', 'prix' => 500],
            ['nom' => 'Chaussure', 'detail' => '1.500f - 2.500f', 'prix' => 1500],
            ['nom' => 'Robe de mariage', 'detail' => '10.000f - 25.000f', 'prix' => 10000],
            ['nom' => 'Sous corps', 'detail' => '500f', 'prix' => 500],
            ['nom' => 'Couette', 'detail' => '4.000f', 'prix' => 4000],
            ['nom' => 'Caleçon', 'detail' => '500f', 'prix' => 500],
            ['nom' => 'Tunique', 'detail' => '2.000f - 2.500f', 'prix' => 2000],
            ['nom' => 'Veste simple', 'detail' => '1.500f - 5.000f', 'prix' => 1500],
            ['nom' => 'Rideaux', 'detail' => '1.500f - 5.000f', 'prix' => 1500],
            ['nom' => 'Draps + les 02 tais', 'detail' => '1.000f', 'prix' => 1000],
            ['nom' => 'Complet treillis', 'detail' => '2.000f', 'prix' => 2000],
            ['nom' => 'Cousin', 'detail' => '1.500f', 'prix' => 1500],
            ['nom' => 'Sac', 'detail' => '1.000f - 5.000f', 'prix' => 1000],
            ['nom' => 'Moquette', 'detail' => '3.000f/m²', 'prix' => 3000],
            ['nom' => 'Casquette', 'detail' => '500f', 'prix' => 500],
            ['nom' => 'Blouse', 'detail' => '1.000f - 1.500f', 'prix' => 1000],
            ['nom' => 'Serviette', 'detail' => '1.000f - 3.000f', 'prix' => 1000],
            ['nom' => 'Chemisier', 'detail' => '1.000f', 'prix' => 1000],
            ['nom' => 'Boubou', 'detail' => '1.000f - 1.500f', 'prix' => 1000],
            ['nom' => 'Jupe', 'detail' => '700f', 'prix' => 700],
            ['nom' => 'Pagne tissé', 'detail' => '2.500f - 10.000f', 'prix' => 2500],
            ['nom' => 'Bassin homme + amidon', 'detail' => '2.500f', 'prix' => 2500],
            ['nom' => 'Bassin homme sans amidon', 'detail' => '2.000f', 'prix' => 2000],
            ['nom' => 'Bassin femme + amidon', 'detail' => '3.000f', 'prix' => 3000],
            ['nom' => 'Bassin femme sans amidon', 'detail' => '2.500f', 'prix' => 2500],
            ['nom' => 'Complet maxi pagne', 'detail' => '2.500f', 'prix' => 2500],
            ['nom' => 'Repassage simple', 'detail' => '200f - 700f', 'prix' => 200],
            ['nom' => 'Amidonage simple', 'detail' => '500f l\'unité', 'prix' => 500],
            ['nom' => 'Amidonage + repassage', 'detail' => '1.000f', 'prix' => 1000],
        ];
    }

    private function seedDemenagement(): void
    {
        $type = $this->createTypeService('Déménagement', null, 'demenagement');
        $this->createService($type, 'Pour tout sorte de déménagement', null, 0, true, 'Maison, bureau ou local — transport et manutention.');
    }

    private function seedEntretien(): void
    {
        $type = $this->createTypeService('Entretien', null, 'entretien');
        $this->createService($type, 'Pour une entreprise ou centre commercial', null, 0, true, 'Nettoyage et entretien régulier de surfaces professionnelles.');
        $this->createService($type, 'Pour un établissement', null, 0, true, 'Écoles, cliniques, bureaux — prestations sur mesure.');
        $this->createService($type, 'Pour une nouvelle maison', null, 0, true, 'Remise en état après travaux ou emménagement.');
        $this->createService($type, 'Pour tout sorte d\'entretien', null, 0, true, 'Intervention ponctuelle ou contrat annuel.');
    }

    private function seedNettoyage(): void
    {
        $type = $this->createTypeService('Nettoyage', null, 'nettoyage');
        $this->createService($type, 'Nettoyage de gazon', null, 0, true, 'Tonte, bordures et ramassage pour un jardin net.');
        $this->createService($type, 'Taillage de fleurs', null, 0, true, 'Entretien des massifs et haies.');
    }

    private function seedMenuiserie(): void
    {
        $type = $this->createTypeService('Menuiserie', null, 'menuiserie');
        $this->createService($type, 'Besoin d\'un menuisier simple', null, 0, true, 'Petites réparations bois, portes et fenêtres.');
        $this->createService($type, 'Besoin d\'un menuisier pour tout sorte de meuble', null, 0, true, 'Dressing, étagères, cuisines sur mesure.');
        $this->createService($type, 'Besoin d\'un ou des menuisiers pour un bâtiment entier (nouveau)', null, 0, true, 'Chantier neuf et gros volume — équipe dédiée.');
    }

    private function seedElectricite(): void
    {
        $type = $this->createTypeService('Électricité', null, 'electricite');
        $this->createService($type, 'Besoin d\'un électricien pour une panne', null, 0, true, 'Dépannage rapide, diagnostic et mise en conformité.');
        $this->createService($type, 'Besoin d\'un électricien pour une installation', null, 0, true, 'Tableaux, prises, éclairage et équipements.');
        $this->createService($type, 'Besoin d\'un électricien en bâtiment', null, 0, true, 'Chantiers neufs et rénovations complètes.');
    }

    private function seedPlomberie(): void
    {
        $type = $this->createTypeService('Plomberie', null, 'plomberie');
        $this->createService($type, 'Besoin d\'un plombier pour une panne', null, 0, true, 'Fuites, WC, chauffe-eau — intervention rapide.');
        $this->createService($type, 'Besoin d\'un plombier pour une canalisation', null, 0, true, 'Débouchage, réparation et remplacement.');
        $this->createService($type, 'Besoin d\'un ou des plombiers pour bâtiment', null, 0, true, 'Chantiers collectifs et résidentiels.');
    }

    private function seedMecanique(): void
    {
        $type = $this->createTypeService('Mécanique', null, 'mecanique');
        $this->createService($type, 'Besoin d\'un mécanicien', null, 0, true, 'Révision, freinage, pneus et diagnostic moteur.');
    }

    private function seedRemorquage(): void
    {
        $type = $this->createTypeService('Remorquage', null, 'remorquage');
        $this->createService($type, 'Besoin d\'un service de remorquage', null, 0, true, 'Remorquage 24h/24, véhicule léger et utilitaire.');
    }

    private function seedPeinture(): void
    {
        $type = $this->createTypeService('Peinture', null, 'peinture');
        $this->createService($type, 'Besoin d\'un peintre', null, 0, true, 'Murs, plafonds et boiseries — finitions soignées.');
        $this->createService($type, 'Besoin d\'un peintre en bâtiment', null, 0, true, 'Chantiers neufs et rénovations de grande surface.');
    }

    private function seedLivraison(): void
    {
        $type = $this->createTypeService('Livraison', null, 'livraison');
        $this->createService($type, 'Besoin de tout sorte de service de livraison', null, 0, true, 'Colis, courses et dernier kilomètre.');
    }

    private function seedFerronnerie(): void
    {
        $type = $this->createTypeService('Ferronnerie', null, 'ferronnerie');
        $this->createService($type, 'Besoin d\'un ferronnier simple', null, 0, true, 'Petites soudures, grilles et réparations.');
        $this->createService($type, 'Besoin d\'un ferronnier pour portails, portes en fer, fenêtres en fer etc', null, 0, true, 'Fabrication et pose sur mesure.');
        $this->createService($type, 'Besoin d\'un ferronnier en bâtiment', null, 0, true, 'Chantiers structure métallique et garde-corps.');
    }

    private function seedDecoration(): void
    {
        $type = $this->createTypeService('Décoration', null, 'decoration');
        $this->createService($type, 'Besoin de tout sorte de décoration événementielle', null, 0, true, 'Scénographie, fleurs et lumière pour vos fêtes.');
    }

    private function seedLocationMaterielsCeremonie(): void
    {
        $type = $this->createTypeService('Location de matériels de cérémonie', null, 'location_materiels_ceremonie');
        $this->createService($type, 'Chaises', null, 0, true, 'Chaises pliantes ou napoléon pour vos invités.');
        $this->createService($type, 'Bâche', null, 0, true, 'Protection et tentes pour extérieur.');
        $this->createService($type, 'Tréteaux', null, 0, true, 'Structures et tables de service.');
        $this->createService($type, 'Sonorisation', null, 0, true, 'Micros, enceintes et régie légère.');
        $this->createService($type, 'Assiettes cassables', null, 0, true, 'Vaisselle pour réception et restauration.');
        $this->createService($type, 'etc', null, 0, true, 'Demandez d’autres matériels — devis sur mesure.');
    }

    private function seedOrganisationCeremonie(): void
    {
        $type = $this->createTypeService('Organisation de cérémonie', null, 'organisation_ceremonie');
        $this->createService($type, 'Tout sorte d\'organisation de cérémonies', null, 0, true, 'Mariages, baptêmes, anniversaires — coordination clé en main.');
    }

    /**
     * Catégories de magasins (clés d’icône côté app Flutter, ou URL si https).
     *
     * @return void
     */
    private function seedTypesMagasin(): void
    {
        $rows = [
            ['nom' => 'Supermarché', 'icon' => 'supermarche'],
            ['nom' => 'Marché Africain', 'icon' => 'marche_africain'],
            ['nom' => 'Quincaillerie', 'icon' => 'quincaillerie'],
            ['nom' => 'Poissonnerie et viande', 'icon' => 'poissonnerie_viande'],
            ['nom' => 'Cosmétiques', 'icon' => 'cosmetiques'],
            ['nom' => 'Équipement de sport', 'icon' => 'equipement_sport'],
            ['nom' => 'Accessoires de véhicule', 'icon' => 'accessoires_vehicule'],
            ['nom' => 'Pâtisserie', 'icon' => 'patisserie'],
            ['nom' => 'Librairie', 'icon' => 'librairie'],
            ['nom' => 'Électro-ménager', 'icon' => 'electromenager'],
            ['nom' => 'Appareil électronique', 'icon' => 'appareil_electronique'],
            ['nom' => 'Prêt à porter', 'icon' => 'pret_a_porter'],
        ];

        foreach ($rows as $row) {
            TypeMagasin::create([
                'nom' => $row['nom'],
                'icon' => $row['icon'],
                'statut' => 'actif',
            ]);
        }
    }

    /**
     * Pour chaque type de magasin : 2 points de vente + 3 produits chacun (prix en FCFA).
     */
    private function seedMagasinsEtProduits(): void
    {
        $types = TypeMagasin::query()->orderBy('id')->get();

        foreach ($types as $type) {
            $magasinA = Magasin::create([
                'type_magasin_id' => $type->id,
                'nom' => $type->nom.' — Hyper centre',
                'logo' => null,
                'statut' => 'actif',
            ]);
            $magasinB = Magasin::create([
                'type_magasin_id' => $type->id,
                'nom' => $type->nom.' — Corner express',
                'logo' => null,
                'statut' => 'actif',
            ]);

            $six = $this->demoProduitsPourTypeIcon((string) $type->icon);
            $chunks = array_chunk($six, 3);

            foreach ($chunks[0] as $p) {
                MagasinProduit::create([
                    'nom' => $p['nom'],
                    'detail' => $p['detail'] ?? null,
                    'prix' => $p['prix'],
                    'quantite' => $p['quantite'],
                    'image' => $p['image'] ?? null,
                    'magasin_id' => $magasinA->id,
                    'statut' => 'actif',
                ]);
            }
            foreach ($chunks[1] as $p) {
                MagasinProduit::create([
                    'nom' => $p['nom'],
                    'detail' => $p['detail'] ?? null,
                    'prix' => $p['prix'],
                    'quantite' => $p['quantite'],
                    'image' => $p['image'] ?? null,
                    'magasin_id' => $magasinB->id,
                    'statut' => 'actif',
                ]);
            }
        }
    }

    /**
     * @return list<array{nom: string, detail?: string, prix: float, quantite: int, image?: string|null}>
     */
    private function demoProduitsPourTypeIcon(string $icon): array
    {
        $catalogues = [
            'supermarche' => [
                ['nom' => 'Eau minérale 1,5 L x6', 'detail' => 'Pack famille', 'prix' => 2500, 'quantite' => 120],
                ['nom' => 'Riz parfumé 5 kg', 'detail' => 'Grain long', 'prix' => 15000, 'quantite' => 45],
                ['nom' => 'Huile végétale 1 L', 'detail' => null, 'prix' => 1800, 'quantite' => 80],
                ['nom' => 'Lait UHT 1 L', 'detail' => 'Entier', 'prix' => 900, 'quantite' => 200],
                ['nom' => 'Café moulu 250 g', 'detail' => null, 'prix' => 3500, 'quantite' => 60],
                ['nom' => 'Pâtes 500 g', 'detail' => 'Coquillettes', 'prix' => 800, 'quantite' => 100],
            ],
            'marche_africain' => [
                ['nom' => 'Igname (kg)', 'detail' => 'Au choix', 'prix' => 600, 'quantite' => 300],
                ['nom' => 'Plantain mûr (kg)', 'detail' => null, 'prix' => 500, 'quantite' => 250],
                ['nom' => 'Gombo (kg)', 'detail' => null, 'prix' => 800, 'quantite' => 80],
                ['nom' => 'Piment (kg)', 'detail' => 'Fort', 'prix' => 1200, 'quantite' => 40],
                ['nom' => 'Épinards frais (botte)', 'detail' => null, 'prix' => 300, 'quantite' => 90],
                ['nom' => 'Tomates (kg)', 'detail' => null, 'prix' => 700, 'quantite' => 120],
            ],
            'quincaillerie' => [
                ['nom' => 'Marteau menuisier', 'detail' => 'Manche bois', 'prix' => 4500, 'quantite' => 25],
                ['nom' => 'Tournevis jeu 6 pcs', 'detail' => null, 'prix' => 3500, 'quantite' => 40],
                ['nom' => 'Vis & chevilles assortiment', 'detail' => 'Boîte 200 pcs', 'prix' => 5500, 'quantite' => 30],
                ['nom' => 'Peinture acrylique 10 L', 'detail' => 'Blanc', 'prix' => 28000, 'quantite' => 12],
                ['nom' => 'Ruban adhésif large', 'detail' => '50 m', 'prix' => 2500, 'quantite' => 50],
                ['nom' => 'Serre-joints 60 cm', 'detail' => null, 'prix' => 8500, 'quantite' => 15],
            ],
            'poissonnerie_viande' => [
                ['nom' => 'Poisson capitaine (kg)', 'detail' => 'Pêche du jour', 'prix' => 4500, 'quantite' => 40],
                ['nom' => 'Crevettes fraîches (kg)', 'detail' => null, 'prix' => 12000, 'quantite' => 15],
                ['nom' => 'Filet de bœuf (kg)', 'detail' => null, 'prix' => 5500, 'quantite' => 35],
                ['nom' => 'Poulet entier', 'detail' => 'À la pièce', 'prix' => 3500, 'quantite' => 60],
                ['nom' => 'Agneau (kg)', 'detail' => 'Découpe', 'prix' => 6000, 'quantite' => 20],
                ['nom' => 'Sardines fraîches (kg)', 'detail' => null, 'prix' => 2000, 'quantite' => 25],
            ],
            'cosmetiques' => [
                ['nom' => 'Crème hydratante 200 ml', 'detail' => 'Peaux sensibles', 'prix' => 7500, 'quantite' => 50],
                ['nom' => 'Huile capillaire 100 ml', 'detail' => null, 'prix' => 4500, 'quantite' => 70],
                ['nom' => 'Savon doux x3', 'detail' => 'Lot', 'prix' => 2000, 'quantite' => 100],
                ['nom' => 'Masque visage', 'detail' => 'Argile', 'prix' => 3500, 'quantite' => 40],
                ['nom' => 'Baume à lèvres', 'detail' => null, 'prix' => 1500, 'quantite' => 80],
                ['nom' => 'Gel douche 400 ml', 'detail' => 'Parfum neutre', 'prix' => 3200, 'quantite' => 55],
            ],
            'equipement_sport' => [
                ['nom' => 'Ballon football T5', 'detail' => 'Cuir synthétique', 'prix' => 12000, 'quantite' => 30],
                ['nom' => 'Chaussures running', 'detail' => 'Pointure au choix', 'prix' => 45000, 'quantite' => 20],
                ['nom' => 'Corde à sauter', 'detail' => 'Réglable', 'prix' => 3500, 'quantite' => 45],
                ['nom' => 'Haltères 2 x 5 kg', 'detail' => null, 'prix' => 18000, 'quantite' => 15],
                ['nom' => 'Tapis de yoga', 'detail' => '6 mm', 'prix' => 8500, 'quantite' => 25],
                ['nom' => 'Gourde sport 750 ml', 'detail' => null, 'prix' => 2500, 'quantite' => 60],
            ],
            'accessoires_vehicule' => [
                ['nom' => 'Câble démarrage', 'detail' => '600 A', 'prix' => 15000, 'quantite' => 20],
                ['nom' => 'Chargeur allume-cigare USB', 'detail' => '2 ports', 'prix' => 3500, 'quantite' => 50],
                ['nom' => 'Tapis de sol universels x4', 'detail' => null, 'prix' => 12000, 'quantite' => 30],
                ['nom' => 'Liquide lave-glace 5 L', 'detail' => null, 'prix' => 4000, 'quantite' => 40],
                ['nom' => 'Pompe à vélo portable', 'detail' => null, 'prix' => 5500, 'quantite' => 25],
                ['nom' => 'Organiseur siège arrière', 'detail' => null, 'prix' => 9000, 'quantite' => 18],
            ],
            'patisserie' => [
                ['nom' => 'Gâteau anniversaire 8 parts', 'detail' => 'Chocolat', 'prix' => 18000, 'quantite' => 10],
                ['nom' => 'Croissants x6', 'detail' => 'Beurre', 'prix' => 3500, 'quantite' => 25],
                ['nom' => 'Éclair café x4', 'detail' => null, 'prix' => 4000, 'quantite' => 20],
                ['nom' => 'Tarte aux fruits', 'detail' => 'Grande', 'prix' => 22000, 'quantite' => 8],
                ['nom' => 'Pain de mie tranché', 'detail' => '500 g', 'prix' => 1200, 'quantite' => 40],
                ['nom' => 'Cupcakes x6', 'detail' => 'Vanille', 'prix' => 6000, 'quantite' => 15],
            ],
            'librairie' => [
                ['nom' => 'Cahier 200 pages', 'detail' => 'Grands carreaux', 'prix' => 1500, 'quantite' => 100],
                ['nom' => 'Stylos bille x10', 'detail' => 'Bleu', 'prix' => 2000, 'quantite' => 80],
                ['nom' => 'Roman jeunesse', 'detail' => 'Poche', 'prix' => 4500, 'quantite' => 35],
                ['nom' => 'Atlas scolaire', 'detail' => null, 'prix' => 8500, 'quantite' => 20],
                ['nom' => 'Règle & équerre kit', 'detail' => null, 'prix' => 3500, 'quantite' => 45],
                ['nom' => 'Agenda scolaire', 'detail' => 'Annuel', 'prix' => 5500, 'quantite' => 30],
            ],
            'electromenager' => [
                ['nom' => 'Réfrigérateur 300 L', 'detail' => 'Classe A+', 'prix' => 285000, 'quantite' => 5],
                ['nom' => 'Four micro-ondes 25 L', 'detail' => null, 'prix' => 65000, 'quantite' => 8],
                ['nom' => 'Cuisinière 4 feux', 'detail' => 'Gaz', 'prix' => 195000, 'quantite' => 4],
                ['nom' => 'Ventilateur sur pied', 'detail' => '40 cm', 'prix' => 35000, 'quantite' => 12],
                ['nom' => 'Fer à repasser vapeur', 'detail' => null, 'prix' => 18000, 'quantite' => 20],
                ['nom' => 'Mixeur plongeant', 'detail' => '600 W', 'prix' => 28000, 'quantite' => 15],
            ],
            'appareil_electronique' => [
                ['nom' => 'Smartphone entrée de gamme', 'detail' => '32 Go', 'prix' => 85000, 'quantite' => 15],
                ['nom' => 'Écouteurs sans fil', 'detail' => 'Bluetooth', 'prix' => 12000, 'quantite' => 40],
                ['nom' => 'Câble USB-C 2 m', 'detail' => null, 'prix' => 3500, 'quantite' => 100],
                ['nom' => 'Tablette 10"', 'detail' => 'Wi-Fi', 'prix' => 125000, 'quantite' => 8],
                ['nom' => 'Enceinte portable', 'detail' => 'Étanche', 'prix' => 25000, 'quantite' => 22],
                ['nom' => 'Montre connectée', 'detail' => null, 'prix' => 45000, 'quantite' => 12],
            ],
            'pret_a_porter' => [
                ['nom' => 'Tee-shirt coton', 'detail' => 'Tailles S–XL', 'prix' => 5500, 'quantite' => 80],
                ['nom' => 'Jean slim', 'detail' => 'Bleu', 'prix' => 22000, 'quantite' => 45],
                ['nom' => 'Chemise manches longues', 'detail' => 'Blanc', 'prix' => 18000, 'quantite' => 35],
                ['nom' => 'Robe d’été', 'detail' => 'Floral', 'prix' => 25000, 'quantite' => 25],
                ['nom' => 'Veste légère', 'detail' => null, 'prix' => 32000, 'quantite' => 18],
                ['nom' => 'Chaussures ville', 'detail' => 'Cuir', 'prix' => 55000, 'quantite' => 20],
            ],
        ];

        return $catalogues[$icon] ?? [
            ['nom' => 'Article démo A', 'detail' => 'Données de test', 'prix' => 1000, 'quantite' => 50],
            ['nom' => 'Article démo B', 'detail' => null, 'prix' => 2500, 'quantite' => 40],
            ['nom' => 'Article démo C', 'detail' => null, 'prix' => 5000, 'quantite' => 30],
            ['nom' => 'Article démo D', 'detail' => null, 'prix' => 7500, 'quantite' => 25],
            ['nom' => 'Article démo E', 'detail' => null, 'prix' => 9000, 'quantite' => 20],
            ['nom' => 'Article démo F', 'detail' => null, 'prix' => 12000, 'quantite' => 15],
        ];
    }
}
