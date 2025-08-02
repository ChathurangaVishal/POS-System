@extends('layouts.dashboard-layout')

@section('title' , 'View Supplier')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)


<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="card-body-head">
            <div>
                <h4 class="card-title">View Suppliers</h4>
                <p class="card-description">
                Browse all supplier records.
                </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('sa.add.supplier') }}"><button type="button" class="btn btn-inverse-success btn-fw"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp&nbsp Add</button></a>
            </div>
        </div>
        <div class="table-responsive">
          <table class="table table-striped">
           <thead>
            <tr>
                <th>User</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile Number</th>
                <th>City</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>
                @foreach ($supplier as $data)

                <tr>
                <td class="py-1">
                  <img src="{{ asset('images/supplier/' .  $data->image) }}" alt="image" width="100" height="100"/>
                </td>
                <td>
                  {{ $data->name }}
                </td>
                <td>

                  {{ $data->email }}
                </td>
                <td>
                  {{ $data->mobile_number}}
                </td>
                <td>
                  {{ $data->city}}
                </td>
                <td>
                  <a type="button" class="btn btn-social-icon btn-outline-linkedin custom-icon-btn" href="{{ route('sa.update.supplier', $data->supplier_id) }}">
                <i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i>
                </a>
                &nbsp;&nbsp;
                    {{-- <a type="button" class="btn btn-social-icon btn-outline-google" href="{{ route('sa.delete.cashier', $data->user_id) }}"><i class="fa fa-trash" aria-hidden="true"></i></a> --}}
                <a type="button" href="javascript:void(0);"
                class="btn btn-social-icon btn-outline-google delete-btn custom-icon-btn"
                data-id="{{ $data->supplier_id }}">
                <i class="fa fa-trash" aria-hidden="true"></i>
                </a>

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

{{-- #t 7.1 this function for delete user --}}
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const supplierId = this.getAttribute('data-id');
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
                    window.location.href = `/superadmin/delete/supplier/${supplierId}`;
                }
            });
        });
    });
</script>

@endsection
