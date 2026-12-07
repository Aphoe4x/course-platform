@extends('layouts.app')

@section('content')
    <div class="auth-shell">
        <div class="auth-form-side">
            <div class="auth-card">
                <span class="eyebrow">Create an account</span>
                <h1 style="margin-top: 10px;">Start with one course.</h1>
                <p class="muted" style="margin-top: 8px;">
                    Students learn for free. Tutors get a workspace to publish courses, lessons, materials and quizzes.
                </p>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert" style="margin-top: 22px;">
                        Please fix the fields marked below and try again.
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" style="margin-top: 26px;" novalidate>
                    @csrf

                    <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
                        <label for="name">Full name</label>
                        <input id="name" type="text" name="name" class="input" value="{{ old('name') }}"
                               autocomplete="name" required autofocus placeholder="Ada Obi">
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" class="input" value="{{ old('email') }}"
                               autocomplete="email" required placeholder="you@example.com">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <span class="label">I am joining as</span>
                        <div class="radio-cards">
                            <label class="radio-card">
                                <input type="radio" name="role" value="student"
                                       @checked(old('role', request('role', 'student')) === 'student')>
                                <span>
                                    <strong>Student</strong>
                                    <span>Enrol, watch lessons and take quizzes.</span>
                                </span>
                            </label>
                            <label class="radio-card">
                                <input type="radio" name="role" value="tutor"
                                       @checked(old('role', request('role')) === 'tutor')>
                                <span>
                                    <strong>Tutor</strong>
                                    <span>Create courses, upload video and materials, build quizzes.</span>
                                </span>
                            </label>
                        </div>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field {{ $errors->has('password') ? 'has-error' : '' }}">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" class="input"
                               autocomplete="new-password" required placeholder="At least 8 characters">
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input"
                               autocomplete="new-password" required placeholder="Repeat your password">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-block btn-lg">Create account</button>
                    </div>

                    <p class="small muted text-center" style="margin-top: 18px;">
                        Already have an account? <a href="{{ route('login') }}">Log in</a>
                    </p>
                </form>
            </div>
        </div>

        <aside class="auth-aside">
            <div>
                <span class="eyebrow">How it works</span>
                <h2 style="margin-top: 12px;">A course page that tells you exactly what to do next.</h2>
            </div>
            <ul class="aside-points">
                <li><span class="tick" aria-hidden="true">1</span> Enrol in a published course — no payment gateway, no waiting.</li>
                <li><span class="tick" aria-hidden="true">2</span> Work through ordered lessons with video and written notes.</li>
                <li><span class="tick" aria-hidden="true">3</span> Download the study material and mark the lesson complete.</li>
                <li><span class="tick" aria-hidden="true">4</span> Take the quiz and see your score against the pass mark.</li>
            </ul>
            <p class="small muted">Every screen you see is backed by a real course record in the database.</p>
        </aside>
    </div>
@endsection
