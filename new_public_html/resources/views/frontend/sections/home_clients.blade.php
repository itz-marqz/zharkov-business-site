@php
    $showcaseSectors = [
        'all' => __('Усі'),
        'health' => __('Фармацевтика та медицина'),
        'finance' => __('Банки та фінанси'),
        'fmcg' => __('FMCG та ритейл'),
        'industry' => __('Енергетика, агро та промисловість'),
    ];
@endphp

<section class="section section--white showcase" id="clients" aria-labelledby="clients-title" data-showcase>
    <div class="container">
        <header class="showcase__head">
            <div>
                <p class="showcase__kicker">{{ __('Клієнти') }}</p>
                <h2 class="showcase__title" id="clients-title">{{ __('Нам довіряють') }}</h2>
            </div>
            <div class="showcase__search" role="search">
                <label class="visually-hidden" for="clients-search">{{ __('Пошук компанії') }}</label>
                <input id="clients-search" class="showcase__input" type="search" placeholder="{{ __('Пошук компанії') }}" autocomplete="off" spellcheck="false" aria-controls="clients-grid" data-showcase-search>
                <button type="button" class="showcase__clear" aria-label="{{ __('Очистити пошук') }}" data-showcase-clear hidden>&times;</button>
            </div>
        </header>

        <div class="showcase__filters" role="group" aria-label="{{ __('Фільтр компаній за галуззю') }}">
            @foreach ($showcaseSectors as $key => $label)
                <button type="button" class="showcase__filter" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-showcase-filter="{{ $key }}">{{ $label }}<span class="showcase__count" data-showcase-count></span></button>
            @endforeach
        </div>
        <p class="showcase__status" data-showcase-status aria-live="polite"></p>

        <ul class="showcase__grid" id="clients-grid">
            @foreach ($clients as [$name, $category])
                @php $hasLogo = isset($clientLogos[$name]) && file_exists(public_path('frontend/img/clients/'.$clientLogos[$name])); @endphp
                <li class="showcase__tile" tabindex="0" data-showcase-tile data-category="{{ $category }}">
                    <div class="showcase__mark">
                        @if ($hasLogo)
                            <img src="{{ asset('frontend/img/clients/'.$clientLogos[$name]) }}" alt="" loading="lazy">
                        @else
                            <span class="showcase__wordmark" data-match>{{ $name }}</span>
                        @endif
                    </div>
                    <div class="showcase__meta">
                        @if ($hasLogo)<span class="showcase__name" data-match>{{ $name }}</span>@endif
                        <span class="showcase__sector">{{ $showcaseSectors[$category] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="showcase__empty" data-showcase-empty hidden>
            <p class="showcase__empty-title">{{ __('Нічого не знайдено') }}</p>
            <p class="showcase__empty-text">{{ __('Спробуйте інший запит або оберіть іншу галузь.') }}</p>
            <button type="button" class="showcase__reset" data-showcase-reset>{{ __('Показати всі компанії') }}</button>
        </div>
    </div>
</section>
