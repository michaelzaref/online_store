@php $gaEvents = session('ga_events', []); @endphp
@if(!empty($gaEvents) && config('analytics.measurement_id'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof gaEvent !== 'function') return;
        @foreach($gaEvents as $event)
        gaEvent(@json($event['name']), @json($event['params'] ?? []));
        @endforeach
    });
</script>
@endif
