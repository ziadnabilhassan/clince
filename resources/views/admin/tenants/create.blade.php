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
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">Create Client</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">

                    {{-- loop errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tenants.store') }}">
                        @csrf

                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-6 mt-3">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}"
                                    required>
                            </div>
                            <!-- full name -->
                            <div class="col-md-6 mt-3">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}"
                                    required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mt-3">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    required>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mt-3">
                                <label>Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
                                    required>
                            </div>

                            <!-- Company -->
                            <div class="col-md-6 mt-3">
                                <label>Clinic Name <span class="text-danger">*</span></label>
                                <input type="text" name="clinic_name" class="form-control"
                                    value="{{ old('clinic_name') }}" required>
                            </div>


                            <!-- Subdomain -->
                            <div class="col-md-6 mt-3">
                                <label>Sub Domain <span class="text-danger">*</span></label>
                                <input type="text" name="domain" class="form-control" value="{{ old('domain') }}"
                                    required>
                            </div>

                            <!-- Password -->
                            <div class="col-md-6 mt-3">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mt-3">
                                <label>Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <div class="col-md-3 mt-3">
                                <label>Plan <span class="text-danger">*</span></label>

                                <select name="plan_id" id="plan_id" class="form-control" required>
                                    <option value="">Choose Plan</option>

                                    @foreach ($plans as $plan)
                                        <option value="{{ $plan->id }}" data-price="{{ $plan->price }}"
                                            data-duration="{{ $plan->duration }}" data-type="{{ $plan->duration_type }}">
                                            {{ $plan->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mt-3">
                                <label>Monthly Price</label>
                                <input type="text" id="monthly_price" class="form-control" readonly>
                            </div>

                            <div class="col-md-3 mt-3">
                                <label>Total Price</label>
                                <input type="text" id="total_price" class="form-control" readonly>
                            </div>

                            <div class="col-md-3 mt-3">
                                <label>Duration</label>
                                <input type="text" id="duration_text" class="form-control" readonly>
                            </div>

                        </div>

                        <div class="mt-4 text-end">
                            <button class="btn btn-primary">Create</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#plan_id').on('change', function() {

            let option = $(this).find(':selected');

            let price = parseFloat(option.data('price')) || 0;
            let duration = parseInt(option.data('duration')) || 0;
            let type = option.data('type') || '';

            $('#monthly_price').val(price);

            let total = price;

            if (type === 'month') {
                total = price * duration;
            }

            if (type === 'year') {
                total = price * (duration * 12);
            }

            if (type === 'day') {
                total = (price / 30) * duration;
            }

            $('#total_price').val(total.toFixed(2));

            $('#duration_text').val(duration + ' ' + type);

        });
    </script>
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
