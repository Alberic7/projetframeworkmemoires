<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $memoire->titre }}</h2>
    </x-slot>

    @php
        $embargoActif = $memoire->embargo_jusqu_au && now()->lt($memoire->embargo_jusqu_au);
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-5">

                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Auteur(s)</dt>
                        <dd class="font-medium">{{ $memoire->auteurs->pluck('name')->join(' & ') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Encadreur</dt>
                        <dd class="font-medium">{{ $memoire->encadreur }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Filière</dt>
                        <dd class="font-medium">{{ $memoire->filiere->nom ?? '' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Année académique</dt>
                        <dd class="font-medium">{{ $memoire->anneeAcademique->libelle ?? '' }}</dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-sm text-gray-500">Résumé</h3>
                    <p class="mt-1 text-gray-800 whitespace-pre-line">{{ $memoire->resume }}</p>
                </div>

                @if ($memoire->mots_cles)
                    <div class="flex flex-wrap gap-2">
                        @foreach (array_filter(array_map('trim', explode(',', $memoire->mots_cles))) as $mot)
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">{{ $mot }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3 pt-2 border-t">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700">
                            Se connecter pour lire
                        </a>
                    @else
                        @if ($embargoActif)
                            <span class="text-sm text-amber-700">
                                Lecture sous embargo jusqu'au {{ \Illuminate\Support\Carbon::parse($memoire->embargo_jusqu_au)->format('d/m/Y') }}.
                            </span>
                        @else
                            <a href="{{ route('memoires.lire', $memoire) }}"
                               class="px-4 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700">Lire en ligne</a>
                        @endif

                        <form method="POST" action="{{ route('favoris.toggle', $memoire) }}">
                            @csrf
                            <button class="px-4 py-2 text-sm rounded border border-gray-300 hover:bg-gray-50">
                                {{ ($estFavori ?? false) ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                            </button>
                        </form>
                    @endguest

                    <a href="{{ route('catalogue.index') }}" class="ml-auto text-sm text-gray-600 underline">Retour au catalogue</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>