<a {{ $attributes->merge(['class' => 'btn btn-primary']) }}>
    {{ $slot ?? 'Update' }}
</a>