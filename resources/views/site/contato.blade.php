@extends('layouts.site')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@include('site.partials.meta-tags', $seo)

@section('content')
<div class="mx-auto max-w-xl">
    <h1 class="text-2xl sm:text-3xl">Fale conosco</h1>
    <p class="mt-2 text-ink-muted">Preencha o formulário e retornaremos em breve.</p>

    <x-ui.card class="mt-8 p-6">
        <form method="POST" action="{{ route('site.contato.store', $imobiliaria->subdominio) }}" class="space-y-5">
            @csrf
            @if (request('imovel'))
                <input type="hidden" name="imovel_id" value="{{ request('imovel') }}">
            @endif
            <x-ui.input name="nome" label="Nome" required />
            <x-ui.input name="email" type="email" label="E-mail" required />
            <x-ui.input name="telefone" label="Telefone" />
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
            <x-ui.textarea name="mensagem" label="Mensagem" rows="4" />

            <div class="rounded-lg bg-surface p-4 text-sm text-ink-muted">
                <p>
                    <strong class="text-ink">{{ $imobiliaria->nome }}</strong> utiliza a plataforma {{ config('imobplus.name') }} para receber seu contato.
                    Seus dados serão usados para responder sua solicitação.
                    Saiba mais em
                    <a href="{{ route('legal.privacidade') }}" target="_blank" class="text-accent hover:underline">Política de Privacidade</a>
                    e
                    <a href="{{ route('legal.titular') }}" target="_blank" class="text-accent hover:underline">Direitos do titular</a>.
                </p>
            </div>

            <label class="flex items-start gap-3 text-sm text-ink-muted">
                <input type="checkbox" name="consentimento" value="1" required class="mt-1 rounded border-border" @checked(old('consentimento'))>
                <span>Autorizo o tratamento dos meus dados pessoais para contato sobre imóveis e serviços desta imobiliária.</span>
            </label>

            <x-captcha.turnstile />

            <x-ui.button type="submit" class="w-full sm:w-auto">Enviar mensagem</x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
