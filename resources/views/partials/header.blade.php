<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

{{-- ========================================= --}}
{{-- VARIABLES SEO                            --}}
{{-- ========================================= --}}

@php
    $seoTitle = $pageTitle ?? 'JardiCare';
    $seoDescription = $metaDesc ?? '';
    $seoUrl = rtrim(config('app.url'), '/') . request()->getPathInfo();
    $seoImage = asset('assets/img/svg/jardiCare.png');
@endphp

{{-- SEO principal --}}
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<link rel="canonical" href="{{ $seoUrl }}">

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_BE">
<meta property="og:site_name" content="JardiCare">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:alt" content="Logo JardiCare">

{{-- Twitter Cards --}}
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="Logo JardiCare">

{{-- ========================================= --}}
{{-- GOOGLE TAG MANAGER                       --}}
{{-- ========================================= --}}

<script>
    (function (w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });

        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';

        j.async = true;
        j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

        f.parentNode.insertBefore(j, f);

    })(window, document, 'script', 'dataLayer', 'GTM-PXTDTSDJ');
</script>

{{-- ========================================= --}}
{{-- CONFIGURATION KLARO                      --}}
{{-- ========================================= --}}

<script type="application/javascript">
    var klaroConfig = {
        version: 1,
        elementID: 'klaro',

        groups: [
            {
                name: 'analytics',
                title: 'Statistiques',
                description: 'Google Tag Manager et Google Analytics pour analyser l’usage du site.',
                purposes: ['analytics'],
                required: false,
                cookies: [],
            }
        ],

        services: [
            {
                name: 'google-tag-manager',
                title: 'Google Tag Manager',
                purposes: ['analytics'],
                cookies: [/^_ga/, /^_gid/],
                optOut: false,
                required: false,

                callback: function(consent, service) {
                    if (consent) {
                        (function(w, d, s, l, i) {

                            w[l] = w[l] || [];
                            w[l].push({
                                'gtm.start': new Date().getTime(),
                                event: 'gtm.js'
                            });

                            var f = d.getElementsByTagName(s)[0],
                                j = d.createElement(s),
                                dl = l != 'dataLayer' ? '&l=' + l : '';

                            j.async = true;
                            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;

                            f.parentNode.insertBefore(j, f);

                        })(window, document, 'script', 'dataLayer', 'GTM-PXTDTSDJ');
                    }
                }
            }
        ]
    };
</script>

{{-- ========================================= --}}
{{-- FAVICONS                                 --}}
{{-- ========================================= --}}

<link rel="apple-touch-icon" sizes="180x180"
      href="{{ asset('assets/img/svg/jardiCare.png') }}">

<link rel="icon" type="image/png" sizes="32x32"
      href="{{ asset('assets/img/svg/jardiCare.png') }}">

<link rel="icon" type="image/png" sizes="16x16"
      href="{{ asset('assets/img/svg/jardiCare.png') }}">

<link rel="manifest"
      href="{{ asset('assets/favicon/site.webmanifest') }}">

<link rel="mask-icon"
      href="{{ asset('assets/favicon/safari-pinned-tab.svg') }}"
      color="#5bbad5">

<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">

{{-- ========================================= --}}
{{-- BIBLIOTHEQUES CSS                        --}}
{{-- ========================================= --}}

{{-- Klaro --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/klaro@0.7.22/dist/klaro.css">

{{-- Leaflet --}}
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
      integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
      crossorigin="">

{{-- Font Awesome --}}
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- Bootstrap Icons --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

{{-- Bootstrap --}}
<link rel="stylesheet"
      href="{{ asset('assets/css/bootstrap.min.css') }}">

{{-- ========================================= --}}
{{-- CSS PERSONNALISES                        --}}
{{-- ========================================= --}}

<link rel="stylesheet" href="{{ asset('assets/css/onePage.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/nav.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">

{{-- ========================================= --}}
{{-- BIBLIOTHEQUES JAVASCRIPT                 --}}
{{-- ========================================= --}}

{{-- Klaro --}}
<script src="https://cdn.jsdelivr.net/npm/klaro@0.7.22/dist/klaro.js"
        defer></script>

{{-- Leaflet --}}
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
        crossorigin=""></script>

{{-- Bootstrap Bundle avec Popper --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        defer></script>

{{-- JavaScript personnalisé --}}
<script src="{{ asset('assets/js/main.js') }}" defer></script>
