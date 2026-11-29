<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Mes dépôts</h2>
            <a href="{{ route('memoires.create') }}"
               class="px-3 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700">Nouveau dépôt</a>
        </div>
    </x-slot>

    @php
        $badges = [
            'en_attente_binome' => ['En attente du binôme', 'bg-amber-100 text-amber-800'],
            'soumis'            => ['Soumis', 'bg-gray-100 text-gray-800'],
            'en_verification'   => ['En vérification', 'bg-blue-100 text-blue-800'],
            'valide'            => ['Validé', 'bg-green-100 text-green-800'],
            'rejete'            => ['Rejeté', 'bg-red-100 text-red-800'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @forelse ($memoires as $memoire)
                @php [$libelle, $classe] = $badges[$memoire->statut] ?? [$memoire->statut, 'bg-gray-100 text-gray-800']; @endphp
                <div class="bg-white shadow rounded-lg p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $memoire->titre }}</h3>
                            <p class="text-sm text-gray-600">
                                {{ $memoire->anneeAcademique->libelle ?? '' }}
                                &middot; déposé le {{ $memoire->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded {{ $classe }}">{{ $libelle }}</span>
                    </div>

                    {{-- Binôme --}}
                    @php $binome = $memoire->auteurs->firstWhere('id', '!=', auth()->id()); @endphp
                    @if ($binome)
                        <p class="mt-2 text-sm text-gray-700">
                            Binôme : <strong>{{ $binome->name }}</strong> ({{ $binome->matricule }}) &mdash;
                            @if ($binome->pivot->confirme_le)
                                confirmé le {{ \Illuminate\Support\Carbon::parse($binome->pivot->confirme_le)->format('d/m/Y') }}
                            @else
                                <span class="text-amber-700">n'a pas encore répondu</span>
                            @endif
                        </p>
                    @endif

                    @if ($memoire->statut === 'rejete' && $memoire->motif_rejet)
                        <p class="mt-2 text-sm text-red-700">Motif du rejet : {{ $memoire->motif_rejet }}</p>
                    @endif

                    <div class="mt-4 flex gap-2">
                        @if ($memoire->statut === 'valide')
                            <a href="{{ route('memoires.lire', $memoire) }}"
                               class="px-3 py-1 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700">Lire</a>
                        @endif

                        @if ($memoire->statut === 'en_attente_binome' && $memoire->user_id === auth()->id())
                            <form method="POST" action="{{ route('memoires.annuler', $memoire) }}"
                                  onsubmit="return confirm('Annuler ce dépôt ?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 text-sm rounded bg-red-600 text-white hover:bg-red-700">
                                    Annuler le dépôt
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-600">Vous n'avez encore rien déposé.</p>
            @endforelse

            {{ $memoires->links() }}
        </div>
    </div>
</x-app-layout>