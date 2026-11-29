<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Mémoires à vérifier</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Auteur(s)</th>
                            <th class="px-4 py-3">Filière</th>
                            <th class="px-4 py-3">Déposé le</th>
                            <th class="px-4 py-3">Plagiat</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($memoires as $memoire)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $memoire->titre }}</td>
                                <td class="px-4 py-3">{{ $memoire->auteurs->pluck('name')->join(' & ') }}</td>
                                <td class="px-4 py-3">{{ $memoire->filiere->nom ?? '' }}</td>
                                <td class="px-4 py-3">{{ $memoire->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    @if (!is_null($memoire->score_plagiat))
                                        <span class="{{ $memoire->score_plagiat >= 50 ? 'text-red-700 font-semibold' : 'text-gray-700' }}">
                                            {{ $memoire->score_plagiat }} %
                                        </span>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    {{ $memoire->statut === 'en_verification' ? 'En vérification' : 'Soumis' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('validation.show', $memoire) }}"
                                       class="px-3 py-1 rounded bg-indigo-600 text-white hover:bg-indigo-700">Examiner</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun mémoire en attente.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $memoires->links() }}</div>
        </div>
    </div>
</x-app-layout>