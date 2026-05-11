@props([
    'title' => null,
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'sn-card p-4 p-md-5']) }}>
    @if ($title)
        <h2 class="h4 fw-semibold mb-2">{{ $title }}</h2>
    @endif

    @if ($subtitle)
        <p class="text-muted mb-4">{{ $subtitle }}</p>
    @endif

    {{ $slot }}
</section>
