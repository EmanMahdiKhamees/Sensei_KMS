<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensei KMS - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/kms_logo.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/dark.css') }}">
    @livewireStyles

</head>

<body x-data="{
    dark: localStorage.getItem('frontend_theme') === 'dark'
}" x-init="if (dark) document.body.classList.add('dark-mode')" :class="{ 'dark-mode': dark }">

    <nav class="navbar navbar-expand-lg" style="background:#00C292;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="{{ route('articles.index') }}">
                <img src="{{ asset('assets/kms_logo.png') }}" alt="Sensei KMS"
                    style="width:80px;margin-inline-end:8px;">
                <strong>Sensei KMS</strong>
            </a>

            <div class="ms-auto d-flex align-items-center" style="gap: 0.75rem;">
                @auth
                    {{-- Language Switch --}}
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a class="btn btn-sm btn-outline-light" hreflang="{{ $localeCode }}"
                            href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                            {{ $properties['native'] }}
                        </a>
                    @endforeach

                    <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-light">
                        {{ __('frontend.nav.articles') }}
                    </a>

                    <a href="{{ route('articles.my') }}" class="btn btn-sm btn-outline-light">
                        {{ __('frontend.nav.my_articles') }}
                    </a>

                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-light">
                        {{ __('frontend.nav.categories') }}
                    </a>

                    <a href="{{ route('articles.create') }}" class="btn btn-sm btn-light">
                        {{ __('frontend.nav.new_article') }}
                    </a>

                    <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-light position-relative">
                        🔔
                        @if (Auth::user()->unreadNotifications->count())
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>

                    <button class="btn btn-sm btn-outline-light"
                        x-on:click="
        dark = !dark;
        localStorage.setItem('frontend_theme', dark ? 'dark' : 'light');
    "
                        x-text="dark ? '☀️' : '🌙'" title="{{ __('frontend.common.toggle_theme') }}">
                    </button>

                    {{-- User Dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light d-flex align-items-center dropdown-toggle" type="button"
                            id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false"
                            style="border-radius: 999px; padding: 4px 10px; gap: 0.5rem;">
                            @php
                                $user = auth()->user();
                                $avatarUrl = $user->avatar_url ?? null;
                                $initial = strtoupper(mb_substr($user->name, 0, 1));
                            @endphp

                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                                    style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                            @else
                                <div
                                    style="width:28px;height:28px;border-radius:50%;background:#008f6b;color:#fff;
                                    display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:600;">
                                    {{ $initial }}
                                </div>
                            @endif

                            <span>{{ $user->name }}</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    {{ __('frontend.profile.settings') }}
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}#password-section">
                                    {{ __('frontend.profile.update_password') }}
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('profile.edit') }}#delete-account">
                                    {{ __('frontend.profile.delete_account') }}
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item">
                                        {{ __('frontend.profile.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light">
                        {{ __('frontend.nav.login') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تفعيل الـ Tooltips (لو تحب)
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // نجوم التقييم
            document.querySelectorAll('.rating-stars').forEach(starContainer => {
                const articleId = starContainer.getAttribute('data-article');
                const stars = starContainer.querySelectorAll('.star');
                const input = document.getElementById('ratingInput-' + articleId);

                function setStars(value) {
                    stars.forEach(s => {
                        const v = s.getAttribute('data-value');
                        s.style.color = v <= value ? '#FFD700' : '#CCCCCC';
                        s.style.transform = v <= value ? 'scale(1.15)' : 'scale(1)';
                    });
                }

                let currentValue = input ? parseInt(input.value || 0) : 0;
                if (currentValue > 0) {
                    setStars(currentValue);
                }

                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const value = parseInt(this.getAttribute('data-value'));

                        currentValue = value;
                        if (input) {
                            input.value = value; // 👈 أهم سطر
                        }
                        setStars(value);
                    });
                });

                starContainer.addEventListener('mouseleave', function() {
                    setStars(currentValue);
                });
            });
        });
    </script>

    {{-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireScripts --}}

    @livewireScripts

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
