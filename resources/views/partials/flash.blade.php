@if (session('success'))
    <div class="flash flash-success" role="status">
        <span>{{ session('success') }}</span>
        <button type="button" data-flash-close aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="flash flash-error" role="alert">
        <span>{{ session('error') }}</span>
        <button type="button" data-flash-close aria-label="Dismiss notification">&times;</button>
    </div>
@endif
