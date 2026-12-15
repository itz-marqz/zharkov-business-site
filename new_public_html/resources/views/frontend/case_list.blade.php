@extends('frontend.layout')

@php
    $isEvents = $type === 'event';
    $isArticles = $type === 'article';
    $heading = $isEvents ? __('Найближчі заходи') : ($isArticles ? __('Практичні статті') : __('Практичні кейси'));
    $media = static function ($path) {
        if (blank($path)) { return null; }
        $path = ltrim($path, '/');
        return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '//']) ? $path : (\Illuminate\Support\Str::startsWith($path, 'frontend/img/') ? asset($path) : asset('storage/'.$path));
    };
@endphp

@section('title', $heading.' — '.__('Сергій Жарков'))
@section('meta_description', $isArticles ? __('Практичні поради про мотивацію команди, B2B і B2C продажі, закупівельні переговори, ситуаційне лідерство, коучинг та управлінське консультування.') : ($isEvents ? __('Дати відкритих тренінгів і навчальних програм Сергія Жаркова.') : __('Практичні кейси бізнес-тренінгів, розвитку команд і управлінського консультування.')))
@section('main')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">{{ $isEvents ? __('Календар') : ($isArticles ? __('Поради для бізнесу') : __('Досвід')) }}</span>
        <h1>{{ $heading }}</h1>
        <p>{{ $isEvents ? __('Відкриті події, зустрічі та навчальні програми.') : ($isArticles ? __('Практичні відповіді на типові завдання у продажах, переговорах і керуванні командами.') : __('Приклади роботи з командами та організаціями.')) }}</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        @if ($entries->count())
            @if ($isArticles)
                @include('frontend.partials.article_catalog', ['entries' => $entries instanceof \Illuminate\Pagination\AbstractPaginator ? $entries->getCollection() : $entries])
            @elseif (! $isEvents)
            <div class="case-rows">
                @foreach ($entries as $entry)
                    @php
                        $cover = $media(collect($entry->images ?? [])->first());
                        $caseScans = [
                            'geizer-organizatsiyna-diagnostyka' => 'geizer-case-document.jpg',
                            'roshen-tsykl-biznes-treningiv' => 'roshen-case-document.jpeg',
                            'klondaik-biznes-treningy' => 'klondaik-case-document.jpeg',
                            'obolon-biznes-treningy' => 'obolon-case-document.jpeg',
                        ];
                        $scanUrl = isset($caseScans[$entry->slug]) ? asset('frontend/img/cases/'.$caseScans[$entry->slug]) : null;
                    @endphp
                    <div class="case-row-wrap">
                        <a class="case-row" href="{{ route('cases.show', $entry->slug) }}">
                            <span class="case-row__media" aria-hidden="true">@if ($cover)<img src="{{ $cover }}" alt="" loading="lazy">@endif</span>
                            <div class="case-row__body">
                                <h2 class="case-row__title">{{ $entry->translated('title') }}</h2>
                                @if (filled($entry->translated('preview_body')))<p class="case-row__text clamp-3">{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($entry->translated('preview_body')))), 180) }}</p>@endif
                            </div>
                            <span class="case-row__go">{{ __('Детальніше') }} <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
                        </a>
                        @if ($scanUrl)
                            <button type="button" class="case-scan-button case-row__scan" data-lightbox data-lightbox-src="{{ $scanUrl }}" data-lightbox-caption="{{ $entry->translated('title') }}" aria-label="{{ __('Переглянути скан: :title', ['title' => $entry->translated('title')]) }}">{{ __('Переглянути скан') }}</button>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-5">{{ $entries->links() }}</div>
            @else
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3">
                @foreach ($entries as $entry)
                    @php
                        $cover = $media(collect($entry->images ?? [])->first());
                        $caseScans = [
                            'geizer-organizatsiyna-diagnostyka' => 'geizer-case-document.jpg',
                            'roshen-tsykl-biznes-treningiv' => 'roshen-case-document.jpeg',
                            'klondaik-biznes-treningy' => 'klondaik-case-document.jpeg',
                            'obolon-biznes-treningy' => 'obolon-case-document.jpeg',
                        ];
                        $scanUrl = isset($caseScans[$entry->slug]) ? asset('frontend/img/cases/'.$caseScans[$entry->slug]) : null;
                        $date = $isEvents ? $entry->published_at?->locale(app()->getLocale()) : null;
                        $url = $isEvents ? route('events.show', $entry->slug) : ($isArticles ? route('articles.show', $entry->slug) : route('cases.show', $entry->slug));
                    @endphp
                    <div class="col">
                        <a class="event-card" href="{{ $url }}">
                            <div class="event-card__media">
                                @if ($cover)<img src="{{ $cover }}" alt="" loading="lazy">@endif
                                @if ($scanUrl)<img class="case-card__document" src="{{ $scanUrl }}" alt="{{ __('Скан документа кейсу: ') }}{{ $entry->translated('title') }}" loading="lazy">@endif
                                @if ($date)<span class="date-chip" aria-hidden="true"><span class="date-chip__day">{{ $date->isoFormat('D') }}</span><span class="date-chip__mon">{{ $date->isoFormat('MMM') }}</span></span>@endif
                            </div>
                            <div class="event-card__body">
                                @if ($date)<time class="event-card__time" datetime="{{ $date->toDateString() }}">{{ $date->isoFormat('D MMMM YYYY') }}</time>@endif
                                <h2 class="event-card__title">{{ $entry->translated('title') }}</h2>
                                @if (filled($entry->translated('preview_body')))<p class="event-card__text clamp-3">{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($entry->translated('preview_body')))), 180) }}</p>@endif
                                <span class="event-card__foot link-arrow">{{ $isArticles ? __('Читати статтю') : __('Детальніше') }} <svg class="icon"><use href="#i-arrow"/></svg></span>
                            </div>
                        </a>
                        @if ($scanUrl)
                            <button type="button" class="case-scan-button" data-lightbox data-lightbox-src="{{ $scanUrl }}" data-lightbox-caption="{{ $entry->translated('title') }}" aria-label="{{ __('Переглянути скан: :title', ['title' => $entry->translated('title')]) }}">{{ __('Переглянути скан') }}</button>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-5">{{ $entries->links() }}</div>
            @endif
        @else
            <div class="empty-state">
                <span class="eyebrow">{{ $isEvents ? __('Календар') : ($isArticles ? __('Поради для бізнесу') : __('Досвід')) }}</span>
                <h2>{{ $isEvents ? __('Нові заходи готуються') : ($isArticles ? __('Статті скоро з’являться') : __('Кейси скоро з’являться')) }}</h2>
                <p>{{ $isEvents ? __('Поки немає опублікованих дат. Залиште заявку, щоб дізнатися про майбутні події.') : ($isArticles ? __('Добірка практичних матеріалів готується.') : __('Розділ наповнюється прикладами роботи з командами.')) }}</p>
                <a class="btn btn-ink" href="{{ route('contacts') }}">{{ $isEvents ? __('Запитати про заходи') : ($isArticles ? __('Поставити запитання') : __('Обговорити співпрацю')) }}</a>
            </div>
        @endif
    </div>
</section>
@endsection
