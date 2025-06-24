@extends('layout.app')
@section('title', __('faq-contact'))

@section('content')
    {!! $term_of_service->details !!}
@endsection
