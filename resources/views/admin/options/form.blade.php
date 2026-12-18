@extends('admin.admin')

@section('title', $option->exists ? "Editer une option" : "Créer une option")

@section('content')

  <h1>@yield('title')</h1>

  <form class="vstack gap-2" action="{{route($option->exists ? 'admin.option.update' : 'admin.option.store', $option)}}" method="POST">

     @csrf
     @method($option->exists ? 'put': 'post')

     @include('shared.input',['label'=>'Nom' , 'value'=>$option->name, 'name'=> 'name'])


     <button class="btn btn-primary" style="width: 20%">

       @if ($option->exists)

         Modifier
           
       @else
           Créer
       @endif
     </button>

     
</form>
   
    
@endsection