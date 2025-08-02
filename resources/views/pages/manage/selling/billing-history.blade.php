@extends('layouts.dashboard-layout')

@section('title', 'Billing History')

@section('styles')

@endsection

@section('content')

    @if ((Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0) || (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1))


        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="card-body-head">
                        <div>
                            <h4 class="card-title">POS Billing History</h4>
                            <p class="card-description">
                                Review past transactions and billing details.</code>
                            </p>
                        </div>
                        <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                            <a href="{{ route('pos') }}"><button type="button" class="btn btn-inverse-success btn-fw"><i
                                        class="fa fa-plus" aria-hidden="true"></i>&nbsp&nbsp Add</button></a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer name</th>
                                    <th>Order date</th>
                                    <th>Total amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($orders as $data)
                                    <tr>
                                        <td>
                                            {{ $data->order_id }}
                                        </td>
                                        <td>
                                            {{ optional($data->customer)->customer_name ?? 'Walk-in Customer' }}
                                        </td>
                                        <td>
                                            {{ $data->order_date }}
                                        </td>
                                        <td>
                                            {{ $data->total_amount }}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        @include('pages.error.404')

    @endif

@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ✅ Validation Error Alert -->
    @if ($errors->any() || session('fail'))
        <script>
            window.addEventListener('load', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#3085d6',
                });
            });
        </script>
    @endif

    {{-- #t 7.1 this function for delete user --}}
    <script>
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const cashierId = this.getAttribute('data-id');
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `/superadmin/delete/${cashierId}`;
                    }
                });
            });
        });
    </script>

    <!-- ✅ Cancel Button Alert and Manual Clear -->
    <script>
        document.getElementById('cancelButton')?.addEventListener('click', function() {
            Swal.fire({
                title: "Are you sure?",
                text: "This will clear all the form fields!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, clear it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    clearFormFields();
                    Swal.fire({
                        title: "Cleared!",
                        text: "All fields have been cleared.",
                        icon: "success"
                    });
                }
            });
        });

        function clearFormFields() {
            const form = document.querySelector('.forms-sample');

            // Clear text/email/password/number fields
            form.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], input[type="number"]')
                .forEach(input => {
                    input.value = '';
                });

            // Clear selects
            form.querySelectorAll('select').forEach(select => {
                select.selectedIndex = 0;
            });

            // Clear file input and preview image
            const fileInput = form.querySelector('input[type="file"]');
            if (fileInput) fileInput.value = '';

            const previewImg = form.querySelector('.update-img');
            if (previewImg) previewImg.src = ''; // or set to a default placeholder

            // Clear textareas if you add any later
            form.querySelectorAll('textarea').forEach(textarea => {
                textarea.value = '';
            });
        }
    </script>
@endsection
