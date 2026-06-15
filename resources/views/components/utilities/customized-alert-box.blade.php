@props(['message'])

<div id="customAlert" class="alert-overlay active">
    <div class="alert-box">
        @if (session('success'))            
            <h2 class="alert-title">Success</h2>
        @endif

        @if (session('error'))
            <h2 class="alert-title text-danger">Error</h2>
        @endif
        <p class="alert-text">{{ $message }}</p>
        <button class="alert-btn custom-alert-close">Got it</button>
    </div>
</div>