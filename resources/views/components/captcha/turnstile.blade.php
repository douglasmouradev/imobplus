@if (config('imobplus.turnstile.enabled'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <div
        class="cf-turnstile"
        data-sitekey="{{ config('imobplus.turnstile.site_key') }}"
        data-theme="light"
    ></div>
    @error('cf-turnstile-response')
        <p class="ui-field-error">{{ $message }}</p>
    @enderror
@endif
