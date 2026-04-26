<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Replyo') }} - AI review automation</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-light">
        <main class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-5">
                            <h1 class="display-6 fw-bold mb-3">Replyo</h1>
                            <p class="lead text-muted mb-4">
                                AI-powered review automation for modern SaaS teams.
                            </p>
                            <ul class="mb-4">
                                <li>Analyze customer reviews with AI</li>
                                <li>Generate Dutch replies in your brand tone</li>
                                <li>Auto-post safe replies and route risky feedback to approval</li>
                            </ul>

                            <div class="d-flex gap-2 flex-wrap">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Open dashboard</a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-primary">Start free</a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Sign in</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
