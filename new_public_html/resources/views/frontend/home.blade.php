@extends('frontend.layout')

@section('title', __('Тренінги з продажів, управління командою та коучинг — Сергій Жарков'))
@section('meta_description', __('Бізнес-тренінги з продажів B2B і B2C, переговорів та управління командою. Коучинг керівників і управлінський консалтинг для бізнесу.'))

@use('Illuminate\Support\Carbon')
@use('Illuminate\Support\Str')

@push('head')
    <script src="{{ asset('frontend/js/home.js') }}?v=2" defer></script>
@endpush

@section('main')
@php
    $media = static function (?string $path): ?string {
        if (blank($path)) {
            return null;
        }

        $path = ltrim($path, '/');

        return Str::startsWith($path, ['http://', 'https://', '//'])
            ? $path
            : (Str::startsWith($path, 'frontend/img/') ? asset($path) : asset('storage/'.$path));
    };
    $sourceMedia = static fn (?string $path): ?string => blank($path) ? null : asset(ltrim($path, '/'));
    $eventUrl = static fn ($event): string => url('events/'.$event->slug);
    $caseUrl  = static fn ($case): string => url('cases/'.$case->slug);
    $articleUrl = static fn ($article): string => url('articles/'.$article->slug);
    $entryImage = static fn ($entry): ?string => $media(collect($entry->images ?? [])->first());

    $plain = static fn (?string $html, int $limit = 150): string => Str::limit(
        trim(preg_replace('/[\s\x{00A0}]+/u', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
        $limit
    );

    $initials = static fn (?string $name): string => Str::of((string) $name)->trim()->explode(' ')->filter()->take(2)
        ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))->implode('');

    $clients = [
        ['Egersund Seafood','fmcg'],['ROSHEN','fmcg'],['ТАСКОМБАНК','finance'],['PRO PHARMA','health'],['Фармак','health'],
        ['Box','fmcg'],['SCANIA','industry'],['Акордбанк','finance'],['Astrapharm','health'],['Pfizer','health'],
        ['Balex Company','fmcg'],['АЛЛО','fmcg'],['Universal Bank','finance'],['Wörwag Pharma','health'],['Оптима-Фарм','health'],
        ['Карпатські мінеральні води','fmcg'],['OKKO','industry'],['ПУМБ','finance'],['Salutaris','health'],['БаДМ','health'],
        ['Нібулон','industry'],['Рудь','fmcg'],['Creditwest Bank','finance'],['Vorwarts Pharma','health'],['Дарниця','health'],
        ['New Products Group','fmcg'],['Bayadera Group','fmcg'],['OTP Bank','finance'],['Johnson & Johnson','health'],['Здоров’я','health'],
        ['Оболонь','fmcg'],['IRBIS','industry'],['ДТЕК','industry'],['Нафтогаз / Укртранснафта','industry'],['Novo Nordisk','health'],
        ['Case IH Agriculture','industry'],['Державний сектор України','industry'],['Епіцентр','fmcg'],['Оселя','finance'],['Spets Techno Export','industry'],['Organosyn','health'],
    ];
    $clientLogos = [
        'Egersund Seafood'=>'egersund.png','ROSHEN'=>'roshen.png','ТАСКОМБАНК'=>'taskombank.png','PRO PHARMA'=>'propharma.png',
        'Фармак'=>'farmak.svg','Box'=>'box.png','SCANIA'=>'scania.svg','Акордбанк'=>'akordbank.png',
        'Astrapharm'=>'astrapharm.png','Pfizer'=>'pfizer.svg','Balex Company'=>'balex.png','АЛЛО'=>'allo.svg',
        'Universal Bank'=>'universalbank.png','Wörwag Pharma'=>'worwag.png','Оптима-Фарм'=>'optima.png','Карпатські мінеральні води'=>'karpatski.png',
        'OKKO'=>'okko.png','ПУМБ'=>'pumb.svg','Salutaris'=>'salutaris.png','БаДМ'=>'badm.png',
        'Нібулон'=>'nibulon.png','Рудь'=>'rud.png','Creditwest Bank'=>'creditwest.png','Vorwarts Pharma'=>'vorwarts.png',
        'Дарниця'=>'darnytsia.png','New Products Group'=>'novi-produlty.png','Bayadera Group'=>'bayadera.png','OTP Bank'=>'otpbank.svg',
        'Johnson & Johnson'=>'jnj.png','Здоров’я'=>'zdorovya.png','Оболонь'=>'obolon.png','IRBIS'=>'irbis.png',
        'ДТЕК'=>'dtek.svg','Нафтогаз / Укртранснафта'=>'naftogaz.png','Novo Nordisk'=>'novonordisk.png','Case IH Agriculture'=>'caseih.png',
        'Державний сектор України'=>'gov.png','Епіцентр'=>'epicentr.png','Оселя'=>'oselya.png','Spets Techno Export'=>'spets.png',
        'Organosyn'=>'organosyn.png',
    ];
