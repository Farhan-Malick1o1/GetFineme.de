@extends('user.layout')
@section('title', __('Inbox'))
@section('content')
<!--begin::Post-->
<div class="post d-flex flex-column-fluid" id="kk_live_chat">
    <live-chat :user="{{ auth()->user() }}" :user_notifications="{{ auth()->user()->notifications }}"  base_url="{{url('/')}}"></live-chat>
</div>
<!--end::Post-->
@endsection

@push('script')
<script src="{{asset('admin/js/custom/apps/chat/chat.js')}}"></script>
@endpush
