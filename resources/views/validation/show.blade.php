<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Vérification : {{ $memoire->titre }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow rounded-lg p-6 space-y-4">
                <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Auteur(s)</dt>
                        <dd class="font-medium">
                            @foreach ($memoire->auteurs as $auteur)
                                {{ $auteur->name }} ({{ $auteur->matricule }}){{ $loop->last ? '' : ' & ' }}
                            @endforeach
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Encadreur</dt>
                        <dd class="font-medium">{{ $memoire->encadreur }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Filière / Année</dt>
                        <dd class="font-medium">
                            {{ $memoire->filiere->nom ?? '' }} &middot; {{ $memoire->anneeAcademique->libelle ?? '' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Score de plagiat</dt>
                        <dd class="font-medium {{ ($memoire->score_plagiat ?? 0) >= 50 ? 'text-red-700' : '' }}">
                            {{ is_null($memoire->score_plagiat) ? 'Non calculé' : $memoire->score_plagiat.' %' }}
                        </dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-sm text-gray-500">Résumé</h3>
                    <p class="mt-1 text-gray-800 whitespace-pre-line">{{ $memoire->resume }}</p>
                </div>

                <a href="{{ route('memoires.pdf', $memoire) }}" target="_blank"
                   class="inline-block px-3 py-2 text-sm rounded border hover:bg-gray-50">
                    Ouvrir le PDF
                </a>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <form method="POST" action="{{ route('validation.valider', $memoire) }}"
                      class="bg-white shadow rounded-lg p-5"
                      onsubmit="return confirm('Valider ce mémoire ?')">
                    @csrf
                    <h3 class="font-semibold text-green-700 mb-3">Valider</h3>
                    <p class="text-sm text-gray-600 mb-4">Le mémoire sera publié dans le catalogue.</p>
                    <button class="px-4 py-2 text-sm rounded bg-green-600 text-white hover:bg-green-700">Valider</button>
                </form>

                <form method="POST" action="{{ route('validation.rejeter', $memoire) }}"
                      class="bg-white shadow rounded-lg p-5">
                    @csrf
                    <h3 class="font-semibold text-red-700 mb-3">Rejeter</h3>
                    <x-input-label for="motif_rejet" value="Motif (obligatoire)" />
                    <textarea id="motif_rejet" name="motif_rejet" rows="3" required
                              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('motif_rejet') }}</textarea>
                    <x-input-error :messages="$errors->get('motif_rejet')" class="mt-2" />
                    <button class="mt-3 px-4 py-2 text-sm rounded bg-red-600 text-white hover:bg-red-700">Rejeter</button>
                </form>
            </div>

            <a href="{{ route('validation.index') }}" class="text-sm text-gray-600 underline">&larr; Retour à la liste</a>
        </div>
    </div>
</x-app-layout>