@endphp

<section class="hero" aria-label="{{ __('Головна') }}">
    <div class="hero__mesh" aria-hidden="true"></div>
    <div class="container">
        @if (count($sliders) > 0)
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="8000">
                <div class="carousel-inner">
                    @foreach ($sliders as $slide)
                        @php
                            $slideImage = $media($slide->image ?? null);
                            $tag = $loop->first ? 'h1' : 'h2';
                        @endphp
                        <div class="carousel-item @if ($loop->first) active @endif">
                            <div class="row align-items-center g-5">
                                <div class="col-lg-6 order-2 order-lg-1">
                                    <span class="pill"><span class="pill__dot"></span>{{ __('Бізнес-тренер · Коуч · Консультант') }}</span>
                                    <{{ $tag }} class="hero__title">{{ __('Сергій Жарков') }}</{{ $tag }}>
                                    <p class="hero__lead">{{ __('Експерт із розвитку та трансформації комерційної й управлінської ефективності') }}</p>
                                    <p class="hero__text">{{ __('Сприяю власникам бізнесу та керівникам у розвитку результативних команд, трансформації управлінських систем і підвищенні комерційної та управлінської ефективності бізнесу.') }}</p>
                                    <a class="uba-badge" href="https://uba.top/the-best-sales-trainers-in-ukraine/" target="_blank" rel="noopener">{{ __('У рейтингу кращих бізнес-тренерів з продажів України (Ukrainian Business Award)') }} <span aria-hidden="true">↗</span></a>
                                    <div class="hero__actions">
                                        <a class="btn btn-ink btn-lg" href="{{ filled($slide->link ?? null) ? $slide->link : url('contacts') }}">{{ filled($slide->link ?? null) ? __('Дізнатися більше') : __('Обговорити співпрацю') }}</a>
                                        @if (count($events) > 0)
                                            <a class="btn btn-soft btn-lg" href="#events">{{ __('Найближчі заходи') }}</a>
                                        @else
                                            <a class="btn btn-soft btn-lg" href="{{ url('contacts') }}">{{ __('Запитати про тренінг') }}</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6 order-1 order-lg-2">
                                    @if ($slideImage)
                                        <div class="hero__media">
                                            <img src="{{ $slideImage }}" alt="{{ __('Сергій Жарков') }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                        </div>
                                    @else
                                        <div class="hero__media hero__media--brand" aria-hidden="true">
                                            <img src="{{ asset('frontend/img/logo-light.png') }}" alt="">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if (count($sliders) > 1)
                    <div class="hero__controls">
                        <div class="carousel-indicators hero__dots">
                            @foreach ($sliders as $slide)
                                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first])></button>
                            @endforeach
                        </div>
                        <div class="hero__arrows">
                            <button type="button" class="hero__arrow" data-bs-target="#heroCarousel" data-bs-slide="prev"><svg class="icon"><use href="#i-chevron-left"/></svg></button>
                            <button type="button" class="hero__arrow" data-bs-target="#heroCarousel" data-bs-slide="next"><svg class="icon"><use href="#i-chevron-right"/></svg></button>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="pill"><span class="pill__dot"></span>{{ __('Бізнес-тренер · Коуч · Консультант') }}</span>
                    <h1 class="hero__title">{{ __('Сергій Жарков') }}</h1>
                    <p class="hero__lead">{{ __('Експерт із розвитку та трансформації комерційної й управлінської ефективності') }}</p>
                    <p class="hero__text">{{ __('Сприяю власникам бізнесу та керівникам у розвитку результативних команд, трансформації управлінських систем і підвищенні комерційної та управлінської ефективності бізнесу.') }}</p>
                    <div class="hero__actions">
                        <a class="btn btn-ink btn-lg" href="{{ url('contacts') }}">{{ __('Зв’язатися') }}</a>
                        <a class="btn btn-soft btn-lg" href="#events">{{ __('Найближчі заходи') }}</a>
                    </div>
                    <a class="uba-badge mt-3" href="https://uba.top/the-best-sales-trainers-in-ukraine/" target="_blank" rel="noopener">{{ __('У рейтингу кращих бізнес-тренерів з продажів України (Ukrainian Business Award)') }} <span aria-hidden="true">↗</span></a>
                </div>
                <div class="col-lg-6">
                    <div class="hero-stack">
                        <a class="service-chip" href="{{ url('corporate-trainings') }}"><span>{{ __('Корпоративні бізнес-тренінги') }}<small>{{ __('Для команд і компаній') }}</small></span><svg class="icon"><use href="#i-arrow"/></svg></a>
                        <a class="service-chip" href="{{ url('coaching') }}"><span>{{ __('Коучинг') }}<small>{{ __('Індивідуальна робота') }}</small></span><svg class="icon"><use href="#i-arrow"/></svg></a>
                        <a class="service-chip" href="{{ url('counseling') }}"><span>{{ __('Управлінське консультування') }}<small>{{ __('Для керівників') }}</small></span><svg class="icon"><use href="#i-arrow"/></svg></a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

