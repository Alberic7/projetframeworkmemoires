<x-guest-layout>
    <h1 class="text-lg font-semibold mb-4">Connexion</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="identifiant" value="Matricule (étudiant) ou e-mail" />
            <x-text-input id="identifiant" class="block mt-1 w-full" type="text"
                          name="identifiant" :value="old('identifiant')" required autofocus />
            <x-input-error :messages="$errors->get('identifiant')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                          name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label class="inline-flex items-center mt-4">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600">
            <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
        </label>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('register') }}">
                Étudiant ? Créer un compte
            </a>
            <x-primary-button>Se connecter</x-primary-button>
        </div>
    </form>
</x-guest-layout>