<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "PUPPY'S WORLD — Premium Pet Grooming & Pet Care in Subhash Nagar, Delhi")</title>
    <meta name="description" content="@yield('meta_description', "PUPPY'S WORLD offers gentle, loving pet grooming, pet bathing, hair cut & styling, blow dry, pet boarding, and pet food home delivery in Subhash Nagar, Delhi.")">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', "PUPPY'S WORLD — Premium Pet Grooming & Pet Care")">
    <meta property="og:description" content="@yield('meta_description', "Where Every Paw Deserves a Little Luxury. Visit PUPPY'S WORLD at 6/12 Subhash Nagar, Delhi.")">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/images/shop.jpeg') }}">

    <!-- Google Fonts: DM Serif Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 Grid & Utilities -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom Brand Stylesheet -->
    <link rel="stylesheet" href="{{ secure_asset('assets/css/style.css') }}">
    <!-- Local Business Structured Data -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "LocalBusiness",
        "name": "PUPPY'S WORLD",
        "description": "Pet Grooming & Pet Care in Subhash Nagar, Delhi",
        "telephone": "+91 9711441767",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "6/12 Subhash Nagar, Near Cambridge Foundation School",
            "addressLocality": "Delhi",
            "postalCode": "110027",
            "addressCountry": "IN"
        }
    }
    </script>
</head>
<body>

    <x-navbar :business="$business" />

    <main>
        @yield('content')
    </main>

    <x-footer :business="$business" />

    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="{{ secure_asset('assets/js/main.js') }}"></script>
    </body>
</html>
