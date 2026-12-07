@extends('frontend.layout')

@php
    $slug = $page->slug ?? '';
    $seoTitles = [
        'corporate-trainings' => __('Корпоративні тренінги з продажів і управління командою — Сергій Жарков'),
        'open-trainings' => __('Відкриті бізнес-тренінги з продажів і менеджменту — Сергій Жарков'),
        'coaching' => __('Бізнес-коучинг для керівників і власників — Сергій Жарков'),
        'counseling' => __('Управлінський консалтинг для бізнесу — Сергій Жарков'),
    ];
    $seoDescriptions = [
        'corporate-trainings' => __('Корпоративний тренінг з продажів і управління командою під завдання компанії: B2B та B2C, переговори, мотивація і розвиток менеджерів.'),
        'open-trainings' => __('Відкриті тренінги з продажів, переговорів та управління командою для керівників, підприємців і менеджерів.'),
        'coaching' => __('Коучинг для керівників і власників бізнесу: прояснення цілей, управлінських рішень, пріоритетів і конкретних наступних кроків.'),
        'counseling' => __('Управлінське консультування бізнесу: організаційна діагностика, розвиток системи управління та планування змін.'),
    ];
    $seoTitle = $seoTitles[$slug] ?? (($page->translated('name') ?: $page->translated('caption')).' — '.__('Сергій Жарков'));
    $seoDescription = $seoDescriptions[$slug] ?? \Illuminate\Support\Str::limit(trim(strip_tags($page->translated('body') ?? '')), 155);
@endphp

@section('title', $seoTitle)
@section('meta_description', $seoDescription)

@section('main')
<article class="article-page">
    <div class="container article-page__container">
        <a href="{{ route('home') }}" class="article-back">← {{ __('На головну') }}</a>
        <header class="article-header">
            <span class="eyebrow">{{ $page->translated('caption') ?: __('Сергій Жарков') }}</span>
            <h1>{{ $page->translated('name') }}</h1>
        </header>
        @if (($page->slug ?? null) === 'about-me')
            <div class="about-positioning">
                <h2>{{ __('Експерт із розвитку та трансформації комерційної й управлінської ефективності') }}</h2>
                <p>{{ __('Сприяю власникам бізнесу та керівникам у розвитку результативних команд, трансформації управлінських систем і підвищенні комерційної та управлінської ефективності бізнесу.') }}</p>
                <a class="uba-badge" href="https://uba.top/the-best-sales-trainers-in-ukraine/" target="_blank" rel="noopener">{{ __('У рейтингу кращих бізнес-тренерів з продажів України (Ukrainian Business Award)') }} <span aria-hidden="true">↗</span></a>
            </div>
        @endif
        @if (filled($page->translated('body')))
            <div class="article-content rich">{!! $page->translated('body') !!}</div>
        @else
            <div class="empty-state">
                <h2>{{ __('Сторінка готується') }}</h2>
                <p>{{ __('Зв’яжіться із Сергієм, щоб дізнатися більше про цей напрям.') }}</p>
                <a class="btn btn-ink" href="{{ route('contacts') }}">{{ __('Зв’язатися') }}</a>
            </div>
        @endif
        @if (($page->slug ?? null) === 'corporate-trainings' && $articles->isNotEmpty())
            @include('frontend.partials.article_catalog', ['entries' => $articles])
        @endif
        <div class="article-cta">
            <h2>{{ __('Потрібно обговорити ваш запит?') }}</h2>
            <p>{{ __('Підберемо формат роботи для вашої команди чи організації.') }}</p>
            <a class="btn btn-ink" href="{{ route('contacts') }}">{{ __('Зв’язатися') }}</a>
        </div>
    </div>
</article>
@endsection
