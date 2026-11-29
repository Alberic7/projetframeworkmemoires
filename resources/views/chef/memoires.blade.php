<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Mémoires de la filière {{ auth()->user()->filiere->nom ?? '' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <form method="GET" class="flex flex-wrap gap-3 items-center">
                <select name="annee_academique_id" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Toutes les années</option>
                    @foreach ($annees as $annee)
                        <option value="{{ $annee->id }}" @selected(request('annee_academique_id') == $annee->id)>{{ $annee->libelle }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filtrer</x-primary-button>
            </form>

            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Auteur(s)</th>
                            <th class="px-4 py-3">Encadreur</th>
                            <th class="px-4 py-3">Année</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($memoires as $memoire)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $memoire->titre }}</td>
                                <td class="px-4 py-3">{{ $memoire->auteurs->pluck('name')->join(' & ') }}</td>
                                <td class="px-4 py-3">{{ $memoire->encadreur }}</td>
                                <td class="px-4 py-3">{{ $memoire->anneeAcademique->libelle ?? '' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('catalogue.show', $memoire) }}" class="text-indigo-600 hover:underline">Voir</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun mémoire validé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $memoires->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>