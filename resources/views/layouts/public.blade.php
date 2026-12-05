<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = 'Bapenda Provinsi Riau';
        $defaultTitle = $siteName . ' | Badan Pendapatan Daerah Provinsi Riau';
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle !== '' ? $pageTitle . ' | ' . $siteName : $defaultTitle;
        $metaDescription = trim($__env->yieldContent('meta_description')) !== ''
            ? trim($__env->yieldContent('meta_description'))
            : 'Website resmi Badan Pendapatan Daerah Provinsi Riau. Informasi pajak kendaraan bermotor, realisasi mata pajak daerah, layanan, berita, dan pengaduan masyarakat.';
        $canonical = trim($__env->yieldContent('canonical')) !== '' ? trim($__env->yieldContent('canonical')) : url()->current();
        $ogImage = trim($__env->yieldContent('og_image')) !== '' ? trim($__env->yieldContent('og_image')) : asset('images/Bapenda-Riau-Building2.png');
        $ogType = trim($__env->yieldContent('og_type')) !== '' ? trim($__env->yieldContent('og_type')) : 'website';
        $robots = trim($__env->yieldContent('meta_robots')) !== '' ? trim($__env->yieldContent('meta_robots')) : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
    @endphp
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="Badan Pendapatan Daerah Provinsi Riau">
    <meta name="keywords" content="Bapenda Riau, Badan Pendapatan Daerah Riau, pajak kendaraan bermotor Riau, cek pajak kendaraan Riau, PKB Riau, BBNKB Riau, pajak daerah Riau, Samsat Riau, informasi pajak Riau, bapenda.riau.go.id">
    <meta name="geo.region" content="ID-RI">
    <meta name="geo.placename" content="Pekanbaru, Riau">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <meta name="theme-color" content="#168447">

    <!-- Favicon Logo -->
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bapenda Public CSS -->
    <link rel="stylesheet" href="{{ asset('css/bapenda-public.css') }}?v={{ filemtime(public_path('css/bapenda-public.css')) }}">

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        'name' => 'Badan Pendapatan Daerah Provinsi Riau',
        'alternateName' => ['Bapenda Riau', 'Bapenda Provinsi Riau'],
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'image' => asset('images/Bapenda-Riau-Building2.png'),
        'email' => 'bapenda@riau.go.id',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Pekanbaru',
            'addressRegion' => 'Riau',
            'addressCountry' => 'ID',
        ],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Provinsi Riau',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteName,
        'alternateName' => 'Badan Pendapatan Daerah Provinsi Riau',
        'url' => url('/'),
        'inLanguage' => 'id-ID',
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('berita.index') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @stack('structured-data')
    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    @include('partials.public_navbar')

    <!-- CONTENT -->
    @yield('content')

    <!-- FOOTER -->
    @include('partials.public_footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Close mobile navbar after clicking menu (except dropdown toggles)
        document.querySelectorAll('.navbar-nav .nav-link:not(.dropdown-toggle), .navbar-nav .dropdown-item:not(.dropdown-toggle)').forEach(link => {
            link.addEventListener('click', () => {
                const navbar = document.querySelector('.navbar-collapse');
                if (navbar.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navbar).hide();
                }
            });
        });

        // Toggle nested submenu (Bidang Kerja) on mobile
        document.querySelectorAll('.navbar .dropdown-submenu > .dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (window.innerWidth >= 992) return;

                const submenu = this.parentElement;
                document.querySelectorAll('.navbar .dropdown-submenu.open').forEach(item => {
                    if (item !== submenu) item.classList.remove('open');
                });
                submenu.classList.toggle('open');
            });
        });

        // Reset nested submenu when navbar is closed
        document.querySelector('.navbar-collapse')?.addEventListener('hidden.bs.collapse', () => {
            document.querySelectorAll('.navbar .dropdown-submenu.open').forEach(item => item.classList.remove('open'));
        });
    </script>

    @stack('scripts')
</body>

</html>
