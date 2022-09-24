@props(['name' => ''])

<input @if($name) name="{{ $name }}" @endif {{ $attributes->merge(['class' => ''])}} />