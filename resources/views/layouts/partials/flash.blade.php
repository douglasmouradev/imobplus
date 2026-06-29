@if (session('status'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        x-init="setTimeout(() => show = false, 6000)"
        class="ui-toast ui-toast-success mb-6"
        role="status"
    >
        <p class="flex-1">{{ session('status') }}</p>
        <button type="button" @click="show = false" class="ui-toast-close" aria-label="Fechar">×</button>
    </div>
@endif

@if (isset($errors) && is_object($errors) && method_exists($errors, 'any') && $errors->any())
    <div class="ui-alert-error mb-6">
        <ul class="list-disc space-y-1 pl-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
