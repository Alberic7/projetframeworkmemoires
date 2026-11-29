<x-guest-layout>
    <h1 class="text-lg font-semibold mb-4">Inscription étudiant</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nom et prénoms" />
            <x-text-input id="name" class="block mt-1 w-full" type="text"
                          name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="matricule" value="Matricule" />
            <x-text-input id="matricule" class="block mt-1 w-full" type="text"
                          name="matricule" :value="old('matricule')" required />
            <x-input-error :messages="$errors->get('matricule')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="E-mail (facultatif)" />
            <x-text-input id="email" class="block mt-1 w-full" type="email"
                          name="email" :value="old('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="filiere_id" value="Filière" />
            <select id="filiere_id" name="filiere_id" required
                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">-- Choisir --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                        {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('filiere_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                          name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                          name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('login') }}">
                Déjà inscrit ?
            </a>
            <x-primary-button>S'inscrire</x-primary-button>
        </div>
    </form>
</x-guest-layout>