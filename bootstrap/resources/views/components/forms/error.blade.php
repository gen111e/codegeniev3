@props(['name'])

@error($name)
    <span {{ $attributes->merge(['class' => '']) }} >{{ $message }}</span>
@enderror