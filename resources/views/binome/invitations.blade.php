@extends('layouts.dashboard')

@section('title', 'Invitations de co-signature')

@section('content')
<div class="space-y-6">
    {{-- En-tête --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Invitations de binôme</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Confirmez ou refusez les demandes de co-signature envoyées par vos camarades. Tant que vous n'avez pas accepté, le mémoire reste en attente et n'entre pas en validation.
            </p>
        </div>
        <a href="{{ route('mes-memoires') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition shrink-0">
            ← Mes mémoires
        </a>
    </div>

    {{-- Messages flash --}}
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

    {{-- Liste des invitations --}}
    @if ($invitations->isEmpty())
        <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-16 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">Aucune invitation en attente</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Vous n'avez aucune demande de co-signature en binôme pour le moment.
            </p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($invitations as $memoire)
                @php
                    $deposant = $memoire->auteurs->firstWhere('id', '!=', auth()->id()) ?? $memoire->etudiant;
                @endphp
                <div class="rounded-2xl border border-amber-200 dark:border-amber-800/60 bg-white dark:bg-gray-900 p-6 shadow-xs space-y-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300 px-2.5 py-0.5">
                                    ⏳ En attente de votre confirmation
                                </span>
                                @if ($memoire->filiere)
                                    <span class="rounded bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-0.5 text-indigo-700 dark:text-indigo-300">
                                        {{ $memoire->filiere->libelle }}
                                    </span>
                                @endif
                                @if ($memoire->anneeAcademique)
                                    <span class="rounded bg-gray-100 dark:bg-gray-800 px-2.5 py-0.5 text-gray-600 dark:text-gray-300">
                                        {{ $memoire->anneeAcademique->libelle }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $memoire->titre }}</h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Déposé par :
                                <strong class="text-gray-900 dark:text-white">
                                    {{ $deposant?->prenom }} {{ $deposant?->nom }}
                                </strong>
                                @if ($deposant?->matricule)
                                    <span class="text-xs text-gray-500">({{ $deposant->matricule }})</span>
                                @endif
                                &middot; Encadreur : <strong class="text-gray-900 dark:text-white">{{ $memoire->encadreur }}</strong>
                                &middot; le {{ $memoire->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Résumé --}}
                    <div class="rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 p-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1.5">Résumé du mémoire</h3>
                        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $memoire->resume }}</p>
                    </div>

                    @if ($memoire->mots_cles)
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (explode(',', $memoire->mots_cles) as $mot)
                                <span class="rounded-md bg-gray-100 dark:bg-gray-800 px-2.5 py-1 text-xs text-gray-700 dark:text-gray-300">
                                    #{{ trim($mot) }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <div>
                            @can('lire', $memoire)
                                <a href="{{ route('memoires.lire', $memoire) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-gray-300 dark:border-gray-700 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Consulter le PDF avant de décider
                                </a>
                            @endcan
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <form method="POST" action="{{ route('binome.refuser', $memoire) }}"
                                  onsubmit="return confirm('Confirmer le refus ? Le mémoire sera immédiatement rejeté et le déposant devra le soumettre à nouveau.');">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-300 dark:border-red-800 bg-red-50 dark:bg-red-900/20 px-4 py-2 text-sm font-semibold text-red-700 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                                    ✕ Refuser
                                </button>
                            </form>

                            <form method="POST" action="{{ route('binome.accepter', $memoire) }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-green-700 transition">
                                    ✓ Accepter la co-signature
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
