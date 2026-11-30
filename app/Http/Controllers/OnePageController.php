<?php

namespace App\Http\Controllers;

class OnePageController extends Controller
{
    public function index()
    {
        // Charger les données rédactionnelles de JardiCare
        $data = include resource_path('data/onepageData.php');

        // Transmettre les métadonnées SEO et les données à la vue
        return view('onepage', [

            // SEO : titre principal
            'pageTitle' => "Jardinier à Ottignies et Wavre | JardiCare",

            // SEO : description
            'metaDesc' => "JardiCare, votre jardinier à Ottignies-Louvain-la-Neuve, Wavre, Rixensart et Lasne. Entretien de jardins, taille de haies, élagage et création de pelouses.",

            // Fichiers CSS
            'resetCss' => "assets/css/reset.css",
            'customCss' => "assets/css/onePage.css",

            // Données rédactionnelles
            'data' => $data,
        ]);
    }
}
