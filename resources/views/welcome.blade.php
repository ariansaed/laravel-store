<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
        <h1> صفحه اصلی </h1>
        <h1> <a href="{{ route('panel') }}">پنل مدیریت</a>  </h1>
</body>
</html>
