@extends('admin.admin')

@section('title',$property-> exists ? "Editer un bien" : "Creer un bien")

@section('content')

    <h1>@yield('title')</h1>

    <form class="vstack gap-2"  action="{{ route($property->exists ? 'admin.property.update' : 'admin.property.store',$property)}}" method="POST" enctype="multipart/form-data">

        @csrf
        @method($property->exists? 'put':'post')

        <div class="row">
            @include('shared.input',['label'=>'Titre' , 'value'=>$property->title, 'class'=> 'col' ,'name'=> 'title'])


            <div class="col row">

                   @include('shared.input',['label'=>'Surface' , 'value'=>$property->surface, 'class'=> 'col', 'name'=> 'surface'])
                   @include('shared.input',['label'=>'Prix' , 'value'=>$property->price, 'class'=> 'col', 'name'=> 'price'])
            </div>
            

        </div>

            @include('shared.input',['label' => 'Description', 'value'=>$property->description, 'name'=> 'description' , 'type' => 'textarea'])

            <div class="row">

                   @include('shared.input',['label'=>'Pièces' , 'value'=>$property->rooms, 'class'=> 'col', 'name'=> 'rooms'])
                   @include('shared.input',['label'=>'Chambres' , 'value'=>$property->bedrooms, 'class'=> 'col', 'name'=> 'bedrooms'])
                   @include('shared.input',['label'=>'Nombre d\'étages' , 'value'=>$property->floor, 'class'=> 'col' ,'name'=> 'floor'])


            </div>


            <div class="row">

                   @include('shared.input',['label'=>'Ville' , 'value'=>$property->city, 'class'=> 'col', 'name'=> 'city'])
                   @include('shared.input',['label'=>'Adresse' , 'value'=>$property->address, 'class'=> 'col', 'name'=> 'address'])
                   @include('shared.input',['label'=>'Code Postal' , 'value'=>$property->postal_code, 'class'=> 'col' ,'name'=> 'postal_code'])

            </div>
            @include('shared.select',['label'=>'Options' , 'value'=>$property->options()->pluck('id'),  'name'=> 'options', 'multiple' => true , 'options'  => $options])
            @include('shared.files', ['label' => 'Photos du bien','name' => 'pictures','multiple' => true,'value' => $property->pictures])


            @include('shared.checkbox',['label'=>'Vendu' , 'value'=>$property->sold,  'name'=> 'sold'])





        <div>

            

            <button class="btn btn-primary">
                @if ($property->exists)
                    Modifier
                @else
                    Créer
                @endif
            </button>
        </div>
    </form>
    
@endsection