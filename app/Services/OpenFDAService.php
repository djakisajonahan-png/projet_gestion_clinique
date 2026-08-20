<?php

namespace App\Services;

class OpenFDAService
{
    public function searchDrug($drugName)
    {
        // Données fictives mais réalistes pour démonstration
        $mockData = [
            'indications' => 'Ce médicament est indiqué pour le traitement des symptômes légers à modérés.',
            'warnings' => 'Consulter un médecin en cas de persistance des symptômes.',
            'adverse_reactions' => 'Possibilité de réactions allergiques rares.',
            'brand_name' => $drugName
        ];

        // Option : tenter un vrai appel API si vous avez Internet
        try {
            $url = 'https://api.fda.gov/drug/label.json?search=openfda.brand_name:"' . urlencode($drugName) . '"&limit=1';
            $response = @file_get_contents($url);
            if ($response !== false) {
                $data = json_decode($response, true);
                if (!empty($data['results'][0])) {
                    $result = $data['results'][0];
                    return [
                        'indications' => $result['indications_and_usage'][0] ?? null,
                        'warnings' => $result['warnings'][0] ?? null,
                        'adverse_reactions' => $result['adverse_reactions'][0] ?? null,
                        'brand_name' => $result['openfda']['brand_name'][0] ?? $drugName,
                    ];
                }
            }
        } catch (\Exception $e) {
            // En cas d'erreur, on utilise les données fictives
        }

        return $mockData;
    }
}