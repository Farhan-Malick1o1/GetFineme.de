@extends('user.layout')
@section('title', __('Feedback'))
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                    class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">@lang('Feedback')</h1>
                    <!--end::Title-->

                    <!--begin::Separator-->
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <!--end::Separator-->

                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('/dashboard') }}" class="text-muted text-hover-primary">@lang('Dashboard')</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-300 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-dark">@lang('Feedback')</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Container-->
        </div>

        {{-- //start main section --}}
        <div id="kt_content_container" class="container-xxl">

        {{-- include alert --}}
        @include('includes.alerts')

{{--        @if(empty($feedbacks))--}}
        <div class="align-items-center text-center border-dashed card-rounded p-5 p-lg-10 mb-14">
            <form action="{{ url('feedback/save') }}" method="POST">
                @csrf
                <h6>@lang('Please rate us')</h6>
                <input type="hidden" name="star" id="starvalue" value="5">
                <div class="emojis">
                    <span class="eachEmoji" data-value="1">😥</span>
                    <span class="eachEmoji" data-value="2">😔</span>
                    <span class="eachEmoji" data-value="3">😐</span>
                    <span class="eachEmoji" data-value="4">😀</span>
                    <span class="eachEmoji active" data-value="5">😇</span>
                </div>

                <h6>@lang('Share your experience'):</h6>
                <textarea name="feedback" class="form-control" cols="30" rows="5" placeholder="@lang('Write feedback')" required></textarea>
                <button class="btn btn-success mt-5 w-100"
                    type="submit">@lang('Publish Feedback')</button>
            </form>
        </div>
{{--        @else--}}
            @if(isset($feedbacks))
                @foreach($feedbacks as $feedback)
        <div class="mb-5">
            <div class="bg-light-primary border border-dashed border-primary flex-shrink-0 mb-2 notice p-6 rounded">
                <h6>@lang('Your feedback'): ({{\Carbon\Carbon::parse($feedback->created_at)->format('M-d-Y')}})</h6>
                <div class="">
                    {!! rating_star_icons($feedback->star) !!} <span> (
                        {{ floor($feedback->star) }}
                        @lang("star"))</span>
                </div>
                <p class="text-muted fw-bold lh-lg mb-2">{{ $feedback->feedback }}</p>
            </div>
        <!--end::Text-->
        </div>
                @endforeach
            @endif
{{--        @endif--}}


        </div>

    </div>


@endsection
@push('script')
<script>
    $('.emojis .eachEmoji').on('click', function() {
        $('.eachEmoji').removeClass('active')
        $(this).addClass('active')
        let star = $(this).data('value')
        $('#starvalue').val(star)
    })
</script>
@endpush
