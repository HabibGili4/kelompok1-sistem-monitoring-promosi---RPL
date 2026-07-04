<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="refresh" content="0;url={{ url('/admin/login') }}">
        <title>{{ config('app.name', 'SI-MONIKA') }}</title>
    </head>
    <body>
        <p>Redirecting to <a href="{{ url('/admin/login') }}">{{ url('/admin/login') }}...</a></p>
    </body>
</html>
