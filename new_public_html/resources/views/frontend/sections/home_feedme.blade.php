<section class="feedback" id="feedback">
  <div class="container">
    <div class="row align-content-center">
      <div class="col-12" data-aos="zoom-in-down" data-aos-duration="400">
        <h2>{{ __('Обговорімо ваше завдання') }}</h2>
      </div>
      <form action="/feedback" method="post" class="d-flex flex-wrap">
        {!! csrf_field() !!}
        <input type="hidden" name="return_to" value="{{Request::url()}}">
        <div class="col-sm-6">
          <input type="text" name="name" class="app-form" placeholder="{{ __('Ваше ім’я *') }}" autocomplete="off" required data-aos="zoom-in-left" data-aos-duration="400">
          <input type="text" name="phone" class="app-form" placeholder="{{ __('Телефон *') }}" autocomplete="off" required data-aos="zoom-in-left" data-aos-duration="600">
          <input type="email" name="email" class="app-form" placeholder="{{ __('Email *') }}" autocomplete="off" required data-aos="zoom-in-left" data-aos-duration="800">
        </div>
        <div class="col-sm-6">
          <textarea name="message" class="app-form" placeholder="{{ __('Що хотіли б обговорити? *') }}" required data-aos="zoom-in-right" data-aos-duration="1200"></textarea>
          @include('frontend.includes.turnstile')
          <button type="submit" class="app-form" data-aos="zoom-in-up" data-aos-duration="800">{{ __('Надіслати заявку') }}</button>
        </div>
      </form>
    </div>
  </div>
</section>
