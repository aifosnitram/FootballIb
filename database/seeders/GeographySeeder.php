<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\Province;
use App\Models\Location;

class GeographySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Espanya es crea a mà amb el nom exacte que
            // fan servir els fitxers de províncies per enllaçar-hi.
            Country::firstOrCreate(['name' => 'España']);

            // Països
            $paisos = json_decode(file_get_contents(base_path('JSON/paises_europa.json')), true);
            foreach ($paisos as $pais) {
                Country::firstOrCreate(['name' => $pais['DESCRIPCION']]);
            }

            // Províncies (els noms de país dels JSON són el camp PAIS_ID)
            foreach (['provincias_espana.json', 'provincias_francia.json'] as $file) {
                $provincies = json_decode(file_get_contents(base_path('JSON/' . $file)), true);
                foreach ($provincies as $provincia) {
                    $country = Country::where('name', $provincia['PAIS_ID'])->first();
                    if ($country) {
                        Province::firstOrCreate([
                            'country_id' => $country->id,
                            'name' => $provincia['DESCRIPCION'],
                        ]);
                    }
                }
            }

            // Localitats (PROVINCIA_ID és el nom de la província)
            foreach (['localidades_espana.json', 'localidades_francia.json'] as $file) {
                $localitats = json_decode(file_get_contents(base_path('JSON/' . $file)), true);
                foreach ($localitats as $localitat) {
                    $province = Province::where('name', $localitat['PROVINCIA_ID'])->first();
                    if ($province) {
                        Location::firstOrCreate([
                            'province_id' => $province->id,
                            'name' => $localitat['DESCRIPCION'],
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
