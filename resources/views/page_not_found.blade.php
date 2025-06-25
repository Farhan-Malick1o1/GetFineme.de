@extends('layout.app')
@section('title', __('Page Not Found'))

@section('content')
 <div style="text-align: center; padding: 60px;">
        <h1>404 - Page Not Found</h1>
        <p>Sorry, the page you're looking for doesn't exist.</p>
        <a href="{{ url('/') }}">Back to Home</a>
    </div>
@endsection
