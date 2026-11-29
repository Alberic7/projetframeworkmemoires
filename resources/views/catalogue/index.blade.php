<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Catalogue des mémoires</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <form method="GET" action="{{ route('catalogue.index') }}"
                  class="bg-white shadow rounded-lg p-4 grid gap-3 md:grid-cols-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Titre, résumé, mots-clés..."
                       class="md:col-span-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <select name="filiere_id" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Toutes les filières</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected(request('filiere_id') == $filiere->id)>{{ $filiere->nom }}</option>
                    @endforeach
                </select>

                <select name="annee_academique_id" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Toutes les années</option>
                    @foreach ($annees as $annee)
                        <option value="{{ $annee->id }}" @selected(request('annee_academique_id') == $annee->id)>{{ $annee->libelle }}</option>
                    @endforeach
                </select>

                <div class="md:col-span-4 flex justify-end gap-3">
                    <a href="{{ route('catalogue.index') }}" class="px-3 py-2 text-sm text-gray-600 underline">Réinitialiser</a>
                    <x-primary-button>Rechercher</x-primary-button>
                </div>
            </form>

            <div class="grid gap-4 md:grid-cols-2">
                @forelse ($memoires as $memoire)
                    <a href="{{ route('catalogue.show', $memoire) }}"
                       class="block bg-white shadow rounded-lg p-5 hover:shadow-md transition">
                        <h3 class="font-semibold text-gray-900">{{ $memoire->titre }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $memoire->auteurs->pluck('name')->join(' & ') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $memoire->filiere->nom ?? '' }} &middot; {{ $memoire->anneeAcademique->libelle ?? '' }}
                        </p>
                        <p class="text-sm text-gray-700 mt-3">{{ \Illuminate\Support\Str::limit($memoire->resume, 160) }}</p>
                    </a>
                @empty
                    <p class="text-gray-600 md:col-span-2">Aucun mémoire ne correspond à votre recherche.</p>
                @endforelse
            </div>

            {{ $memoires->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>