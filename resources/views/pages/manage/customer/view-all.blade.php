@extends('layouts.dashboard-layout')

@section('title' , 'View Customer')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0 || Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1)

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="card-body-head">
            <div>
                <h4 class="card-title">View Customers</h4>
                <p class="card-description">
               Browse all customer records.
                </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('add.customer.page') }}"><button type="button" class="btn btn-inverse-success btn-fw"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp&nbsp Add</button></a>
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
                <th>Point</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>
                @foreach ($customer as $data)

                <tr>
                <td class="py-1">
                  <img src="{{ asset('images/customer/' .  $data->image) }}" alt="image" width="auto" height="auto"/>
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
                  {{ $data->address->city}}
                </td>
                <td>
                  {{ $data->point}}
                </td>
                <td>
                  <a type="button" class="btn btn-social-icon btn-outline-linkedin custom-icon-btn" href="{{ route('update.customer.page', $data->customer_id) }}"><i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i></a>&nbsp;&nbsp;

                  {{-- # t07 - delete button only super admin --}}
                  @if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)
                    <a type="button" class="btn btn-social-icon btn-outline-google delete-btn custom-icon-btn" href="{{ route('sa.delete.customer', $data->customer_id)}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
                  @endif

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
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // stop the default anchor action
            const href = this.getAttribute('href'); // get the link directly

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
                    window.location.href = href;
                }
            });
        });
    });
</script>

@endsection
