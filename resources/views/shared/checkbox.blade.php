@php
    $class ??= 'null'
@endphp

<div @class(["form-check form-switch", $class])>

    <input type="hidden" name="{{ $name}}" value="0">
    <input type="checkbox" name="{{$name}}" role="switch" id="{{$name}}" class="form-check-input @error($name) is-invalid @enderror" value="1" @checked(old($name,$value ?? false))>

     <label for="{{ $name }}" class="form-check-label">{{$label}}</label>

      @error($name)
        <div class="invalid-feedback">
            {{$message}}
        </div>
    @enderror




</div>