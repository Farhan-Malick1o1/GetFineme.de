@extends('user.layout')
@section('title', __("Bulk Import Services"))

@section('content')

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Post-->
        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">

                @include('includes.alerts')
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <h3>@lang('Importdienste')</h3>
                        </div>
                        {{--<div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                        data-select2-id="select2-data-123-0tix">
                            <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">
                                 @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                            </div>

                        </div>--}}
                        <a class="btn btn-primary" style="float:right;" href="{{asset('uploads/service/SampleFineMeServices.xlsx')}}" download="">@lang('Beispiel-Datei herunterladen')</a>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">

						<form action="{{ route('partner.import_service') }}" method="POST" enctype="multipart/form-data">
							@csrf
							<div class="form-group">
								<label for="file">@lang('Excel-Datei auswählen')</label>
								<input type="file" name="file" id="file" class="form-control" accept=".xlsx">
							</div>
							<button type="submit" class="btn btn-primary mt-10">@lang('Importieren')</button>
						</form>
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->
    </div>

@endsection


@push('script')
<script type="text/javascript">


</script>
@endpush
