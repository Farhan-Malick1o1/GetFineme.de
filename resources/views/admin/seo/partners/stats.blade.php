@extends('admin.layout.app')
@section('title', __('All Partners Stats'))

@section('content')
<div class="post d-flex flex-column-fluid" id="kt_post">
    <!--begin::Container-->
    <div id="kt_content_container mt-5" class="container-xxl">
        <!--begin::Row-->

        <div class="g-5 gx-xxl-8">
            <div class="card p-4 mt-6">
                <h4 class="mb-4">Interaction Stats</h4>
                <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                    <input type="text" id="searchInput" class="form-control w-200px" placeholder="Filter lines..." />

                    <select id="interactionsFilter" class="form-select w-150px">
                        <option value="">Interactions</option>
                        <option value="0">0</option>
                        <option value="1">1+</option>
                        <option value="5">5+</option>
                    </select>

                    <select id="countryFilter" class="form-select w-150px">
                        <option value="">Country</option>
                        @foreach($stats->pluck('country')->unique() as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>

                    <select id="cityFilter" class="form-select w-150px">
                        <option value="">City</option>
                        @foreach($stats->pluck('city')->unique() as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>

                    <input type="date" id="fromDate" class="form-control w-150px" />
                    <input type="date" id="toDate" class="form-control w-150px" />
                </div>

                <div class="table-responsive">
                    <table id="dataTable" class="table align-middle table-row-dashed fs-6 gy-5">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>ID</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Partner Name</th>
                                <th>Type</th>
                                <th>Impressions</th>
                                <th>Phone number</th>
                                <th>Visits</th>
                                <th>Interactions</th>
                                <th>Call</th>
                                <th>WhatsApp</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>


<script>
    $(document).ready(function () {
        let table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('seo.partners.stats.ajax') }}",
                data: function (d) {
                    d.search_input = $('#searchInput').val();
                    d.interactions = $('#interactionsFilter').val();
                    d.country = $('#countryFilter').val();
                    d.city = $('#cityFilter').val();
                    d.fromDate = $('#fromDate').val();
                    d.toDate = $('#toDate').val();
                }
            },
            columns: [
    { data: 'id', name: 'id' },                       // ID
    { data: 'country', name: 'country' },             // Country
    { data: 'city', name: 'city' },                   // City
    { data: 'name', name: 'name' },                   // Partner Name
    { data: 'type', name: 'type' },                   // Type (Partner or Non-Registered Partner)
    { data: 'impressions', name: 'impressions' },     // Impressions
    { data: 'phone_number', name: 'phone_number' },   // Phone number
    { data: 'visit_count', name: 'visit_count' },     // Visits
    {
        data: null,
        name: 'interactions',
        orderable: false,
        searchable: false,
        render: function (data, type, row) {
            return (parseInt(row.call_count) || 0) + (parseInt(row.whatsapp_count) || 0);
        }
    },                                               // Interactions (call_count + whatsapp_count)
    { data: 'call_count', name: 'call_count' },       // Call
    { data: 'whatsapp_count', name: 'whatsapp_count' } // WhatsApp
]
        });

        // Redraw table on filter changes
        $('#searchInput, #interactionsFilter, #countryFilter, #cityFilter, #fromDate, #toDate')
            .on('keyup change', function () {
                table.draw();
            });
    });
</script>




@endsection
