@props(['message', 'action' => null, 'href' => null])
<div class="card flex flex-col items-center gap-4 py-10 text-center">
    <img src="{{ asset('images/logo-icon.png') }}" alt="" class="size-16 opacity-80" width="64" height="64">
    <p class="max-w-md text-muted-foreground">{{ $message }}</p>
    @if ($action)
        <a href="{{ $href }}" class="btn btn-primary"><x-icon name="plus" size="18" />{{ $action }}</a>
    @endif
</div>
