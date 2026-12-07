@extends('frontend.layout')

@php
    $isEvent = $entry->type === 'event';
    $isArticle = $entry->type === 'article';
    $coverPath = collect($entry->images ?? [])->first();
    $cover = blank($coverPath) ? null : (\Illuminate\Support\Str::startsWith(ltrim($coverPath, '/'), ['http://', 'https://', '//']) ? $coverPath : (\Illuminate\Support\Str::startsWith(ltrim($coverPath, '/'), 'frontend/img/') ? asset(ltrim($coverPath, '/')) : asset('storage/'.ltrim($coverPath, '/'))));
    $date = $isEvent ? $entry->published_at?->locale(app()->getLocale()) : null;
    $backUrl = $isEvent ? route('events.index') : ($isArticle ? route('articles.index') : route('cases.index'));
    $entryKind = $isEvent ? __('Захід') : ($isArticle ? __('Практична стаття') : __('Кейс'));
@endphp

@section('title', $entry->translated('title').' — '.__('Сергій Жарков'))
@section('meta_description', \Illuminate\Support\Str::limit(trim(preg_replace('/\\s+/u', ' ', html_entity_decode(strip_tags($entry->translated('preview_body') ?: $entry->translated('body') ?: $entry->translated('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), 155))
@section('main')
<article class="article-page">
    <div class="container article-page__container">
        <a href="{{ $backUrl }}" class="article-back">← {{ $isEvent ? __('До заходів') : ($isArticle ? __('До статей') : __('До кейсів')) }}</a>
        <header class="article-header">
            <span class="eyebrow">{{ $entryKind }}</span>
            <h1>{{ $entry->translated('title') }}</h1>
            @if ($date)<time datetime="{{ $date->toDateString() }}">{{ $date->isoFormat('D MMMM YYYY') }}</time>@endif
        </header>
        @if ($cover)<img class="article-cover" src="{{ $cover }}" alt="{{ $entry->translated('title') }}">@endif
        @if (blank($entry->translated('body')) && filled($entry->translated('preview_body')))<p class="article-lead">{{ strip_tags($entry->translated('preview_body')) }}</p>@endif
        @if (filled($entry->translated('body')))<div class="article-content rich">{!! $entry->translated('body') !!}</div>@endif
        <div class="article-cta">
            <h2>{{ $isEvent ? __('Хочете долучитися?') : __('Потрібне рішення для вашої команди?') }}</h2>
            <p>{{ __('Розкажіть про свій запит — обговоримо можливі формати співпраці.') }}</p>
            <a class="btn btn-ink" href="{{ route('contacts') }}">{{ __('Зв’язатися') }}</a>
        </div>
    </div>
</article>
@endsection
