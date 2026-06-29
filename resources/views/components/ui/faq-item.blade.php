@props(['question', 'answer'])

<div {{ $attributes->class(['ui-landing-faq-item']) }} x-data="{ open: false }">
    <button type="button" class="ui-landing-faq-trigger" @click="open = ! open" :aria-expanded="open">
        <span>{{ $question }}</span>
        <svg class="h-5 w-5 shrink-0 text-ink-muted transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    <div class="ui-landing-faq-panel" x-show="open" x-cloak>
        <p class="pb-5 pr-8">{{ $answer }}</p>
    </div>
</div>
