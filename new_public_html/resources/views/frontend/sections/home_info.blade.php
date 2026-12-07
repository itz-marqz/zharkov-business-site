<section class="section section--white infographic-section" id="about">
    <div class="container">
        <div class="section-head reveal justify-content-center text-center">
            <div>
                <span class="eyebrow">{{ __('stats.eyebrow') }}</span>
                <h2>{{ __('stats.title') }}</h2>
            </div>
        </div>
        <div class="infographic-frame reveal">
            <img src="{{ asset('frontend/img/infograf-' . app()->getLocale() . '.png') }}" alt="{{ __('stats.title') }}" loading="lazy">
        </div>
    </div>
</section>
