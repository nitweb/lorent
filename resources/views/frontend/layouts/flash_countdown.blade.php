@push('scripts')
    <script src="{{ asset('assets/frontend/js/pages/countdown.js') }}?v=4" defer></script>
@endpush
<div class="lr-timer" data-end="{{ $end->getTimestamp() * 1000 }}" role="timer" aria-live="off" aria-label="Time left in this flash deal">
    <span>{{ $label ?? 'Ends in' }}</span>
    <b data-fc="h">00</b><i>:</i><b data-fc="m">00</b><i>:</i><b data-fc="s">00</b>
</div>
