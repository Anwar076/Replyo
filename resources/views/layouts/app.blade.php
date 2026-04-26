<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Replyo') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-body-tertiary">
        @include('layouts.navigation')

        <div class="container py-4">
            @include('partials.flash')

            @isset($header)
                <div class="d-flex justify-content-between align-items-center mb-4">
                    {{ $header }}
                </div>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.generate-reply-form').forEach((form) => {
                    form.addEventListener('submit', () => {
                        const button = form.querySelector('button[type="submit"]');
                        if (!button) {
                            return;
                        }

                        button.disabled = true;
                        button.querySelector('.default-text')?.classList.add('d-none');
                        button.querySelector('.loading-text')?.classList.remove('d-none');
                    });
                });
            });
        </script>
    </body>
</html>
