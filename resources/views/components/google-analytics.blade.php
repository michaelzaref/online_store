@props(['id' => config('analytics.measurement_id')])

@if($id)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $id }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ $id }}');
    window.gaMeasurementId = '{{ $id }}';
    window.gaEvent = function(name, params) {
        if (typeof gtag === 'function') gtag('event', name, params || {});
    };
    window.gaPageView = function(path, title) {
        if (typeof gtag !== 'function') return;
        gtag('event', 'page_view', {
            page_path: path || window.location.pathname + window.location.search,
            page_title: title || document.title,
            page_location: window.location.href,
        });
    };
</script>
@endif
