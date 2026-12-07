<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Сергій Жарков') }}</title>
    
    <link rel="stylesheet" href="{{ asset('frontend/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/adaptive.css') }}">
</head>
<body>
    
    @yield('main')
    
    <script src="{{ asset('frontend/js/app.js') }}"></script>
</body>
</html>
