@extends('layouts.app')

@section('content')
    <div class="auth-shell">
        <div class="auth-form-side">
            <div class="auth-card">
                <span class="eyebrow">Welcome back</span>
                <h1 style="margin-top: 10px;">Log in to continue.</h1>
                <p class="muted" style="margin-top: 8px;">
                    Pick up where you left off, or open your tutor workspace.
                </p>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert" style="margin-top: 22px;">
                        That email and password combination did not work.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" style="margin-top: 26px;" novalidate>
                    @csrf

                    <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" class="input" value="{{ old('email') }}"
                               autocomplete="email" required autofocus placeholder="you@example.com">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field {{ $errors->has('password') ? 'has-error' : '' }}">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" class="input"
                               autocomplete="current-password" required placeholder="Your password">
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field spread">
                        <label class="checkbox">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            Keep me logged in
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-block btn-lg">Log in</button>
                    </div>

                    <p class="small muted text-center" style="margin-top: 18px;">
                        New here? <a href="{{ route('register') }}">Create an account</a>
                    </p>
                </form>

                <div class="alert alert-info small" style="margin-top: 24px;">
                    Demo accounts from the seeder: <strong>tutor@example.com</strong> (tutor) and
                    <strong>student@example.com</strong> (student) — password <strong>password</strong>.
                </div>
            </div>
        </div>

        <aside class="auth-aside">
            <div>
                <span class="eyebrow">Two workspaces, one account</span>
                <h2 style="margin-top: 12px;">Students learn. Tutors publish. Both stay organised.</h2>
            </div>
            <ul class="aside-points">
                <li><span class="tick" aria-hidden="true">✓</span> Students see enrolled courses, lesson progress and quiz results.</li>
                <li><span class="tick" aria-hidden="true">✓</span> Tutors see their own courses, drafts and enrolled students.</li>
                <li><span class="tick" aria-hidden="true">✓</span> A draft course stays private until the tutor publishes it.</li>
                <li><span class="tick" aria-hidden="true">✓</span> Only the tutor who owns a course can edit it.</li>
            </ul>
        </aside>
    </div>
@endsection
