@extends('layouts.dashboard')

@section('title', 'Statistiques')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Statistiques globales</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Vue analytique des mémoires déposés, validés et consultés sur la plateforme.</p>
    </div>

    {{-- Cartes de synthèse --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ([
            ['Total mémoires', $totaux['memoires'] ?? 0, '📄', 'brand'],
            ['Validés', $totaux['valides'] ?? 0, '✅', 'green'],
            ['À vérifier', $totaux['a_verifier'] ?? 0, '⏳', 'orange'],
            ['Rejetés', $totaux['rejetes'] ?? 0, '❌', 'red'],
            ['Consultations', $totaux['consultations'] ?? 0, '👁️', 'indigo'],
        ] as [$label, $value, $icon, $color])
            @include('partials.stat-card', compact('label', 'value', 'icon', 'color'))
        @endforeach
    </div>

    {{-- Graphiques & classement --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-xs">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Mémoires par filière</h2>
            @if (empty($parFiliere))
                <p class="text-sm text-gray-500 dark:text-gray-400">Aucune donnée disponible.</p>
            @else
                <canvas data-chart="bar" data-titre="Mémoires"
                        data-labels="{{ json_encode(array_keys($parFiliere)) }}"
                        data-values="{{ json_encode(array_values($parFiliere)) }}"></canvas>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-xs">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Mémoires par année académique</h2>
            @if (empty($parAnnee))
                <p class="text-sm text-gray-500 dark:text-gray-400">Aucune donnée disponible.</p>
            @else
                <canvas data-chart="bar" data-titre="Mémoires"
                        data-labels="{{ json_encode(array_keys($parAnnee)) }}"
                        data-values="{{ json_encode(array_values($parAnnee)) }}"></canvas>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-xs">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Répartition par statut</h2>
            @if (empty($parStatut))
                <p class="text-sm text-gray-500 dark:text-gray-400">Aucune donnée disponible.</p>
            @else
                <div class="max-w-xs mx-auto">
                    <canvas data-chart="doughnut" data-titre="Statut"
                            data-labels="{{ json_encode(array_keys($parStatut)) }}"
                            data-values="{{ json_encode(array_values($parStatut)) }}"></canvas>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-xs">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Mémoires les plus consultés</h2>
            <ol class="divide-y divide-gray-100 dark:divide-gray-800 text-sm">
                @forelse ($plusLus as $memoire)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <a href="{{ route('catalogue.show', $memoire) }}" class="font-medium text-gray-800 dark:text-gray-200 hover:text-brand-600 hover:underline line-clamp-1">
                            {{ $memoire->titre }}
                        </a>
                        <span class="shrink-0 rounded-full bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 dark:text-indigo-300">
                            {{ $memoire->consultations_count }} vue(s)
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-gray-500 dark:text-gray-400">Aucune consultation enregistrée pour le moment.</li>
                @endforelse
            </ol>
        </div>
    </div>
</div>
@endsection
