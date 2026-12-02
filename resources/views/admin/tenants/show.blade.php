@extends('layouts.master')
@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto mr-2">Client</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/</span>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">Details</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row opened -->
    <div class="row row-sm mt-4">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Name:</div>
                                    <div class="col-9">{{ $tenant->full_name }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Phone:</div>
                                    <div class="col-9">{{ $tenant->phone }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Email:</div>
                                    <div class="col-9">{{ $tenant->email }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Clinic Name:</div>
                                    <div class="col-9">{{ $tenant->clinic_name }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Sub Domain:</div>
                                    <div class="col-9">{{ $tenant->domain?->domain }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">DB Name:</div>
                                    <div class="col-9">{{ $tenant->tenancy_db_name }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Status:</div>
                                    @if ($tenant->is_active)
                                        <div class="col-9">
                                            <span class="tag tag-success">Active</span>
                                        </div>
                                    @else
                                        <div class="col-9">
                                            <span class="tag tag-warning">Disable</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="card mb-2">
                                <div class="card-body row p-3">
                                    <div class="col-3 font-weight-bold">Added Date:</div>
                                    <div class="col-9">{{ $tenant->created_at }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- subescription --}}
                    <div class="row row-sm mt-3">

                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Current Subscription</h5>
                                </div>

                                <div class="card-body">

                                    @if ($current)
                                        <div class="row">

                                            <div class="col-md-6 mb-2">
                                                <strong>Plan:</strong>
                                                {{ $current->plan->name }}
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Status:</strong>
                                                <span class="badge badge-success">
                                                    {{ $current->status }}
                                                </span>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Price:</strong>
                                                {{ $current->price }}
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Start:</strong>
                                                {{ $current->starts_at }}
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>End:</strong>
                                                {{ $current->ends_at }}
                                            </div>

                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-0">
                                            No Active Subscription
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Change Subscription Card --}}
            <div class="card">
                <div class="card-header">

                    <div class="row row-sm mt-3">

                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Manage Subscription</h5>
                                </div>

                                <div class="card-body">

                                    <form method="POST" action="{{ route('tenants.subscription.change', $tenant->id) }}">
                                        @csrf

                                        <div class="row">

                                            <div class="col-md-8">
                                                <select name="plan_id" class="form-control" required>
                                                    <option value="">Choose Plan</option>

                                                    @foreach ($plans as $plan)
                                                        <option value="{{ $plan->id }}"
                                                            class="{{ $current?->id == $plan->id ? 'selected' : '' }}">
                                                            {{ $plan->name }} - {{ $plan->price }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <button class="btn btn-primary btn-block" type="submit"
                                                    onclick="return confirm('Change plan ?')">
                                                    Change Plan
                                                </button>
                                            </div>

                                        </div>

                                    </form>

                                    @if ($current)
                                        <hr>
                                        <form method="POST"
                                            action="{{ route('tenants.subscription.cancel', $tenant->id) }}">
                                            @csrf

                                            <button class="btn btn-danger"
                                                onclick="return confirm('Cancel subscription ?')">
                                                Cancel Current Subscription
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Subscription History --}}
            <div class="card">
                <div class="card-header">

                    <div class="row row-sm mt-3">

                        <div class="col-xl-12">
                            <div class="card">

                                <div class="card-header">
                                    <h5 class="mb-0">Subscription History</h5>
                                </div>

                                <div class="card-body">

                                    <table class="table table-bordered">

                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Plan</th>
                                                <th>Status</th>
                                                <th>Price</th>
                                                <th>Start</th>
                                                <th>End</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($tenant->subscriptions as $index => $sub)
                                                <tr>
                                                    <td>{{ ++$index }}</td>
                                                    <td>{{ $sub->plan?->name ?? '--' }}</td>
                                                    <td>
                                                        <span class="badge {{ $sub->status->badgeClass() }}">
                                                            {{ $sub->status->label() }}
                                                        </span>
                                                        @if ($sub->status->value === \App\Enums\SubscriptionStatus::CANCELLED->value)
                                                            <span class="text-muted small mt-1">
                                                                Cancelled at:
                                                                {{ $sub->cancelled_at?->format('Y-m-d H:i') ?? '--' }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $sub->price }}</td>
                                                    <td>{{ $sub->starts_at }}</td>
                                                    <td>{{ $sub->ends_at }}</td>
                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/responsive.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>
    <!--Internal  Datatable js -->
    <script src="{{ URL::asset('assets/js/table-data.js') }}"></script>

    {{-- delete --}}
    <script>
        $('.employee-delete').on('click', function() {
            id = $(this).data('id');
            if (id != null) {
                $('#delete').find('input.id').val(id);
            }
        })
    </script>
@endsection
