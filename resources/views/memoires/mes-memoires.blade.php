@extends('layouts.dashboard')

@section('title', 'Mes mémoires')

@section('content')
<div class="space-y-6">
    {{-- En-tête --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Mes mémoires</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Suivez le statut de vos travaux soumis à la bibliothèque et l'état de co-signature avec votre binôme.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('binome.invitations') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Invitations binôme
            </a>
            <a href="{{ route('memoires.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Déposer un mémoire
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800 dark:bg-green-900/20 dark:border-green-800 dark:text-green-300">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 dark:bg-red-900/20 dark:border-red-800 dark:text-red-300">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- Table ou état vide --}}
    @if ($memoires->isEmpty())
        <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-16 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">Aucun mémoire soumis</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Vous n'avez encore déposé aucun mémoire. Commencez maintenant !</p>
            <a href="{{ route('memoires.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600 transition">
                Déposer mon premier mémoire
            </a>
        </div>
    @else
        <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Titre &amp; Binôme</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Filière</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Année</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Statut</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Déposé le</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($memoires as $memoire)
                            @php
                                $statut = $memoire->statut instanceof \BackedEnum ? $memoire->statut->value : (string) $memoire->statut;
                                $badgeClass = match($statut) {
                                    'valide'            => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                                    'rejete'            => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                                    'en_verification'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                    'en_attente_binome' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300',
                                    default             => 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
                                };
                                $badgeLabel = match($statut) {
                                    'valide'            => '✅ Validé',
                                    'rejete'            => '❌ Rejeté',
                                    'en_verification'   => '🔍 En vérification',
                                    'en_attente_binome' => '👥 Attente binôme',
                                    default             => '⏳ Soumis',
                                };
                                $binome = $memoire->auteurs->firstWhere('id', '!=', auth()->id());
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-900 dark:text-white line-clamp-2 max-w-xs">{{ $memoire->titre }}</p>
                                    @if ($binome)
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Binôme : <strong class="text-gray-700 dark:text-gray-300">{{ $binome->prenom }} {{ $binome->nom }}</strong>
                                            @if ($binome->matricule) ({{ $binome->matricule }}) @endif —
                                            @if ($binome->pivot->confirme_le)
                                                <span class="text-green-600 dark:text-green-400">confirmé le {{ \Illuminate\Support\Carbon::parse($binome->pivot->confirme_le)->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-amber-600 dark:text-amber-400 font-medium">n'a pas encore répondu</span>
                                            @endif
                                        </p>
                                    @endif
                                    @if ($statut === 'rejete' && $memoire->motif_rejet)
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">Motif : {{ Str::limit($memoire->motif_rejet, 100) }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-400">{{ $memoire->filiere?->libelle ?? '—' }}</td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-400">{{ $memoire->anneeAcademique?->libelle ?? '—' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
                                        {{ $badgeLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $memoire->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($statut === 'valide')
                                            <a href="{{ route('memoires.lire', $memoire) }}"
                                               class="inline-flex items-center rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600 transition">
                                                Lire
                                            </a>
                                            <a href="{{ route('catalogue.show', $memoire) }}"
                                               class="text-xs font-medium text-brand-600 hover:underline dark:text-brand-400">
                                                Catalogue →
                                            </a>
                                        @elseif ($statut === 'en_attente_binome' && $memoire->etudiant_id === auth()->id())
                                            <form method="POST" action="{{ route('memoires.annuler', $memoire) }}"
                                                  onsubmit="return confirm('Annuler ce dépôt ? Le fichier PDF et l\'invitation envoyée à votre binôme seront supprimés.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center rounded-lg border border-red-300 dark:border-red-800 bg-red-50 dark:bg-red-900/20 px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                                                    Annuler le dépôt
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('memoires.lire', $memoire) }}"
                                               class="text-xs font-medium text-gray-600 hover:text-brand-600 hover:underline dark:text-gray-400 dark:hover:text-brand-400">
                                                Voir le PDF →
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
