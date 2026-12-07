@php
    $categories = [
        'management' => __('Менеджмент'),
        'sales_communication' => __('Продажі. Переговори. Комунікація'),
    ];
    $groupedEntries = $entries->sortBy('sort_order')->groupBy('category');
@endphp

<section class="article-catalog" aria-label="{{ __('Статті за темами') }}">
    <span class="eyebrow">{{ __('Статті та матеріали') }}</span>
    @foreach ($categories as $key => $category)
        @php $categoryEntries = $groupedEntries->get($key, collect()); @endphp
        @if ($categoryEntries->isNotEmpty())
            <section class="article-catalog__group">
                <h2>{{ $category }}</h2>
                <ul>
                    @foreach ($categoryEntries as $entry)
                        <li><a href="{{ route('articles.show', $entry->slug) }}"><span aria-hidden="true">✓</span>{{ $entry->translated('title') }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach
</section>
