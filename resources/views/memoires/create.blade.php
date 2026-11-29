<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Déposer un mémoire</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('memoires.store') }}" enctype="multipart/form-data"
                  class="bg-white shadow rounded-lg p-6 space-y-5">
                @csrf

                <div>
                    <x-input-label for="titre" value="Titre" />
                    <x-text-input id="titre" name="titre" class="block mt-1 w-full" :value="old('titre')" required />
                    <x-input-error :messages="$errors->get('titre')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="resume" value="Résumé" />
                    <textarea id="resume" name="resume" rows="5" required
                              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('resume') }}</textarea>
                    <x-input-error :messages="$errors->get('resume')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="mots_cles" value="Mots-clés (séparés par des virgules)" />
                    <x-text-input id="mots_cles" name="mots_cles" class="block mt-1 w-full" :value="old('mots_cles')" />
                    <x-input-error :messages="$errors->get('mots_cles')" class="mt-2" />
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="encadreur" value="Encadreur" />
                        <x-text-input id="encadreur" name="encadreur" class="block mt-1 w-full" :value="old('encadreur')" required />
                        <x-input-error :messages="$errors->get('encadreur')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="annee_academique_id" value="Année académique" />
                        <select id="annee_academique_id" name="annee_academique_id" required
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Choisir --</option>
                            @foreach ($annees as $annee)
                                <option value="{{ $annee->id }}" @selected(old('annee_academique_id') == $annee->id)>
                                    {{ $annee->libelle }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('annee_academique_id')" class="mt-2" />
                    </div>
                </div>

                <div class="border border-indigo-200 bg-indigo-50 rounded-md p-4">
                    <x-input-label for="binome_matricule" value="Matricule du binôme (facultatif)" />
                    <x-text-input id="binome_matricule" name="binome_matricule" class="block mt-1 w-full"
                                  :value="old('binome_matricule')" />
                    <p class="text-xs text-gray-600 mt-1">
                        Le binôme doit être un étudiant inscrit et devra confirmer la co-signature.
                        Tant qu'il n'a pas répondu, le mémoire reste « en attente du binôme ».
                    </p>
                    <x-input-error :messages="$errors->get('binome_matricule')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="fichier" value="Fichier PDF" />
                    <input id="fichier" name="fichier" type="file" accept="application/pdf" required
                           class="block mt-1 w-full text-sm text-gray-700">
                    <x-input-error :messages="$errors->get('fichier')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="embargo_jusqu_au" value="Embargo jusqu'au (facultatif)" />
                    <x-text-input id="embargo_jusqu_au" name="embargo_jusqu_au" type="date" class="block mt-1"
                                  :value="old('embargo_jusqu_au')" />
                    <x-input-error :messages="$errors->get('embargo_jusqu_au')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm text-gray-600 underline">Annuler</a>
                    <x-primary-button>Déposer</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>