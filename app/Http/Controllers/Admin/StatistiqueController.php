<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use App\Models\Consultation;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function __invoke()
    {
        $totaux = [
            'memoires'   => Memoire::count(),
            'valides'    => Memoire::where('statut', 'valide')->count(),
            'a_verifier' => Memoire::whereIn('statut', ['soumis', 'en_verification'])->count(),
            'rejetes'    => Memoire::where('statut', 'rejete')->count(),
            'consultations'   => DB::table('consultations')->count(),
        ];

        $parFiliere = Memoire::join('filieres', 'filieres.id', '=', 'memoires.filiere_id')
            ->selectRaw('filieres.libelle as libelle, count(*) as total')
            ->groupBy('filieres.libelle')
            ->pluck('total', 'libelle')
            ->toArray();

        $parAnnee = Memoire::join('annees_academiques', 'annees_academiques.id', '=', 'memoires.annee_academique_id')
            ->selectRaw('annees_academiques.libelle as libelle, count(*) as total')
            ->groupBy('annees_academiques.libelle')
            ->orderBy('libelle')
            ->pluck('total', 'libelle')
            ->toArray();

        $parStatut = Memoire::selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut')
            ->toArray();

        $plusLus = Memoire::withCount('consultations')
            ->orderByDesc('consultations_count')
            ->limit(5)
            ->get();

        return view('admin.statistiques', compact(
            'totaux', 'parFiliere', 'parAnnee', 'parStatut', 'plusLus'
        ));
    }
}