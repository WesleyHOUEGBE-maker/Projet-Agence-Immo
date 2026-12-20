
<x-guest-layout>

    {{-- En-tête de la page --}}
    <div class="text-center mb-7">

        <h2 class="text-2xl font-bold text-slate-800">
            Mot de passe oublié ?
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            Récupération de votre accès administrateur
        </p>

    </div>

    {{-- Explication de la procédure --}}
    <div class="mb-6 rounded-lg bg-blue-50 border border-blue-100 p-4">

        <p class="text-sm text-blue-800 leading-relaxed">
            Pas d'inquiétude ! Saisissez votre adresse e-mail.
            Nous vous enverrons un lien qui vous permettra
            de définir un nouveau mot de passe.
        </p>

    </div>

    {{-- Message de confirmation de session --}}
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    {{-- Formulaire de demande de réinitialisation --}}
    <form method="POST" action="{{ route('password.email') }}">

        @csrf

        {{-- Adresse e-mail --}}
        <div class="mb-6">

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
                placeholder="admin@wesleyimmo.com"
            />

            {{-- Erreurs de validation --}}
            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        {{-- Bouton d'envoi --}}
        <button
            type="submit"
            class="w-full rounded-lg bg-blue-600 py-3 px-4
                   text-white font-semibold shadow-md
                   hover:bg-blue-700 transition duration-200"
        >
            Envoyer le lien de réinitialisation
        </button>

    </form>

    {{-- Retour à la connexion --}}
    <div class="text-center mt-6">

        <a
            href="{{ route('login') }}"
            class="text-sm font-medium text-blue-600 hover:text-blue-800"
        >
            ← Retour à la connexion
        </a>

    </div>

</x-guest-layout>
