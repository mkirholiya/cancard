<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- if subdomain is staging2.cancard.com --}}
        @if(request()->getHost() == 'staging2.cancard.com')
            <meta name="robots" content="noindex, nofollow">
        @endif

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Cancard Inc.",
            "url": "https://www.cancard.com",
            "logo": "https://cancard.com/frontend/img/cancard-logo.png",
            "description": "Cancard Inc. delivers innovative healthcare, industrial, and AI solutions across North America.",
            "sameAs": [
                "https://www.linkedin.com/company/cancard-inc",
                "https://www.facebook.com/Cancard-Inc-109653311606794"
            ]
        }
        </script>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Cancard Inc.",
            "url": "https://www.cancard.com",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "https://www.cancard.com/search?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
        </script>
        <meta property="og:title" content="Cancard Inc. - Innovative Healthcare Solutions">
        <meta property="og:description" content="Delivering AI-powered healthcare, industrial, and medical solutions across North America.">
        <meta property="og:image" content="https://www.cancard.com/images/social-preview.jpg">
        <meta property="og:url" content="https://www.cancard.com">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Cancard Inc.">
    </head>
    <body>
        <div class="font-sans text-gray-900 antialiased">
            {{ $slot }}
        </div>
    </body>
</html>
