@extends('frontend.layout')

@php
    $media = static function ($path) {
        if (blank($path)) { return null; }
        $path = ltrim($path, '/');
        return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '//']) ? $path : (\Illuminate\Support\Str::startsWith($path, 'frontend/img/') ? asset($path) : asset('storage/'.$path));
    };
    $sourceMedia = static fn ($path) => blank($path) ? null : asset(ltrim($path, '/'));
    $initials = static fn (?string $name): string => \Illuminate\Support\Str::of((string) $name)->trim()->explode(' ')->filter()->take(2)->map(fn ($word) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($word, 0, 1)))->implode('');
@endphp

@section('title', __('Відгуки клієнтів — Сергій Жарков'))
@section('meta_description', __('Відгуки клієнтів про бізнес-тренінги з продажів, розвиток команд, коучинг керівників і управлінське консультування Сергія Жаркова.'))
@section('main')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">{{ __('Досвід співпраці') }}</span>
        <h1>{{ __('Відгуки клієнтів') }}</h1>
        <p>{{ __('Враження людей і команд, з якими Сергій працював.') }}</p>
    </div>
</section>
<section class="section pt-0">
    <div class="container">
        @if ($reviews->count())
            <div class="reviews reviews--archive">
                @foreach ($reviews as $review)
                    @php $avatar = $media($review->avatar); @endphp
                    <figure class="review-card">
                        <svg class="icon icon--fill icon--quote" aria-hidden="true"><use href="#i-quote"/></svg>
                        <blockquote class="review-card__text">{{ $review->translated('content') }}</blockquote>
                        @php $sourceImages = collect([$review->source_image, $review->source_image_2])->filter(); @endphp
                        @if ($sourceImages->isNotEmpty())
                            <div class="review-card__sources" data-lightbox-set>
                                @foreach ($sourceImages as $index => $sourceImage)
                                    @if (str_ends_with(strtolower($sourceImage), '.pdf'))
                                        <a class="review-card__source review-card__source--pdf" href="{{ $sourceMedia($sourceImage) }}" target="_blank" rel="noopener noreferrer" data-lightbox data-lightbox-type="pdf" data-lightbox-caption="{{ $review->translated('source_caption') ?: $review->translated('author_name') }}">{{ __('Відкрити оригінал відгуку (PDF)') }} ↗</a>
                                    @else
                                        <a class="review-card__source" href="{{ $sourceMedia($sourceImage) }}" target="_blank" rel="noopener noreferrer" data-lightbox data-lightbox-type="image" data-lightbox-caption="{{ $review->translated('source_caption') ?: $review->translated('author_name') }}">
                                            <img src="{{ $sourceMedia($sourceImage) }}" alt="{{ $review->translated('author_title') ?: $review->translated('author_name') }} — {{ __('сторінка') }} {{ $index + 1 }} {{ __('письмового відгуку') }}" loading="lazy">
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            @if (filled($review->translated('source_caption')))<p class="review-card__source-caption">{{ $review->translated('source_caption') }}</p>@endif
                        @endif
                        <figcaption class="review-card__author">
                            <span class="avatar" aria-hidden="true">@if ($avatar)<img src="{{ $avatar }}" alt="">@else{{ $initials($review->translated('author_name')) }}@endif</span>
                            <span><strong>{{ $review->translated('author_name') }}</strong>@if (filled($review->translated('author_title')))<small>{{ $review->translated('author_title') }}</small>@endif</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="mt-5">{{ $reviews->links() }}</div>
        @else
            <div class="empty-state">
                <h2>{{ __('Відгуки з’являться тут') }}</h2>
                <p>{{ __('Розділ наповнюється відгуками клієнтів.') }}</p>
                <a class="btn btn-ink" href="{{ route('contacts') }}">{{ __('Обговорити співпрацю') }}</a>
            </div>
        @endif
    </div>
</section>
@endsection
