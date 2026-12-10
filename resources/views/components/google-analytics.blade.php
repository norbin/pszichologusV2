@if (filled(config('services.google_analytics.measurement_id')))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode(config('services.google_analytics.measurement_id')) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', {{ Illuminate\Support\Js::from(config('services.google_analytics.measurement_id')) }});
    </script>
@endif
