@extends('layouts.dashboard-layout')

@section('title' , 'Update Customer')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0 || Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1)

<div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
       <div class="card-body-head">
            <div>
                <h4 class="card-title">Customer Manage</h4>
                <p class="card-description">
          Fill Following Fields
        </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('view.customer') }}"><button type="button" class="btn btn-inverse-info btn-fw"><i class="fa fa-list" aria-hidden="true"></i>&nbsp&nbsp View All</button></a>
            </div>
        </div>
        <form action="{{ route('update.customer.details', ['customerId' => $customer->customer_id]) }}" class="forms-sample" method="POST" enctype="multipart/form-data">
            @csrf

          <div class="form-group">
            <label for="exampleInputName1">Name</label>
            <input type="text" class="form-control" id="exampleInputName1" placeholder="Name" name="name" value="{{ $customer->name }}">
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputEmail3">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Email" name="email" value="{{ $customer->email }}">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail3">Mobile Number</label>
                <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Mobile Number" name="mobile" value="{{ $customer->mobile_number }}">
            </div>
          </div>

          <div class="form-group">
            <label for="exampleInputPassword4">New Password (leave blank to keep old)</label>
            <input type="password" class="form-control" id="exampleInputPassword4" placeholder="Password" name="password">
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleSelectGender">Gender</label>
                <select class="form-control" name="gender">
                        <option value="Male" {{ $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                </select>

                </div>


                <div class="form-group">
                    <label for="image" class="form-label">Upload Image</label>
                    <div class="input-group">
                        {{-- <input type="text" class="form-control" placeholder="Upload Image" id="fileText" disabled> --}}
                        <img src="{{ asset('images/customer/' .  $customer->image) }}" alt="image" width="80" height="80" class="update-img">&emsp;&emsp;
                        <button class="btn btn-secondary" type="button" onclick="document.getElementById('image').click()">Browse</button>
                    </div>
                    <input type="file" id="image" name="image" class="d-none" value="">
                </div>
            </div>




          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity1">Address Line 1</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 1" name="address_line_1" value="{{ $customer->address->address_line_1 }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Address Line 2</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 2" name="address_line_2" value="{{ $customer->address->address_line_2 }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Address Line 3</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 3" name="address_line_3" value="{{ $customer->address->address_line_3 }}">
            </div>
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity1">City</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="City" name="city" value="{{ $customer->address->city }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Postal Code</label>
                <input type="number" class="form-control" id="exampleInputCity1" placeholder="Postal Code" name="postal_code" value="{{ $customer->address->postal_code }}">
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="submit" class="mr-2 btn btn-primary">Submit</button>
                <button type="button" class="btn btn-inverse-danger btn-fw" id="cancelButton">Clear</button>
            </div>
                <a class="btn btn-inverse-secondary btn-fw" href="{{ route('view.customer') }}">Cancel</a>
          </div>

        </form>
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
    window.addEventListener('load', function () {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#3085d6',
        });
    });
</script>
@endif

<!-- ✅ Cancel Button Alert and Manual Clear -->
<script>
    document.getElementById('cancelButton')?.addEventListener('click', function () {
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
        form.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], input[type="number"]').forEach(input => {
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
