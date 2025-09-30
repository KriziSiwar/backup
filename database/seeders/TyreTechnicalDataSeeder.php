<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TyreTechnicalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Données des indices de vitesse (inspirées de reifen.com)
        $speedIndices = [
            ['speed_index' => 'A8', 'max_speed_kmh' => 40, 'description' => 'Véhicules lents'],
            ['speed_index' => 'B', 'max_speed_kmh' => 50, 'description' => 'Véhicules urbains'],
            ['speed_index' => 'C', 'max_speed_kmh' => 60, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'D', 'max_speed_kmh' => 65, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'E', 'max_speed_kmh' => 70, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'F', 'max_speed_kmh' => 80, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'G', 'max_speed_kmh' => 90, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'J', 'max_speed_kmh' => 100, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'K', 'max_speed_kmh' => 110, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'L', 'max_speed_kmh' => 120, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'M', 'max_speed_kmh' => 130, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'N', 'max_speed_kmh' => 140, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'P', 'max_speed_kmh' => 150, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'Q', 'max_speed_kmh' => 160, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'R', 'max_speed_kmh' => 170, 'description' => 'Véhicules utilitaires'],
            ['speed_index' => 'S', 'max_speed_kmh' => 180, 'description' => 'Véhicules de tourisme'],
            ['speed_index' => 'T', 'max_speed_kmh' => 190, 'description' => 'Véhicules de tourisme'],
            ['speed_index' => 'U', 'max_speed_kmh' => 200, 'description' => 'Véhicules de tourisme'],
            ['speed_index' => 'H', 'max_speed_kmh' => 210, 'description' => 'Véhicules de tourisme'],
            ['speed_index' => 'V', 'max_speed_kmh' => 240, 'description' => 'Véhicules sportifs'],
            ['speed_index' => 'W', 'max_speed_kmh' => 270, 'description' => 'Véhicules sportifs'],
            ['speed_index' => 'Y', 'max_speed_kmh' => 300, 'description' => 'Véhicules sportifs'],
            ['speed_index' => 'ZR', 'max_speed_kmh' => 240, 'description' => 'Véhicules sportifs (240+)'],
        ];

        foreach ($speedIndices as $index) {
            DB::table('tyre_technical_references')->insert($index);
        }

        // Données des indices de charge (inspirées de reifen.com)
        $loadIndices = [
            ['load_index' => 19, 'max_load_kg' => 77, 'description' => 'Charge minimale'],
            ['load_index' => 20, 'max_load_kg' => 80, 'description' => ''],
            ['load_index' => 21, 'max_load_kg' => 82, 'description' => ''],
            ['load_index' => 22, 'max_load_kg' => 85, 'description' => ''],
            ['load_index' => 23, 'max_load_kg' => 87, 'description' => ''],
            ['load_index' => 24, 'max_load_kg' => 90, 'description' => ''],
            ['load_index' => 25, 'max_load_kg' => 92, 'description' => ''],
            ['load_index' => 26, 'max_load_kg' => 95, 'description' => ''],
            ['load_index' => 27, 'max_load_kg' => 97, 'description' => ''],
            ['load_index' => 28, 'max_load_kg' => 100, 'description' => ''],
            ['load_index' => 29, 'max_load_kg' => 103, 'description' => ''],
            ['load_index' => 30, 'max_load_kg' => 106, 'description' => ''],
            ['load_index' => 31, 'max_load_kg' => 109, 'description' => ''],
            ['load_index' => 32, 'max_load_kg' => 112, 'description' => ''],
            ['load_index' => 33, 'max_load_kg' => 115, 'description' => ''],
            ['load_index' => 34, 'max_load_kg' => 118, 'description' => ''],
            ['load_index' => 35, 'max_load_kg' => 121, 'description' => ''],
            ['load_index' => 36, 'max_load_kg' => 125, 'description' => ''],
            ['load_index' => 37, 'max_load_kg' => 128, 'description' => ''],
            ['load_index' => 38, 'max_load_kg' => 132, 'description' => ''],
            ['load_index' => 39, 'max_load_kg' => 136, 'description' => ''],
            ['load_index' => 40, 'max_load_kg' => 140, 'description' => ''],
            ['load_index' => 41, 'max_load_kg' => 145, 'description' => ''],
            ['load_index' => 42, 'max_load_kg' => 150, 'description' => ''],
            ['load_index' => 43, 'max_load_kg' => 155, 'description' => ''],
            ['load_index' => 44, 'max_load_kg' => 160, 'description' => ''],
            ['load_index' => 45, 'max_load_kg' => 165, 'description' => ''],
            ['load_index' => 46, 'max_load_kg' => 170, 'description' => ''],
            ['load_index' => 47, 'max_load_kg' => 175, 'description' => ''],
            ['load_index' => 48, 'max_load_kg' => 180, 'description' => ''],
            ['load_index' => 49, 'max_load_kg' => 185, 'description' => ''],
            ['load_index' => 50, 'max_load_kg' => 190, 'description' => ''],
            ['load_index' => 51, 'max_load_kg' => 195, 'description' => ''],
            ['load_index' => 52, 'max_load_kg' => 200, 'description' => ''],
            ['load_index' => 53, 'max_load_kg' => 206, 'description' => ''],
            ['load_index' => 54, 'max_load_kg' => 212, 'description' => ''],
            ['load_index' => 55, 'max_load_kg' => 218, 'description' => ''],
            ['load_index' => 56, 'max_load_kg' => 224, 'description' => ''],
            ['load_index' => 57, 'max_load_kg' => 230, 'description' => ''],
            ['load_index' => 58, 'max_load_kg' => 236, 'description' => ''],
            ['load_index' => 59, 'max_load_kg' => 243, 'description' => ''],
            ['load_index' => 60, 'max_load_kg' => 250, 'description' => ''],
            ['load_index' => 61, 'max_load_kg' => 257, 'description' => ''],
            ['load_index' => 62, 'max_load_kg' => 265, 'description' => ''],
            ['load_index' => 63, 'max_load_kg' => 272, 'description' => ''],
            ['load_index' => 64, 'max_load_kg' => 280, 'description' => ''],
            ['load_index' => 65, 'max_load_kg' => 290, 'description' => ''],
            ['load_index' => 66, 'max_load_kg' => 300, 'description' => ''],
            ['load_index' => 67, 'max_load_kg' => 307, 'description' => ''],
            ['load_index' => 68, 'max_load_kg' => 315, 'description' => ''],
            ['load_index' => 69, 'max_load_kg' => 325, 'description' => ''],
            ['load_index' => 70, 'max_load_kg' => 335, 'description' => ''],
            ['load_index' => 71, 'max_load_kg' => 345, 'description' => ''],
            ['load_index' => 72, 'max_load_kg' => 355, 'description' => ''],
            ['load_index' => 73, 'max_load_kg' => 365, 'description' => ''],
            ['load_index' => 74, 'max_load_kg' => 375, 'description' => ''],
            ['load_index' => 75, 'max_load_kg' => 387, 'description' => ''],
            ['load_index' => 76, 'max_load_kg' => 400, 'description' => ''],
            ['load_index' => 77, 'max_load_kg' => 412, 'description' => ''],
            ['load_index' => 78, 'max_load_kg' => 425, 'description' => ''],
            ['load_index' => 79, 'max_load_kg' => 437, 'description' => ''],
            ['load_index' => 80, 'max_load_kg' => 450, 'description' => ''],
            ['load_index' => 81, 'max_load_kg' => 462, 'description' => ''],
            ['load_index' => 82, 'max_load_kg' => 475, 'description' => ''],
            ['load_index' => 83, 'max_load_kg' => 487, 'description' => ''],
            ['load_index' => 84, 'max_load_kg' => 500, 'description' => ''],
            ['load_index' => 85, 'max_load_kg' => 515, 'description' => ''],
            ['load_index' => 86, 'max_load_kg' => 530, 'description' => ''],
            ['load_index' => 87, 'max_load_kg' => 545, 'description' => ''],
            ['load_index' => 88, 'max_load_kg' => 560, 'description' => ''],
            ['load_index' => 89, 'max_load_kg' => 580, 'description' => ''],
            ['load_index' => 90, 'max_load_kg' => 600, 'description' => ''],
            ['load_index' => 91, 'max_load_kg' => 615, 'description' => ''],
            ['load_index' => 92, 'max_load_kg' => 630, 'description' => ''],
            ['load_index' => 93, 'max_load_kg' => 650, 'description' => ''],
            ['load_index' => 94, 'max_load_kg' => 670, 'description' => ''],
            ['load_index' => 95, 'max_load_kg' => 690, 'description' => ''],
            ['load_index' => 96, 'max_load_kg' => 710, 'description' => ''],
            ['load_index' => 97, 'max_load_kg' => 730, 'description' => ''],
            ['load_index' => 98, 'max_load_kg' => 750, 'description' => ''],
            ['load_index' => 99, 'max_load_kg' => 775, 'description' => ''],
            ['load_index' => 100, 'max_load_kg' => 800, 'description' => ''],
            ['load_index' => 101, 'max_load_kg' => 825, 'description' => ''],
            ['load_index' => 102, 'max_load_kg' => 850, 'description' => ''],
            ['load_index' => 103, 'max_load_kg' => 875, 'description' => ''],
            ['load_index' => 104, 'max_load_kg' => 900, 'description' => ''],
            ['load_index' => 105, 'max_load_kg' => 925, 'description' => ''],
            ['load_index' => 106, 'max_load_kg' => 950, 'description' => ''],
            ['load_index' => 107, 'max_load_kg' => 975, 'description' => ''],
            ['load_index' => 108, 'max_load_kg' => 1000, 'description' => ''],
            ['load_index' => 109, 'max_load_kg' => 1030, 'description' => ''],
            ['load_index' => 110, 'max_load_kg' => 1060, 'description' => ''],
            ['load_index' => 111, 'max_load_kg' => 1090, 'description' => ''],
            ['load_index' => 112, 'max_load_kg' => 1120, 'description' => ''],
            ['load_index' => 113, 'max_load_kg' => 1150, 'description' => ''],
            ['load_index' => 114, 'max_load_kg' => 1180, 'description' => ''],
            ['load_index' => 115, 'max_load_kg' => 1215, 'description' => ''],
            ['load_index' => 116, 'max_load_kg' => 1250, 'description' => ''],
            ['load_index' => 117, 'max_load_kg' => 1285, 'description' => ''],
            ['load_index' => 118, 'max_load_kg' => 1320, 'description' => ''],
            ['load_index' => 119, 'max_load_kg' => 1360, 'description' => ''],
            ['load_index' => 120, 'max_load_kg' => 1400, 'description' => ''],
            ['load_index' => 121, 'max_load_kg' => 1450, 'description' => ''],
            ['load_index' => 122, 'max_load_kg' => 1500, 'description' => 'Charge maximale'],
        ];

        foreach ($loadIndices as $index) {
            DB::table('tyre_load_references')->insert($index);
        }

        // Marques de pneus (inspirées de reifen.com)
        $brands = [
            // Premium
            ['name' => 'MICHELIN', 'category' => 'premium', 'country' => 'France', 'description' => 'Leader mondial des pneus premium', 'website' => 'https://www.michelin.com'],
            ['name' => 'Continental', 'category' => 'premium', 'country' => 'Allemagne', 'description' => 'Excellence allemande en pneumatiques', 'website' => 'https://www.continental-tires.com'],
            ['name' => 'Bridgestone', 'category' => 'premium', 'country' => 'Japon', 'description' => 'Innovation japonaise en pneumatiques', 'website' => 'https://www.bridgestone.com'],
            ['name' => 'Pirelli', 'category' => 'premium', 'country' => 'Italie', 'description' => 'Performance et style italien', 'website' => 'https://www.pirelli.com'],
            ['name' => 'Dunlop', 'category' => 'premium', 'country' => 'Royaume-Uni', 'description' => 'Héritage britannique en pneumatiques', 'website' => 'https://www.dunlop.com'],
            ['name' => 'Goodyear', 'category' => 'premium', 'country' => 'États-Unis', 'description' => 'Innovation américaine en pneumatiques', 'website' => 'https://www.goodyear.com'],
            
            // Marque
            ['name' => 'Vredestein', 'category' => 'brand', 'country' => 'Pays-Bas', 'description' => 'Qualité néerlandaise', 'website' => 'https://www.vredestein.com'],
            ['name' => 'Apollo', 'category' => 'brand', 'country' => 'Inde', 'description' => 'Pneus indiens de qualité', 'website' => 'https://www.apollotyres.com'],
            ['name' => 'Barum', 'category' => 'brand', 'country' => 'République tchèque', 'description' => 'Pneus tchèques fiables', 'website' => 'https://www.barum.com'],
            ['name' => 'Hankook', 'category' => 'brand', 'country' => 'Corée du Sud', 'description' => 'Technologie coréenne', 'website' => 'https://www.hankooktire.com'],
            ['name' => 'Nexen', 'category' => 'brand', 'country' => 'Corée du Sud', 'description' => 'Innovation coréenne', 'website' => 'https://www.nexentire.com'],
            ['name' => 'Semperit', 'category' => 'brand', 'country' => 'Autriche', 'description' => 'Tradition autrichienne', 'website' => 'https://www.semperit.com'],
            ['name' => 'Uniroyal', 'category' => 'brand', 'country' => 'États-Unis', 'description' => 'Héritage américain', 'website' => 'https://www.uniroyal.com'],
            ['name' => 'Yokohama', 'category' => 'brand', 'country' => 'Japon', 'description' => 'Performance japonaise', 'website' => 'https://www.yokohama.com'],
            
            // Budget
            ['name' => 'Aptany', 'category' => 'budget', 'country' => 'Chine', 'description' => 'Pneus économiques chinois', 'website' => null],
            ['name' => 'Austone', 'category' => 'budget', 'country' => 'Chine', 'description' => 'Pneus économiques chinois', 'website' => null],
            ['name' => 'Imperial', 'category' => 'budget', 'country' => 'Chine', 'description' => 'Pneus économiques chinois', 'website' => null],
        ];

        foreach ($brands as $brand) {
            DB::table('tyre_brands')->insert($brand);
        }

        $this->command->info('✅ Données techniques des pneus chargées avec succès !');
        $this->command->info('📊 ' . count($speedIndices) . ' indices de vitesse créés');
        $this->command->info('⚖️ ' . count($loadIndices) . ' indices de charge créés');
        $this->command->info('🏷️ ' . count($brands) . ' marques de pneus créées');
    }
}
