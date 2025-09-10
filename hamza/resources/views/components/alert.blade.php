{{-- <div class="alert alert-{{ $validType }}" {{ $attributes }} role="alert">
    {{ $message }}
</div> --}}
{{-- <div {{ $attributes->merge(['class' => 'alert alert-'.$validType,
 'role' => 'alert' ]) }} >
    {{ $message }}
</div> --}}
{{-- <div {{ $attributes->merge(['class' => 'alert alert-'.$validType,
 'role' => $attributes->prepends('alert') ]) }} >
    {{ $message }}
</div> --}}

{{-- <div {{ $attributes->class(['alert-dismissible fade show' => $dismissible])->merge(['class' => 'alert alert-'.$validType,
 'role' => $attributes->prepends('alert') ]) }} >
    {{ $message }}
    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div> --}}

{{-- ! Slot Components --}}
<div {{ $attributes->class(['alert-dismissible fade show' => $dismissible])->merge(['class' => 'alert alert-'.$validType,
 'role' => $attributes->prepends('alert') ]) }} >
    @isset($title)
        <h4 {{ $title->attributes->class(['alert-heading']) }} >{{ $title }}</h4>
        <hr>     
    @endisset

    @if ($slot->isEmpty())
        <p>This is default text if slot is empty</p>
    @else
        {{ $slot }}
    @endif

    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>