<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyFormRequest;
use App\Models\Option;
use App\Models\Property;
use Illuminate\Http\Request;
// Permet de gérer les fichiers enregistrés dans le stockage Laravel.
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.properties.index', ['properties' => Property::orderBy('created_at','desc')->paginate(10)
             
           
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $property=new Property();

        $property->fill([
            'surface' => 40,
            'rooms' => 4,
            'bedrooms' => 1,
            'floor' => 0,
            'city' => 'Parakou',
            'postal_code' => '02 BP',
            'sold' => false,
            
        ]);

           
        return view('admin.properties.form', [
            'property'=> $property,
            'options'  => Option::pluck('name', 'id')
        
        ]);

        
    }

    /**
     * Store a newly created resource in storage.
     */
   
public function store(PropertyFormRequest $request)
{
    // Récupère toutes les données validées.
    $data = $request->validated();

    // Récupère séparément les options et les images.
    $options = $data['options'] ?? [];
    $pictures = $data['pictures'] ?? [];

    // Retire ces deux champs pour ne pas les envoyer dans la table properties.
    unset($data['options'], $data['pictures']);

    // Crée le bien immobilier avec ses informations classiques.
    $property = Property::create($data);

    // Associe les options sélectionnées au bien.
    $property->options()->sync($options);

    // Parcourt les images envoyées par le formulaire.
    foreach ($pictures as $index => $picture) {

        // Enregistre chaque image dans storage/app/public/properties.
        $path = $picture->store('properties', 'public');

        // Crée l'enregistrement de l'image en passant par la relation.
        $property->pictures()->create([
            'path' => $path,
            'position' => $index,
        ]);
    }
    // Retourne vers la liste des biens avec un message de succès.
    return redirect()->route('admin.property.index')
        ->with('success', 'Le bien a été bien ajouté');
}


    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
   {
    // Charge les images et les options associées au bien.
    $property->load(['pictures', 'options']);

    // Retourne le formulaire avec le bien et la liste des options disponibles.
    return view('admin.properties.form', [
        'property' => $property,
        'options' => Option::pluck('name', 'id')
    ]);
     }
    /**
     * Update the specified resource in storage.
     */
    
public function update(PropertyFormRequest $request, Property $property)
{
    // Récupère les données validées.
    $data = $request->validated();

    // Récupère séparément les options, les nouvelles images et les suppressions.
    $options = $data['options'] ?? [];
    $pictures = $data['pictures'] ?? [];
    $deletePictures = $data['delete_pictures'] ?? [];

    // Retire les champs qui ne correspondent pas aux colonnes de properties.
    unset($data['options'], $data['pictures'], $data['delete_pictures']);

    // Met à jour les informations classiques du bien.
    $property->update($data);

    // Synchronise les options : ajoute les nouvelles et retire les anciennes.
    $property->options()->sync($options);

    // Supprime uniquement les images appartenant à ce bien et sélectionnées.
    foreach ($deletePictures as $pictureId) {

        // Recherche l'image dans la relation du bien actuel.
        $picture = $property->pictures()->find($pictureId);

        // Vérifie que l'image existe avant de la supprimer.
        if ($picture) {

            // Supprime le fichier physique du stockage.
            Storage::disk('public')->delete($picture->path);

            // Supprime son enregistrement dans la base de données.
            $picture->delete();
        }
    }

    // Détermine la prochaine position des nouvelles images.
    $position = $property->pictures()->max('position') ?? -1;

    // Enregistre les nouvelles images.
    foreach ($pictures as $picture) {

        // Stocke le fichier dans le dossier public/properties.
        $path = $picture->store('properties', 'public');

        // Associe la nouvelle image au bien.
        $property->pictures()->create([
            'path' => $path,
            'position' => ++$position,
        ]);
    }

    // Retourne vers la liste des biens.
    return redirect()->route('admin.property.index')
        ->with('success', 'Bien mis à jour avec succès');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('admin.property.index')->with('success','Bien supprimé avec success');
    }

    
    /**
     * Envoie une image vers Cloudinary et retourne son URL HTTPS sécurisée.
     */
    private function uploadToCloudinary(\Illuminate\Http\UploadedFile $file): string
    {
        // Récupère les identifiants Cloudinary depuis config/services.php.
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey    = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        // Vérifie que toutes les variables d'environnement sont bien présentes.
        if (!$cloudName || !$apiKey || !$apiSecret) {
            throw new \RuntimeException('Configuration Cloudinary incomplète dans les variables d’environnement.');
        }

        // Prépare le dossier cible, l'horodatage et la signature attendue par l'API Cloudinary.
        $timestamp = time();
        $folder    = 'properties';
        $signature = sha1("folder={$folder}&timestamp={$timestamp}{$apiSecret}");

        // Envoie le fichier en multipart/form-data vers l'endpoint d'upload Cloudinary.
        $response = \Illuminate\Support\Facades\Http::attach(
            'file',
            fopen($file->getRealPath(), 'r'),
            $file->getClientOriginalName()
        )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
            'api_key'   => $apiKey,
            'timestamp' => $timestamp,
            'folder'    => $folder,
            'signature' => $signature,
        ]);

        // Lève une exception explicite si l'upload échoue.
        if (!$response->successful()) {
            throw new \RuntimeException('Échec de l’upload Cloudinary : ' . $response->body());
        }

        // Retourne l'URL HTTPS à enregistrer dans property_pictures.path.
        return $response->json('secure_url');
    }




    
}
