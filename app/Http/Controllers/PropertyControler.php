<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyContactRequest;
use App\Http\Requests\SearchPropertyRequest;
use App\Mail\PropertyContactMail;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PropertyControler extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SearchPropertyRequest $request)
    {
          $query= Property::query()->orderBy('created_at', 'desc');

          if($price = $request->validated('price')){

            $query=$query->where('price', '<=', $price);
          }


          if($surface = $request->validated('surface')){

            $query=$query->where('surface', '>=', $surface);
          }

          if($rooms = $request->validated('rooms')){

            $query=$query->where('rooms', '=', $rooms);
          }


          if($title = $request->validated('title')){

            $query=$query->where('title', 'like', "%{$title}%");
          }

        return view('property_listing.index', [
            
        'properties' => $query->paginate(12), 

        'input' => $request->validated()

        ]);
        
    }

   

    /**
     * Display the specified resource.
     */
    public function show(string $slug , Property $property)
    {
        $expectedslug = $property->getSlug();

        if($slug !== $expectedslug){

        return redirect()->route('bien.show', [$expectedslug, $property]);
        }

        return view('property_listing.show', ['property' => $property]);
    }


    public function contact(Property $property, PropertyContactRequest $request)
{
    Mail::to(config('mail.admin_address'))
        ->send(new PropertyContactMail($property, $request->validated()));

    return back()->with('success', 'Votre demande a bien été envoyée');
}
    
}