
<x-guest-layout>

    {{-- En-tête de la page --}}
    <div class="text-center mb-7">

        <h2 class="text-2xl font-bold text-slate-800">
            Confirmation du mot de passe
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            Vérification de sécurité
        </p>

    </div>

    {{-- Explication --}}
    <div class="mb-6 rounded-lg bg-blue-50 border border-blue-100 p-4">

        <p class="text-sm text-blue-800 leading-relaxed">
            Cette opération nécessite une vérification supplémentaire.
            Veuillez confirmer votre mot de passe pour continuer.
        </p>

    </div>

    {{-- Formulaire de confirmation --}}
    <form method="POST" action="{{ route('password.confirm') }}">

        @csrf

        {{-- Champ mot de passe --}}
        <div class="mb-6">

            <x-input-label
                for="password"
                value="Mot de passe"
                class="font-semibold text-slate-700"
            />

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-lg border-slate-300
                       focus:border-blue-500 focus:ring-blue-500"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="current-password"
                placeholder="Saisissez votre mot de passe"
            />

            {{-- Affichage des erreurs --}}
            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        {{-- Bouton de confirmation --}}
        <button
            type="submit"
            class="w-full rounded-lg bg-blue-600 py-3 px-4
                   text-white font-semibold shadow-md
                   hover:bg-blue-700 transition duration-200"
        >
            Confirmer mon identité
        </button>

    </form>

</x-guest-layout>
