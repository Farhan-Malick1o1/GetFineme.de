@extends('layout.app')
@section('title', __('faq-contact'))

@section('content')
@dd('..');
    {!! __($about_us->details) !!}
@endsection
