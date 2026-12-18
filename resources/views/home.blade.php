@extends('base')

@section('title','Home page Wesley-Immo')

@section('content')

    <div class="bg-light p-5 text-center">
        <div class="container">

             <h1>Agence Wesley-Immo</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium dolor perferendis exercitationem ipsam sit quia harum labore et explicabo, neque, quaerat in, nobis voluptatum dolorum natus itaque amet optio facere.</p>

        </div>
    </div>

    <div class="container">

        <h2>Nos derniers biens</h2>

        <div class="row">

            @foreach ($properties as $property)
            
            <div class="col">

                @include('property_listing.card')




            </div>
             @endforeach
        </div>
    </div>
    
@endsection