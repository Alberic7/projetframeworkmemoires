<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Statistiques</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Totaux --}}
            <div class="grid gap-4 grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    'memoires'   => 'Mémoires déposés',
                    'valides'    => 'Validés',
                    'a_verifier' => 'À vérifier',
                    'rejetes'    => 'Rejetés',
                    'lectures'   => 'Lectures',
                ] as $cle => $libelle)
                    <div class="bg-white shadow rounded-lg p-4 text-center">
                        <p class="text-2xl font-bold text-indigo-700">{{ $totaux[$cle] ?? 0 }}</p>
                        <p class="text-sm text-gray-600">{{ $libelle }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Graphiques --}}
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="bg-white shadow rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Mémoires par filière</h3>
                    <canvas data-chart="bar" data-titre="Mémoires"
                            data-labels="{{ json_encode(array_keys($parFiliere)) }}"
                            data-values="{{ json_encode(array_values($parFiliere)) }}"></canvas>
                </div>

                <div class="bg-white shadow rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Mémoires par année académique</h3>
                    <canvas data-chart="bar" data-titre="Mémoires"
                            data-labels="{{ json_encode(array_keys($parAnnee)) }}"
                            data-values="{{ json_encode(array_values($parAnnee)) }}"></canvas>
                </div>

                <div class="bg-white shadow rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Répartition par statut</h3>
                    <div class="max-w-xs mx-auto">
                        <canvas data-chart="doughnut" data-titre="Statut"
                                data-labels="{{ json_encode(array_keys($parStatut)) }}"
                                data-values="{{ json_encode(array_values($parStatut)) }}"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Mémoires les plus lus</h3>
                    <ol class="divide-y text-sm">
                        @forelse ($plusLus as $memoire)
                            <li class="py-2 flex justify-between gap-3">
                                <a href="{{ route('catalogue.show', $memoire) }}" class="hover:underline">{{ $memoire->titre }}</a>
                                <span class="text-gray-600 whitespace-nowrap">{{ $memoire->lectures_count }} lecture(s)</span>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Aucune lecture enregistrée.</li>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>