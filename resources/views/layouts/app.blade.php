<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
</head>
<body>
    @include('layouts.partials.skip-link')
    @yield('body')
    <x-ui.confirm-dialog />
    <x-cookie-consent />
    @include('layouts.partials.ai-widget')
</body>
</html>
