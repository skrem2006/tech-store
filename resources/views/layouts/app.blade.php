<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <title>@yield('title', 'الرئيسية')</title>
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">متجر التقنية</a>
            <div class="navbar-nav">
                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                <a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">المنتجات</a>
                <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                <a @class(['nav-link', 'active' => request()->routeIs('faq')]) href="{{ route('faq') }}">الأسئلة الشائعة</a>
                <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
                <a @class(['nav-link', 'active' => request()->routeIs('admin.*')]) href="{{ route('admin.dashboard') }}">الإدارة</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="container text-center text-muted py-4 mt-4 border-top">
        جميع الحقوق محفوظة &copy; {{ date('Y') }} متجر التقنية
    </footer>
</body>
</html>