@include('frontend.sections.home_info')

@if (count($events) > 0)
    <section class="section" id="events">
        <div class="container">
            <div class="section-head reveal">
                <div><span class="eyebrow">{{ __('Календар') }}</span><h2>{{ __('Найближчі заходи') }}</h2></div>
                <a class="link-arrow" href="{{ url('events') }}">{{ __('Усі заходи') }} <svg class="icon"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3">
                @foreach ($events as $event)
                    @php $when = filled($event->published_at ?? null) ? Carbon::parse($event->published_at)->locale(app()->getLocale()) : null; $cover = $entryImage($event); @endphp
                    <div class="col reveal" style="--d: {{ $loop->index * 80 }}ms">
                        <a class="event-card" href="{{ $eventUrl($event) }}">
                            <div class="event-card__media">
                                @if ($cover) <img src="{{ $cover }}" alt="" loading="lazy"> @endif
                                @if ($when) <span class="date-chip" aria-hidden="true"><span class="date-chip__day">{{ $when->isoFormat('D') }}</span><span class="date-chip__mon">{{ $when->isoFormat('MMM') }}</span></span> @endif
                            </div>
                            <div class="event-card__body">
                                @if ($when) <time class="event-card__time" datetime="{{ $when->toDateString() }}">{{ $when->isoFormat('D MMMM YYYY') }}</time> @endif
                                <h3 class="event-card__title">{{ $event->translated('title') }}</h3>
                                @if (filled($event->translated('preview_body') ?? null)) <p class="event-card__text clamp-3">{{ $plain($event->translated('preview_body'), 160) }}</p> @endif
                                <span class="event-card__foot link-arrow">{{ __('Детальніше') }} <svg class="icon"><use href="#i-arrow"/></svg></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (count($cases) > 0)
    <section class="section section--soft" id="cases">
        <div class="container">
            <div class="section-head reveal">
                <div><span class="eyebrow">{{ __('Кейси') }}</span><h2>{{ __('Результати, які можна показати') }}</h2></div>
                <a class="link-arrow" href="{{ url('cases') }}">{{ __('Усі кейси') }} <svg class="icon"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="case-rows">
                @foreach ($cases as $case)
                    @php $cover = $entryImage($case); @endphp
                    <div class="case-row-wrap reveal" style="--d: {{ $loop->index * 60 }}ms">
                        <a class="case-row" href="{{ $caseUrl($case) }}">
                            <span class="case-row__media" aria-hidden="true">@if ($cover)<img src="{{ $cover }}" alt="" loading="lazy">@endif</span>
                            <div class="case-row__body">
                                <h3 class="case-row__title">{{ $case->translated('title') }}</h3>
                                @if (filled($case->translated('preview_body') ?? null)) <p class="case-row__text clamp-2">{{ $plain($case->translated('preview_body'), 170) }}</p> @endif
                            </div>
                            <span class="case-row__go">{{ __('Детальніше') }} <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (count($articles) > 0)
    <section class="section" id="articles">
        <div class="container">
            <div class="section-head reveal">
                <div><span class="eyebrow">{{ __('Корисне') }}</span><h2>{{ __('Практичні відповіді для керівників і команд') }}</h2></div>
                <a class="link-arrow" href="{{ route('articles.index') }}">{{ __('Усі статті') }} <svg class="icon"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="case-grid">
                @foreach ($articles as $article)
                    @php $cover = $entryImage($article); @endphp
                    <a class="case-card reveal @unless ($cover) case-card--plain @endunless" style="--d: {{ ($loop->index % 2) * 90 }}ms" href="{{ $articleUrl($article) }}">
                        @if ($cover) <img class="case-card__img" src="{{ $cover }}" alt="" loading="lazy"> @endif
                        <span class="case-card__go" aria-hidden="true"><svg class="icon"><use href="#i-arrow"/></svg></span>
                        <div class="case-card__body">
                            <h3 class="case-card__title">{{ $article->translated('title') }}</h3>
                            @if (filled($article->translated('preview_body') ?? null)) <p class="case-card__text clamp-2">{{ $plain($article->translated('preview_body'), 170) }}</p> @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (count($reviews) > 0)
    <section class="section" id="reviews">
        <div class="container">
            <div class="section-head reveal">
                <div><span class="eyebrow">{{ __('Відгуки') }}</span><h2>{{ __('Що кажуть клієнти') }}</h2></div>
                <a class="link-arrow" href="{{ url('reviews') }}">{{ __('Усі відгуки') }} <svg class="icon"><use href="#i-arrow"/></svg></a>
            </div>
            <div class="reviews" tabindex="0">
                @foreach ($reviews as $review)
                    @php $avatar = $media($review->avatar ?? null); @endphp
                    <figure class="review-card reveal" style="--d: {{ $loop->index * 90 }}ms">
                        <svg class="icon icon--fill icon--quote" aria-hidden="true"><use href="#i-quote"/></svg>
                        <blockquote class="review-card__text clamp-7">{{ $plain($review->translated('content') ?? '', 380) }}</blockquote>
                        @foreach (collect([$review->source_image, $review->source_image_2])->filter() as $source)
                            <a class="review-card__source-link" href="{{ $sourceMedia($source) }}" target="_blank" rel="noopener noreferrer">{{ __('Переглянути письмовий відгук') }}{{ str_ends_with(strtolower($source), '.pdf') ? ' (PDF)' : '' }}</a>
                        @endforeach
                        <figcaption class="review-card__author">
                            <span class="avatar" aria-hidden="true">@if ($avatar)<img src="{{ $avatar }}" alt="">@else{{ $initials($review->translated('author_name') ?? '') }}@endif</span>
                            <span><strong>{{ $review->translated('author_name') }}</strong>@if (filled($review->translated('author_title') ?? null))<small>{{ $review->translated('author_title') }}</small>@endif</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif

