@if (filled(config('imobplus.analytics_id')))
<script defer data-domain="{{ parse_url(config('imobplus.platform_url'), PHP_URL_HOST) }}" src="https://plausible.io/js/script.js"></script>
@endif
