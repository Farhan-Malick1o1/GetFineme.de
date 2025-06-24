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
                                <th>Impressions</th>
                                <th>Visits</th>
                                <th>Interactions</th>
                                <th>Call</th>
                                <th>WhatsApp</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats as $stat)
                                <tr>
                                    <td>{{ $stat->partner_id ?? '-' }}</td>
                                    <td>{{ $stat->country ?? '-' }}</td>
                                    <td>{{ $stat->city ?? '-' }}</td>
                                    <td>{{ $stat->partner_name ?? '-'  }}</td>
                                    <td>{{ $stat->impressions ?? 0 }}</td>
                                    <td>{{ $stat->visits ?? '-' }}</td>
                                    <td>{{ $stat->call_count + $stat->whatsapp_count }}</td>
                                    <td>{{ $stat->call_count ?? '-' }}</td>
                                    <td>{{ $stat->whatsapp_count ?? '-' }}</td>
                                </tr>
                            @endforeach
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
        var table = $('#dataTable').DataTable({
            language: {
                url: "{{ asset('/datatable.de.json') }}"
            },
            responsive: true,
            pageLength: 25,
            order: [[0, 'desc']], // Order by ID desc
        });

        // Global search
        $('#searchInput').on('keyup', function () {
            table.search(this.value).draw();
        });

        // Filter by interactions
        $('#interactionsFilter').on('change', function () {
            let val = this.value;
            
            if (val === "0") {
                // show rows with exactly 0
                table.column(6).search('^0$', true, false).draw();
            } else if (val === "1") {
                // show rows with 1 or more
                table.column(6).search('^[1-9][0-9]*$', true, false).draw();
            } else if (val === "5") {
                // show rows with 5 or more
                table.column(6).search('^([5-9]|[1-9][0-9]+)$', true, false).draw();
            } else {
                table.column(6).search('').draw(); // reset filter
            }
        });


        // Filter by country
        $('#countryFilter').on('change', function () {
            table.column(1).search(this.value).draw();
        });

        // Filter by city
        $('#cityFilter').on('change', function () {
            table.column(2).search(this.value).draw();
        });

        // Date filter logic
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            let from = $('#fromDate').val();
            let to = $('#toDate').val();
            let dateStr = data[0]; // change if you use a real date column

            if (!from && !to) return true;

            let date = new Date(dateStr);
            if (from && date < new Date(from)) return false;
            if (to && date > new Date(to)) return false;

            return true;
        });

        $('#fromDate, #toDate').on('change', function () {
            table.draw();
        });
    });
</script>


@endsection