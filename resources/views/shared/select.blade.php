@php
    $name ??= '';
    $label ??= ucfirst($name);
    $class ??= null;
    $value ??= [];
    

    
@endphp

<div @class(["form-group", $class])>

    <label for="{{ $name }}">{{ $label }}</label>

    <select
        id="{{ $name }}" name="{{ $name}}[]" class="form-select"  multiple >

        @foreach ($options as $k => $v)

         @php
             /*

             1- On vérifie si l'ID ($k) existe dans notre liste de valeurs sélectionnées
             2- On transforme tout en tableau pour être sûr 

             */
                    $selected= collect($value)->contains($k);
         @endphp

            <option
                value="{{ $k }}" {{$selected? 'selected': ''}} >
                {{ $v }}
            </option>

        @endforeach

    </select>

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>