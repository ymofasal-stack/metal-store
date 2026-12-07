
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'کالای خواب ستاره')</title>

    <meta
        name="description"
        content="@yield('meta_description', 'فروشگاه اینترنتی کالای خواب ستاره؛ عرضه انواع کالای خواب با کیفیت و تنوع مناسب.')"
    >

    <meta name="robots" content="@yield('robots', 'index, follow')">

    <link
        rel="canonical"
        href="@yield('canonical', url()->current())"
    >

    <meta property="og:locale" content="fa_IR">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="کالای خواب ستاره">
    <meta property="og:title" content="@yield('title', 'کالای خواب ستاره')">
    <meta
        property="og:description"
        content="@yield('meta_description', 'فروشگاه اینترنتی کالای خواب ستاره؛ عرضه انواع کالای خواب با کیفیت و تنوع مناسب.')"
    >
    <meta property="og:url" content="@yield('canonical', url()->current())">

    {{-- Bootstrap --}}
    <link
        rel="stylesheet"
        href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}"
    >

    {{-- Custom CSS --}}
    <link
        rel="stylesheet"
        href="{{ asset('assets/css/app.css') }}"
    >

    @stack('styles')
</head>

<body class="">

@include('partials.header')

<main>
    @yield('content')
</main>

@include('partials.footer')

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')

</body>
</html>