@php
    $ladderSteps = [
        [__('Розвиток компетенцій'), __('Знання, навички, мислення')],
        [__('Трансформація поведінки'), __('Людина змінює звичні дії на роботі, а не лише розуміє новий підхід.')],
        [__('Нові професійні та управлінські практики'), __('Нові підходи закріплюються в щоденній роботі керівників і команд.')],
        [__('Підвищення результативності'), __('Та сама команда за той самий час і з тими самими людьми робить більше.')],
        [__('Кращі рішення та досягнення цілей'), __('Рішення спираються на дані, а цілі узгоджені й досяжні.')],
        [__('Підвищення ефективності бізнесу'), __('Зміни видно в комерційних і операційних показниках компанії.')],
        [__('Кращі результати за раціонального використання ресурсів'), __('Результат зростає без зайвих витрат грошей, часу й людей.')],
    ];
    $pillars = [
        [__('Бізнес-результати'), __('Результативність, продуктивність, комерційна ефективність')],
        [__('Люди й команди'), __('Компетенції, мислення, професійна поведінка, взаємодія')],
        [__('Системи управління'), __('Ролі, відповідальність, процеси, рішення, контроль виконання')],
    ];
    $cycleStages = [
        ['Діагностика', __('Аналізуємо поточні результати, процеси та ролі, щоб побачити, де втрачається ефективність.')],
        ['розвиток', __('Навчання й коучинг керівників і команд під конкретні завдання.')],
        ['впровадження', __('Нові практики переходять у щоденну роботу з чіткими ролями й правилами.')],
        ['супровід', __('Регулярний контроль виконання і корекція за фактичними результатами.')],
        ['оцінювання', __('Порівнюємо результати з вихідними показниками й вирішуємо, що входить у наступний цикл.')],
    ];
