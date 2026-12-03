<x-layouts.app title="Inscription Étudiant">
<div class="mx-auto max-w-lg my-8 sm:my-12">
    <div class="rounded-2xl border border-slate-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-8 shadow-sm">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Inscription Étudiant</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">Créez votre compte pour soumettre ou co-signer un mémoire</p>
        </div>

        <x-alert />

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="nom" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Nom <span class="text-rose-500">*</span></label>
                    <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required
                        class="w-full rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                </div>
                <div>
                    <label for="prenom" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Prénom <span class="text-rose-500">*</span></label>
                    <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" required
                        class="w-full rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                </div>
            </div>

            <div>
                <label for="matricule" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Matricule Étudiant <span class="text-rose-500">*</span></label>
                <input id="matricule" type="text" name="matricule" value="{{ old('matricule') }}" required placeholder="ex: 20240099"
                    class="w-full rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                <p class="mt-1 text-xs text-slate-500 dark:text-gray-400">Votre matricule servira d'identifiant de connexion et pour les dépôts en binôme.</p>
            </div>

            <div>
                <label for="filiere_id" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Filière <span class="text-rose-500">*</span></label>
                <select id="filiere_id" name="filiere_id" required
                    class="w-full rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                    <option value="">Sélectionnez votre filière</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                            {{ $filiere->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-1">Mot de passe <span class="text-rose-500">*</span></label>
                <input id="password" type="password" name="password" required minlength="8" placeholder="8 caractères minimum"
                    class="w-full rounded-lg border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 py-3 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition mt-2">
                Créer mon compte
            </button>

            <p class="text-center text-xs text-slate-500 dark:text-gray-400 pt-2">
                Déjà inscrit ? <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Se connecter</a>
            </p>
        </form>
    </div>
</div>
</x-layouts.app>
