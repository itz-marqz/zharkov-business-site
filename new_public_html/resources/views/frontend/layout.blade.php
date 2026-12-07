@php
    $siteName    = __('Сергій Жарков');
    $seoModelTitle = null;
    $seoModelSource = null;
    if (isset($entry)) {
        $seoModelTitle = $entry->translated('title') ?? null;
        $seoModelSource = $entry->translated('meta_description') ?? $entry->translated('seo_description') ?? $entry->translated('preview_body') ?? $entry->translated('body') ?? null;
    } elseif (isset($page)) {
        $seoModelTitle = $page->translated('name') ?? $page->translated('caption') ?? null;
        $seoModelSource = $page->translated('meta_description') ?? $page->translated('seo_description') ?? $page->translated('body') ?? null;
    }
    $seoModelText = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $seoModelSource), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    $seoModelDescription = filled($seoModelText) ? \Illuminate\Support\Str::limit($seoModelText, 155) : null;
    $pageTitle   = trim($__env->yieldContent('title')) ?: ($title ?? null) ?: ($seoModelTitle ? $seoModelTitle.' — '.$siteName : $siteName.' — '.__('бізнес-тренер, коуч, консультант'));
    $pageDesc    = trim($__env->yieldContent('meta_description')) ?: ($meta_description ?? null) ?: $seoModelDescription ?: __('Тренінги з продажів B2B і B2C, ділових переговорів та управління командою. Коучинг керівників і управлінське консультування від Сергія Жаркова.');
    $pageKeywords = trim($__env->yieldContent('meta_keywords')) ?: ($meta_keywords ?? null);
    $s = $settings ?? null;

    $currentLocale = app()->getLocale();

    $services = [
        [__('nav.corporate'), 'corporate-trainings'],
        [__('nav.open'),      'open-trainings'],
        [__('nav.coaching'),  'coaching'],
        [__('nav.consulting'),'counseling'],
    ];
    $sections = [
        [__('nav.events'), 'events'],
        [__('nav.cases'),  'cases'],
        [__('nav.reviews'),'reviews'],
        [__('nav.articles'),'articles'],
        [__('nav.about'),  'about-me'],
    ];
    $isActive = static fn (string $slug): bool => request()->is($slug, $slug.'/*');
    $servicesActive = collect($services)->contains(fn ($item) => $isActive($item[1]));
    $cssFile = 'frontend/css/site.css';
    $cssUrl  = asset($cssFile).'?v='.(@filemtime(public_path($cssFile)) ?: 1);
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if ($pageKeywords) <meta name="keywords" content="{{ $pageKeywords }}"> @endif
    <meta name="theme-color" content="#f6f2e9">
    <script>
        // Скрипт мгновенно проверяет тему, чтобы не было "моргания" белым экраном
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
        document.documentElement.classList.replace('no-js', 'js');
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $cssUrl }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/showcase.css') }}?v={{ @filemtime(public_path('frontend/css/showcase.css')) ?: 1 }}">
    <script type="application/json" id="showcase-strings">{!! json_encode([
        'status' => __('Показано: :shown з :total'),
        'viewer' => __('Перегляд скану'),
        'close' => __('Закрити'),
        'prev' => __('Попередня сторінка'),
        'next' => __('Наступна сторінка'),
        'zoomIn' => __('Збільшити'),
        'fit' => __('Вписати в екран'),
        'open' => __('Відкрити оригінал'),
        'pdfFallback' => __('Не вдалося показати документ у браузері. Відкрийте файл окремо.'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    <script src="{{ asset('frontend/js/showcase.js') }}?v={{ @filemtime(public_path('frontend/js/showcase.js')) ?: 1 }}" defer></script>
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main">{{ __('skip_link') }}</a>

    <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="i-chevron-left" viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></symbol>
        <symbol id="i-chevron-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>
        <symbol id="i-quote" viewBox="0 0 24 24"><path d="M7.2 6C4.9 7.1 3.5 9.2 3.5 12v6h6v-6H6.3c0-1.7.8-3 2.4-3.8L7.2 6zm9.5 0c-2.3 1.1-3.7 3.2-3.7 6v6h6v-6h-3.2c0-1.7.8-3 2.4-3.8L16.7 6z"/></symbol>
        <symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></symbol>
    </svg>

    <header>
        <nav class="navbar navbar-expand-lg site-nav" id="siteNav" aria-label="{{ __('nav.aria') }}">
            <div class="container">
                <a class="brand" href="{{ url('/') }}" aria-label="{{ $siteName }} — {{ __('на головну') }}">
                    <img class="brand__mark" src="{{ asset('frontend/img/sz-mark.png') }}" alt="" width="21" height="40">
                    <span class="brand__text">
                        <span class="brand__name">{{ $siteName }}</span>
                        <span class="brand__role">{{ __('бізнес-тренер · коуч') }}</span>
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="{{ __('nav.toggle_menu') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-1">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle @if ($servicesActive) active @endif" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ __('nav.services') }}</a>
                            <ul class="dropdown-menu">
                                @foreach ($services as [$label, $slug])
                                    <li><a class="dropdown-item @if ($isActive($slug)) active @endif" href="{{ url($slug) }}">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        @foreach ($sections as [$label, $slug])
                            <li class="nav-item">
                                <a class="nav-link @if ($isActive($slug)) active @endif" href="{{ url($slug) }}" @if ($isActive($slug)) aria-current="page" @endif>{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="d-flex align-items-center mt-3 mt-lg-0 ms-lg-3 gap-2">
                        <a class="btn btn-ink" href="{{ url('contacts') }}">{{ __('nav.contact_btn') }}</a>

                        {{-- Переключатель языков --}}
                        <div class="lang-switcher">
                            <a href="{{ route('lang.switch', 'uk') }}" class="lang-btn @if($currentLocale === 'uk') lang-btn--active @endif" aria-label="{{ __('Українська') }}">UA</a>
                            <a href="{{ route('lang.switch', 'ru') }}" class="lang-btn @if($currentLocale === 'ru') lang-btn--active @endif" aria-label="{{ __('Русский') }}">RU</a>
                            <a href="{{ route('lang.switch', 'en') }}" class="lang-btn @if($currentLocale === 'en') lang-btn--active @endif" aria-label="English">EN</a>
                        </div>

                        <button id="themeToggle" class="btn btn-soft p-0 flex-shrink-0" style="width: 42px; height: 42px; display: grid; place-items: center; border-radius: 50%;" aria-label="{{ __('nav.toggle_theme') }}">
                            <svg class="icon"><use href="#i-moon"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main">
        @yield('main')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <img class="footer-logo" src="{{ asset('frontend/img/logo-light.png') }}" alt="{{ $siteName }}" width="190" height="107" loading="lazy">
                    <p class="footer-about">{{ __('footer.about') }}</p>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h2 class="footer-title">{{ __('footer.services') }}</h2>
                    <ul class="footer-links">
                        @foreach ($services as [$label, $slug]) <li><a href="{{ url($slug) }}">{{ $label }}</a></li> @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">{{ __('footer.sections') }}</h2>
                    <ul class="footer-links">
                        @foreach ($sections as [$label, $slug]) <li><a href="{{ url($slug) }}">{{ $label }}</a></li> @endforeach
                        <li><a href="{{ url('contacts') }}">{{ __('footer.contacts_link') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h2 class="footer-title">{{ __('footer.contacts') }}</h2>
                    <ul class="footer-links">
                        @if (filled($s->phone ?? null)) <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s->phone) }}">{{ $s->phone }}</a></li> @endif
                        @if (filled($s->email ?? null)) <li><a href="mailto:{{ $s->email }}">{{ $s->email }}</a></li> @endif
                        @if (filled($s->telegram ?? null)) <li><a href="{{ $s->telegram }}" target="_blank" rel="noopener noreferrer">Telegram</a></li> @endif
                        @if (filled($s->whatsapp ?? null)) <li><a href="{{ $s->whatsapp }}" target="_blank" rel="noopener noreferrer">WhatsApp</a></li> @endif
                        @if (filled($s->viber ?? null)) <li><a href="{{ $s->viber }}">Viber</a></li> @endif
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} {{ $siteName }}</span>
                <span>{{ __('footer.copy') }}</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const nav = document.getElementById('siteNav');
            const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 8);
            onScroll();
            addEventListener('scroll', onScroll, { passive: true });

            document.getElementById('themeToggle').addEventListener('click', () => {
                const html = document.documentElement;
                const newTheme = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
            });

            const items = document.querySelectorAll('.reveal');
            if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                items.forEach((el) => el.classList.add('is-in'));
            } else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
                items.forEach((el) => io.observe(el));
            }
        })();
    </script>
</body>
</html>
