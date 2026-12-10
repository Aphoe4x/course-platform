<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' - Learncraft' : 'Learncraft - learn from working tutors' }}</title>
    <meta name="description" content="{{ $description ?? 'Practical, project-based online courses. Watch lessons, download study materials and test yourself with quizzes.' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <nav class="site-nav" aria-label="Main navigation">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6.5 12 3l8 3.5-8 3.5-8-3.5Z"/>
                            <path d="M6 10v5.5c0 1.4 2.7 3 6 3s6-1.6 6-3V10"/>
                        </svg>
                    </span>
                    Learncraft
                </a>

                <div class="nav-links">
                    @if (Route::has('courses.index'))
                        <a class="nav-link" href="{{ route('courses.index') }}">Browse courses</a>
                    @endif

                    @auth
                        @if (auth()->user()->isTutor() && Route::has('tutor.courses.index'))
                            <a class="nav-link" href="{{ route('tutor.courses.index') }}">Teach</a>
                        @endif
                        @if (Route::has('dashboard'))
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        @endif
                        @if (Route::has('learning.index'))
                            <a class="nav-link" href="{{ route('learning.index') }}">My learning</a>
                        @endif
                        <span class="nav-user">
                            <span class="avatar" aria-hidden="true">{{ Str::of(auth()->user()->name)->substr(0, 1) }}</span>
                            <span class="small muted truncate" style="max-width: 140px;">{{ auth()->user()->name }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm">Log out</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Log in</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Create account</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="container flash">
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        </div>
    @endif

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="cluster">
                <a class="brand" href="{{ route('home') }}" style="font-size: 0.95rem;">
                    <span class="brand-mark" style="width: 26px; height: 26px; border-radius: 7px;" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width: 14px; height: 14px;">
                            <path d="M4 6.5 12 3l8 3.5-8 3.5-8-3.5Z"/>
                            <path d="M6 10v5.5c0 1.4 2.7 3 6 3s6-1.6 6-3V10"/>
                        </svg>
                    </span>
                    Learncraft
                </a>
                <span class="small muted">Learn a skill, finish the project.</span>
            </div>
            <div class="footer-links">
                @if (Route::has('courses.index'))
                    <a href="{{ route('courses.index') }}">Courses</a>
                @endif
                @auth
                    <span class="muted">Signed in as {{ auth()->user()->email }}</span>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
