@extends('layouts.dashboard-layout')

@section('title' , 'Add Supplier')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)



<div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
       <div class="card-body-head">
            <div>
                <h4 class="card-title">Manage Supplier</h4>
                <p class="card-description">
          Add supplier details
        </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('sa.view.supplier') }}"><button type="button" class="btn btn-inverse-info btn-fw"><i class="fa fa-list" aria-hidden="true"></i>&nbsp&nbsp View All</button></a>
            </div>
        </div>
        <form action="{{ route('insert.supplier') }}" class="forms-sample" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="input-item-fix">
                <div class="form-group">
                    <label for="exampleInputName1">Supplier Name</label>
                    <input type="text" class="form-control" id="exampleInputName1" placeholder="Supplier Name" name="name" value="{{ old('name') }}">
                    <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                </div>

                <div class="form-group">
                    <label for="exampleInputcompany">Company Name</label>
                    <input type="text" class="form-control" id="exampleInputcompany" placeholder="Company Name" name="company" value="{{ old('company') }}">
                    <span class="text-danger">@error('company'){{ $message }}@enderror</span>
                </div>

            </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputEmail3">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Email" name="email" value="{{ old('email') }}">
                <span class="text-danger">@error('email'){{ $message }}@enderror</span>
            </div>

            <div class="form-group">
                <label for="exampleInputmobile">Mobile Number</label>
                <input type="text" class="form-control" id="exampleInputmobile" placeholder="Mobile Number" name="mobile" value="{{ old('mobile') }}">
                <span class="text-danger">@error('mobile'){{ $message }}@enderror</span>
            </div>
          </div>

          <div class="form-group">
            <label for="exampleInputPassword4">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword4" placeholder="Password" name="password">
            <span class="text-danger">@error('password'){{ $message }}@enderror</span>
          </div>

          <div class="input-item-fix">
          <div class="form-group">
            <label for="exampleSelectGender">Gender</label>
              <select class="form-control" id="exampleSelectGender" name="gender" value="{{ old('gender') }}">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
              <span class="text-danger">@error('gender'){{ $message }}@enderror</span>
            </div>



        <div class="form-group">
            <label for="image" class="form-label">Upload Image</label>
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Upload Image" id="fileText" disabled>
                <button class="btn btn-secondary" type="button" onclick="document.getElementById('image').click()">Browse</button>
            </div>
            <input type="file" id="image" name="image" class="d-none" value="{{ old('image') }}">
            <span class="text-danger">@error('image'){{ $message }}@enderror</span>
        </div>
    </div>


          <div class="form-group"><br>
            <label for="exampleInputPassword4"><b>Company Location Details</b></label>
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity1">Address Line 1</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 1" name="address_line_1" value="{{ old('address_line_1') }}">
                <span class="text-danger">@error('address_line_1'){{ $message }}@enderror</span>
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Address Line 2</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 2" name="address_line_2" value="{{ old('address_line_2') }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Address Line 3</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 3" name="address_line_3" value="{{ old('address_line_3') }}">
            </div>
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity1">City</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="City" name="city" value="{{ old('city') }}">
                <span class="text-danger">@error('city'){{ $message }}@enderror</span>
            </div>

            <div class="form-group">
                <label for="exampleInputCity1">Postal Code</label>
                <input type="number" class="form-control" id="exampleInputCity1" placeholder="Postal Code" name="postal_code" value="{{ old('postal_code') }}">
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="submit" class="mr-2 btn btn-primary">Submit</button>
                <button type="button" class="btn btn-inverse-danger btn-fw" id="cancelButton">Clear</button>
            </div>
                <a class="btn btn-inverse-secondary btn-fw" href="{{ route('sa.view.supplier') }}">Cancel</a>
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
<script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('js/file-upload.js') }}"></script>
<!--#v7: SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



{{--#v7: this script for upload life --}}
<script>
    document.getElementById('image').addEventListener('change', function () {
        const fileName = this.files[0] ? this.files[0].name : 'No file chosen';
        document.getElementById('fileName').textContent = fileName;
    });
</script>

<!-- ✅ Validation Error Alert (show only if errors exist and not from cancel action) -->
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


<!-- ✅ Cancel Button Alert and Clear Logic -->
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
                clearFields();
                Swal.fire({
                    title: "Cleared!",
                    text: "All fields have been cleared.",
                    icon: "success"
                });
            }
        });
    });

    function clearFields() {
        const form = document.querySelector('form');
        form.reset();

        document.querySelectorAll('input[type="text"], input[type="email"], input[type="number"], input[type="password"]').forEach(el => {
            el.value = '';
        });

        document.querySelectorAll('.text-danger').forEach(el => {
            el.innerText = '';
        });

        const fileText = document.getElementById('fileText');
        if (fileText) fileText.value = '';
    }
</script>
@endsection



