<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Bonjour {{ auth()->user()->name }}
            <span class="text-sm font-normal text-gray-500">
                ({{ str_replace('_', ' ', auth()->user()->role) }})
            </span>
        </h2>
    </x-slot>

    @php
        $role = auth()->user()->role;
        $invitations = $invitations ?? collect();
        $stats = $stats ?? [];
        $carte = 'block bg-white rounded-lg shadow p-5 hover:shadow-md transition';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Invitations de binôme à confirmer (étudiant) --}}
            @if ($role === 'etudiant' && $invitations->isNotEmpty())
                <div class="bg-amber-50 border border-amber-300 rounded-lg p-5">
                    <h3 class="font-semibold text-amber-800 mb-3">
                        Co-signature demandée ({{ $invitations->count() }})
                    </h3>
                    <ul class="space-y-3">
                        @foreach ($invitations as $memoire)
                            <li class="flex flex-wrap items-center justify-between gap-3">
                                <span class="text-sm text-gray-800">
                                    <strong>{{ $memoire->deposant->name }}</strong>
                                    vous désigne comme binôme pour « {{ $memoire->titre }} ».
                                </span>
                                <span class="flex gap-2">
                                    <form method="POST" action="{{ route('binome.accepter', $memoire) }}">
                                        @csrf
                                        <button class="px-3 py-1 text-sm rounded bg-green-600 text-white hover:bg-green-700">Accepter</button>
                                    </form>
                                    <form method="POST" action="{{ route('binome.refuser', $memoire) }}"
                                          onsubmit="return confirm('Refuser entraînera le rejet automatique du mémoire. Continuer ?')">
                                        @csrf
                                        <button class="px-3 py-1 text-sm rounded bg-red-600 text-white hover:bg-red-700">Refuser</button>
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <a href="{{ route('catalogue.index') }}" class="{{ $carte }}">
                    <h3 class="font-semibold">Catalogue</h3>
                    <p class="text-sm text-gray-600">Rechercher et consulter les mémoires validés.</p>
                </a>

                @if ($role === 'etudiant')
                    <a href="{{ route('memoires.create') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Déposer un mémoire</h3>
                        <p class="text-sm text-gray-600">Seul ou en binôme.</p>
                    </a>
                    <a href="{{ route('mes-memoires') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Mes dépôts</h3>
                        <p class="text-sm text-gray-600">Suivre le statut, annuler un dépôt en attente.</p>
                    </a>
                @endif

                @if ($role === 'responsable')
                    <a href="{{ route('validation.index') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Mémoires à vérifier</h3>
                        <p class="text-sm text-gray-600">
                            {{ $stats['a_verifier'] ?? 0 }} en attente de décision.
                        </p>
                    </a>
                @endif

                @if ($role === 'chef_departement')
                    <a href="{{ route('filiere.memoires') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Mémoires de la filière</h3>
                        <p class="text-sm text-gray-600">Mémoires validés de votre filière.</p>
                    </a>
                @endif

                @if ($role === 'admin')
                    <a href="{{ route('admin.users.index') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Utilisateurs</h3>
                        <p class="text-sm text-gray-600">Comptes et rôles.</p>
                    </a>
                    <a href="{{ route('admin.statistiques') }}" class="{{ $carte }}">
                        <h3 class="font-semibold">Statistiques</h3>
                        <p class="text-sm text-gray-600">Graphiques par filière et par année.</p>
                    </a>
                @endif

                <a href="{{ route('favoris.index') }}" class="{{ $carte }}">
                    <h3 class="font-semibold">Mes favoris</h3>
                    <p class="text-sm text-gray-600">Mémoires mis de côté.</p>
                </a>
                <a href="{{ route('historique.index') }}" class="{{ $carte }}">
                    <h3 class="font-semibold">Historique de lecture</h3>
                    <p class="text-sm text-gray-600">Derniers mémoires consultés.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>