@endphp
<section class="section section--soft" id="philosophy"><div class="container">
    <div class="section-head reveal"><div><span class="eyebrow">{{ __('Підхід') }}</span><h2>{{ __('Основна ідея — моя професійна філософія') }}</h2><p>{{ __('Я працюю не просто над тим, щоб люди більше знали, краще продавали або краще управляли. Моя робота забезпечує перехід:') }}</p></div></div>
    <ol class="ladder reveal">
        @foreach ($ladderSteps as [$stage, $meaning])
            <li class="ladder__step">
                <h3 class="ladder__heading">
                    <button class="ladder__btn" type="button" data-ladder-btn id="ladder-btn-{{ $loop->index }}" aria-controls="ladder-panel-{{ $loop->index }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                        <span class="ladder__index">{{ $loop->iteration }}</span>
                        <span class="ladder__label">{{ $stage }}</span>
                        <svg class="icon" aria-hidden="true"><use href="#i-chevron-right"/></svg>
                    </button>
                </h3>
                <div class="ladder__panel" id="ladder-panel-{{ $loop->index }}" role="region" aria-labelledby="ladder-btn-{{ $loop->index }}" @unless ($loop->first) hidden @endunless>
                    <p>{{ $meaning }}</p>
                </div>
            </li>
        @endforeach
    </ol>
</div></section>
<section class="section" id="business-model"><div class="container">
    <div class="section-head reveal"><div><span class="eyebrow">{{ __('Системний підхід') }}</span><h2>{{ __('Модель комплексної зміни бізнес-результатів') }}</h2></div></div>
    <div class="model reveal">
        <div class="model__pillars">
            @foreach ($pillars as [$title, $text])
                <button class="model__pillar" type="button" data-model-item data-title="{{ $title }}" data-text="{{ $text }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                    <span class="model__pillar-title">{{ $title }}</span>
                </button>
            @endforeach
        </div>
        <div class="model__beam">{{ __('Трансформація та розвиток') }}</div>
        <ol class="model__cycle">
            @foreach ($cycleStages as [$stage, $text])
                <li>
                    <button class="model__stage" type="button" data-model-item data-title="{{ Str::ucfirst(__($stage)) }}" data-text="{{ $text }}" aria-pressed="false">
                        <span class="model__dot" aria-hidden="true">{{ $loop->iteration }}</span>
                        <span>{{ Str::ucfirst(__($stage)) }}</span>
                    </button>
                </li>
            @endforeach
        </ol>
        <div class="model__detail" data-model-detail aria-live="polite">
            <h3>{{ $pillars[0][0] }}</h3>
            <p>{{ $pillars[0][1] }}</p>
        </div>
    </div>
</div></section>

@include('frontend.sections.home_clients')

@if (isset($other_blocks) && count($other_blocks) > 0)
    <section class="section section--soft" id="approach">
        <div class="container">
            <div class="bento">
                @foreach ($other_blocks as $block)
                    <article class="block-card reveal" style="--d: {{ ($loop->index % 2) * 90 }}ms">
                        <h3>{{ $block->translated('title') }}</h3>
                        <div class="rich">{!! $block->translated('body') !!}</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="section">
    <div class="container">
        <div class="cta reveal">
            <h2>{{ __('Обговоримо завдання вашої команди?') }}</h2>
            <p>{{ __('Розкажіть про ситуацію, і ми разом підберемо формат: тренінг, коучинг або консультування.') }}</p>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-white btn-lg" href="{{ url('contacts') }}">{{ __('Залишити заявку') }}</a>
                <a class="btn btn-ghost-light btn-lg" href="{{ url('corporate-trainings') }}">{{ __('Корпоративні тренінги') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
