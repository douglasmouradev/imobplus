@props(['title'])

<section {{ $attributes->class(['ui-card']) }}>
    <div class="ui-card-header">
        <h2 class="text-base font-medium text-ink">{{ $title }}</h2>
    </div>
    <div class="ui-card-body">
        {{ $slot }}
    </div>
</section>
