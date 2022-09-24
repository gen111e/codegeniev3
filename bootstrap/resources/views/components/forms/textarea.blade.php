@props(['name' => null, 'value'=> null])

<textarea @if($name) name="{{ $name }}" @endif {{ $attributes->merge([
        'class' => 'form-control'
    ]) }} id="{{ $name }}">

    {{ $value }}

</textarea>