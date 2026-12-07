@extends('layouts.app', ['title' => 'New course'])

@section('content')
    <div class="page">
        <div class="container" style="max-width: 820px;">
            <a class="breadcrumb" href="{{ route('tutor.courses.index') }}">← Your courses</a>

            <span class="eyebrow">Teaching</span>
            <h1 style="margin-top: 10px;">Create a course</h1>
            <p class="muted" style="margin-top: 8px;">
                Start with the basics. You can add lessons, materials and a quiz after saving the draft.
            </p>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-top: 22px;" role="alert">
                    Please fix the fields marked below.
                </div>
            @endif

            <form method="POST" action="{{ route('tutor.courses.store') }}" enctype="multipart/form-data"
                  style="margin-top: 26px;">
                @csrf
                @include('tutor.courses._form', ['course' => null])

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Save draft</button>
                    <a class="btn" href="{{ route('tutor.courses.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
