<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>

<body>

    <h1>{{ __('frontend.emails.welcome.title', ['name' => $user->name]) }}</h1>

    <p>{{ __('frontend.emails.welcome.line_1') }}</p>
    <p>{{ __('frontend.emails.welcome.line_2') }}</p>

</body>

</html>
