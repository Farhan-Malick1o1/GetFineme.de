@extends('layout.app')
@section('title', __("SEO Import Non Register Partners"))

@section('content')

        <!--begin::Post-->
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">


                        </div>
                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5"
                        data-select2-id="select2-data-123-0tix">
                        <div class="w-100 mw-150px" data-select2-id="select2-data-122-mhmq">
							 @if(session('success'))
								<div class="alert alert-success">
									{{ session('success') }}
								</div>
							@endif

                        </div>

                    </div>
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body pt-0">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

						<form action="{{ route('import.un_registerd_partners') }}" method="POST" enctype="multipart/form-data">
							@csrf
							<div class="form-group">
								<label for="file">Choose Excel File</label>
								<input type="file" name="file" id="file" class="form-control">
							</div>
							<button type="submit" class="btn btn-primary">Import</button>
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
