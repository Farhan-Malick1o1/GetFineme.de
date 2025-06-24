@extends('admin.layout.app')
@section('title', __('Notifications'))
@section('content')
		<!--begin::Post-->
        <div class="post d-flex flex-column-fluid" >
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Row-->
                <div class="row gy-5 g-xl-8">
                    <!--begin::Col-->
                    <div class="col-12">
                        <!--begin::Mixed Widget 2-->
                        <div class="card card-xxl-stretch" id="vue_notification_page">
                            <notification_item :user="{{ auth()->user() }}" :user_notifications="{{ auth()->user()->notifications }}"  base_url="{{url('/')}}" />
                        </div>
                        <!--end::Mixed Widget 2-->
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
@endsection

@push('script')

@endpush
