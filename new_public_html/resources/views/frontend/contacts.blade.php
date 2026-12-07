@extends('frontend.layout')

@section('title', __('Контакти — Сергій Жарков'))
@section('meta_description', __('Зв’яжіться із Сергієм Жарковим, щоб обговорити тренінг, коучинг або управлінське консультування.'))

@section('main')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">{{ __('Контакти') }}</span>
        <h1>{{ __('Обговорімо ваше завдання') }}</h1>
        <p>{{ __('Напишіть кілька слів про команду чи запит — Сергій допоможе підібрати відповідний формат роботи.') }}</p>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success rounded-4" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger rounded-4" role="alert">{{ __('Перевірте, будь ласка, заповнені поля.') }}</div>
        @endif

        <div class="contact-layout">
            <aside class="contact-panel">
                <h2>{{ __('Як зв’язатися') }}</h2>
                <p>{{ __('Залиште заявку або скористайтеся контактами нижче.') }}</p>
                <div class="contact-methods">
                    @if (filled($settings->phone ?? null))
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $settings->phone) }}"><span>{{ __('Телефон') }}</span><strong>{{ $settings->phone }}</strong></a>
                    @endif
                    @if (filled($settings->email ?? null))
                        <a href="mailto:{{ $settings->email }}"><span>{{ __('Електронна пошта') }}</span><strong>{{ $settings->email }}</strong></a>
                    @endif
                    @foreach (['telegram' => 'Telegram', 'whatsapp' => 'WhatsApp', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $key => $label)
                        @if (filled($settings->{$key} ?? null))
                            <a href="{{ $settings->{$key} }}" target="_blank" rel="noopener noreferrer"><span>{{ $label }}</span><strong>{{ __('Відкрити профіль ↗') }}</strong></a>
                        @endif
                    @endforeach
                    @if (filled($settings->youtube_secondary ?? null))
                        <a href="{{ $settings->youtube_secondary }}" target="_blank" rel="noopener noreferrer"><span>{{ __('YouTube · майстерська досягнень') }}</span><strong>{{ __('Відкрити канал ↗') }}</strong></a>
                    @endif
                </div>
            </aside>

            <div class="contact-form-card">
                <h2>{{ __('Залишити заявку') }}</h2>
                <p>{{ __('Поля з позначкою * обов’язкові.') }}</p>
                <form action="{{ route('feedback.store') }}" method="post" class="contact-form">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ url()->current() }}">
                    <label>{{ __('Ваше ім’я *') }}<input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="255"></label>
                    <div class="contact-form__row">
                        <label>{{ __('Телефон *') }}<input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required maxlength="50"></label>
                        <label>{{ __('Email *') }}<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"></label>
                    </div>
                    <label>{{ __('Що хотіли б обговорити? *') }}<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
                    @include('frontend.includes.turnstile')
                    <button class="btn btn-ink btn-lg" type="submit">{{ __('Надіслати заявку') }} <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
