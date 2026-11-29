<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use App\Models\Memoire;
use App\Models\User;
use App\Models\Validation;
use Illuminate\Database\Seeder;

class MemoireSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = User::where('role', 'etudiant')->get();
        $responsable = User::where('role', 'responsable')->first();
        $annee2026 = AnneeAcademique::where('libelle', '2025-2026')->first();
        $annee2025 = AnneeAcademique::where('libelle', '2024-2025')->first();

        // 1. Mémoire validé EN BINÔME (2 auteurs confirmés) - Année 2025-2026
        $etu1 = $etudiants[0]; // Paul-Hénoc DOSSOUMOUN (20240001)
        $etu2 = $etudiants[1];
        $memoireBinomeValide = Memoire::create([
            'titre' => 'Conception et réalisation d\'une plateforme de gestion des mémoires de l\'ENEAM',
            'resume' => 'Ce mémoire présente l\'analyse, la modélisation UML et le développement sous Laravel d\'une bibliothèque numérique avec circuit de validation et dépôt en binôme.',
            'mots_cles' => 'Laravel, bibliothèque numérique, ENEAM, mémoires, binôme',
            'encadreur' => 'Dr. AHOUANSOU Jean',
            'fichier_pdf' => 'memoires/memoire_valide_binome.pdf',
            'statut' => 'valide',
            'telechargement_autorise' => true,
            'acces_restreint' => false,
            'score_similarite' => 8.50,
            'etudiant_id' => $etu1->id,
            'filiere_id' => $etu1->filiere_id,
            'annee_academique_id' => $annee2026->id,
        ]);

        $memoireBinomeValide->auteurs()->attach([
            $etu1->id => ['confirme_le' => now()->subDays(5)],
            $etu2->id => ['confirme_le' => now()->subDays(4)],
        ]);

        Validation::create([
            'memoire_id' => $memoireBinomeValide->id,
            'responsable_id' => $responsable->id,
            'decision' => 'valide',
            'motif' => null,
        ]);

        // 2. Mémoire validé sans téléchargement (auteur unique) - Année 2025-2026
        $etu3 = $etudiants[2];
        $memoireSansTelechargement = Memoire::create([
            'titre' => 'Optimisation des flux logistiques portuaires à Cotonou par analyse prédictive',
            'resume' => 'Étude des goulots d\'étranglement au Port Autonome de Cotonou et modélisation de scénarios d\'optimisation.',
            'mots_cles' => 'logistique, port de Cotonou, analyse prédictive',
            'encadreur' => 'Prof. GBAGUIDI Rodrigue',
            'fichier_pdf' => 'memoires/memoire_valide_2.pdf',
            'statut' => 'valide',
            'telechargement_autorise' => false,
            'acces_restreint' => false,
            'score_similarite' => 12.00,
            'etudiant_id' => $etu3->id,
            'filiere_id' => $etu3->filiere_id,
            'annee_academique_id' => $annee2026->id,
        ]);

        $memoireSansTelechargement->auteurs()->attach([
            $etu3->id => ['confirme_le' => now()->subDays(3)],
        ]);

        Validation::create([
            'memoire_id' => $memoireSansTelechargement->id,
            'responsable_id' => $responsable->id,
            'decision' => 'valide',
            'motif' => null,
        ]);

        // 3. Mémoire EN ATTENTE DE BINÔME (déposant confirmé + invitation en attente) - Année 2025-2026
        $etu4 = $etudiants[3];
        $etu5 = $etudiants[4];
        $memoireAttenteBinome = Memoire::create([
            'titre' => 'Système de détection de fraude bancaire par apprentissage automatique',
            'resume' => 'Implémentation d\'algorithmes de classification supervisée pour détecter les transactions suspectes en temps réel.',
            'mots_cles' => 'machine learning, fraude bancaire, classification',
            'encadreur' => 'Dr. TOSSOU Mireille',
            'fichier_pdf' => 'memoires/memoire_attente_binome.pdf',
            'statut' => 'en_attente_binome',
            'score_similarite' => 5.20,
            'etudiant_id' => $etu4->id,
            'filiere_id' => $etu4->filiere_id,
            'annee_academique_id' => $annee2026->id,
        ]);

        $memoireAttenteBinome->auteurs()->attach([
            $etu4->id => ['confirme_le' => now()],
            $etu5->id => ['confirme_le' => null], // Invitation en attente
        ]);

        // 4. Mémoire soumis (auteur unique) - Année 2024-2025
        $memoireSoumis = Memoire::create([
            'titre' => 'Automatisation de la gestion budgétaire des collectivités locales',
            'resume' => 'Conception d\'un tableau de bord financier pour le suivi des recettes et dépenses communales.',
            'mots_cles' => 'finances publiques, budget, collectivité',
            'encadreur' => 'Dr. KORA Issa',
            'fichier_pdf' => 'memoires/memoire_soumis.pdf',
            'statut' => 'soumis',
            'score_similarite' => 6.40,
            'etudiant_id' => $etu1->id,
            'filiere_id' => $etu1->filiere_id,
            'annee_academique_id' => $annee2025->id,
        ]);

        $memoireSoumis->auteurs()->attach([
            $etu1->id => ['confirme_le' => now()->subDay()],
        ]);

        // 5. Mémoire en cours de vérification - Année 2024-2025
        $memoireVerification = Memoire::create([
            'titre' => 'Audit de sécurité des applications web institutionnelles au Bénin',
            'resume' => 'Évaluation des vulnérabilités OWASP Top 10 sur un échantillon de portails publics et recommandations de sécurisation.',
            'mots_cles' => 'cybersécurité, OWASP, audit web',
            'encadreur' => 'Dr. AHOUANSOU Jean',
            'fichier_pdf' => 'memoires/memoire_verification.pdf',
            'statut' => 'en_verification',
            'score_similarite' => 18.40,
            'etudiant_id' => $etu2->id,
            'filiere_id' => $etu2->filiere_id,
            'annee_academique_id' => $annee2025->id,
        ]);

        $memoireVerification->auteurs()->attach([
            $etu2->id => ['confirme_le' => now()->subDays(2)],
        ]);

        // 6. Mémoire rejeté avec motif - Année 2024-2025
        $memoireRejete = Memoire::create([
            'titre' => 'Gestion informatisée d\'une pharmacie de quartier',
            'resume' => 'Application de gestion des stocks et ventes de médicaments.',
            'mots_cles' => 'pharmacie, stock, gestion',
            'encadreur' => 'M. ZINSOU Brice',
            'fichier_pdf' => 'memoires/memoire_rejete.pdf',
            'statut' => 'rejete',
            'motif_rejet' => 'Le résumé est trop succinct et le document PDF ne contient pas la page de garde officielle de l\'ENEAM.',
            'score_similarite' => 42.00,
            'etudiant_id' => $etu3->id,
            'filiere_id' => $etu3->filiere_id,
            'annee_academique_id' => $annee2025->id,
        ]);

        $memoireRejete->auteurs()->attach([
            $etu3->id => ['confirme_le' => now()->subDays(10)],
        ]);

        Validation::create([
            'memoire_id' => $memoireRejete->id,
            'responsable_id' => $responsable->id,
            'decision' => 'rejete',
            'motif' => $memoireRejete->motif_rejet,
        ]);
    }
}