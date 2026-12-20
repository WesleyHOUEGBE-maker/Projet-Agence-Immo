<x-guest-layout>

    {{-- Titre du formulaire --}}
    <div class="mb-7 text-center">

        <h2 class="text-2xl font-bold text-slate-800">
            Connexion administrateur
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            Connectez-vous pour accéder à votre espace.
        </p>

    </div>

    {{-- Message de session --}}
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    {{-- Formulaire de connexion --}}
    <form method="POST" action="{{ route('login') }}">

        @csrf

        {{-- Adresse e-mail --}}
        <div class="mb-5">

            <x-input-label
                for="email"
                value="Adresse e-mail"
                class="font-semibold text-slate-700"
            />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-lg border-slate-300
                       focus:border-blue-500 focus:ring-blue-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Votre adresse e-mail"
            />

            {{-- Erreurs de validation --}}
            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        {{-- Mot de passe --}}
        <div class="mb-5">

            <x-input-label
                for="password"
                value="Mot de passe"
                class="font-semibold text-slate-700"
            />

            {{-- Champ et bouton afficher/masquer --}}
            <div class="relative mt-2">

                <x-text-input
                    id="password"
                    class="block w-full rounded-lg border-slate-300
                           focus:border-blue-500 focus:ring-blue-500 pr-20"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Votre mot de passe"
                />

                <button
                    type="button"
                    id="togglePassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2
                           text-sm font-semibold text-blue-600"
                >
                    Afficher
                </button>

            </div>

            {{-- Erreurs de validation --}}
            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        {{-- Options de connexion --}}
        <div class="flex flex-col gap-4 sm:flex-row
                    sm:items-center sm:justify-between mb-6">

            {{-- Se souvenir de moi --}}
            <label for="remember_me"
                   class="inline-flex items-center gap-2">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-blue-600
                           focus:ring-blue-500"
                >

                <span class="text-sm text-slate-600">
                    Se souvenir de moi
                </span>

            </label>

            {{-- Mot de passe oublié --}}
            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="text-sm text-blue-600 hover:text-blue-800"
                >
                    Mot de passe oublié ?
                </a>

            @endif

        </div>

        {{-- Bouton de connexion --}}
        <button
            type="submit"
            class="w-full rounded-lg bg-blue-600 py-3 px-4
                   text-white font-semibold shadow-md
                   hover:bg-blue-700 transition duration-200"
        >
            Se connecter
        </button>

    </form>

    {{-- Script pour afficher ou masquer le mot de passe --}}
    <script>

        // Récupération des éléments HTML.
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        // Gestion du clic sur le bouton.
        togglePassword.addEventListener('click', function () {

            // Vérification du type actuel du champ.
            if (passwordInput.type === 'password') {

                // Afficher le mot de passe.
                passwordInput.type = 'text';
                togglePassword.textContent = 'Masquer';

            } else {

                // Masquer le mot de passe.
                passwordInput.type = 'password';
                togglePassword.textContent = 'Afficher';

            }

        });

    </script>

</x-guest-layout>