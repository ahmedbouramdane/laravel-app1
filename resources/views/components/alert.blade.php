@props(['type', 'classes'])

@isset($classes)
    <div class="alert alert-{{ $type }} {{ $classes }}" ondblclick="this.style.display = 'none'">
        {{ $slot }}
    </div>
@else
    <div class="alert alert-{{ $type }}" ondblclick="this.style.display = 'none'">
        {{ $slot }}
    </div>
@endisset
