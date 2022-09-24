@props(['name' => '', 'options' => [], 'selected' => null])

<select @if($name) name="{{ $name }}" @endif {!! $attributes->merge(['class' => 'form-select']) !!}>
    <option value="">Select One</option>
    @foreach ($options as $key=>$value)
    <option value="{{ $key }}" 

        @if(is_array($selected))  
            {{ in_array($key, $selected) ? 'selected' : '' }}
        @else
           {{ $key == $selected ? 'selected' : '' }}
        @endif

    >
    {{ $value }}
    </option>
    @endforeach
</select>