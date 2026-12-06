@props(['icon' => 'bi-inbox', 'title' => 'Nothing here yet', 'message' => null])

<div class="empty-state">
    <span class="empty-state-icon"><i class="bi {{ $icon }}"></i></span>
    <h5>{{ $title }}</h5>
    @if ($message)
        <p class="mb-0">{{ $message }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-3">{{ $slot }}</div>
    @endif
</div>
