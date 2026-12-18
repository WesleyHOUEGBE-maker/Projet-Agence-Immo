<x-mail::message>
# Nouvelle demande de contact

Bonjour,

Une nouvelle demande de renseignements concernant un bien immobilier vient d'être reçue sur votre site.

<x-mail::panel>
**Bien concerné :**

{{ $property->title }}

**Nom du visiteur :** {{ $data['full_name'] }}

**Téléphone :** {{ $data['phone'] }}

**Adresse e-mail :** {{ $data['email'] }}
</x-mail::panel>

### Message du visiteur

{{ $data['message'] }}

<x-mail::button :url="route('bien.show', ['slug' => $property->getSlug(), 'property' => $property])">
Consulter le bien immobilier
</x-mail::button>

Merci de prendre contact avec ce visiteur dans les meilleurs délais.

Cordialement,

**L'équipe de l'agence immobilière**
</x-mail::message>