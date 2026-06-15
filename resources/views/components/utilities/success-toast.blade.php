@props(["message"])

{{-- toast message component --}}
<div id="toast" class="{{ session('failed') ? 'bg-danger' : "" }}">
    <div id="img">
        @if (session('success'))
            <i class="bi bi-check-circle-fill"></i>
        @endif
        @if (session('failed'))
            <i class="bi bi-x-square-fill"></i>
        @endif
    </div>
    <div id="desc">{{ $message }}</div>
</div>
