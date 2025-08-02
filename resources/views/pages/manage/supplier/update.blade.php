@extends('layouts.dashboard-layout')

@section('title' , 'Update Supplier')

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
         Update supplier details
        </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('sa.view.supplier') }}"><button type="button" class="btn btn-inverse-info btn-fw"><i class="fa fa-list" aria-hidden="true"></i>&nbsp&nbsp View All</button></a>
            </div>
        </div>
        <form action="{{ route('sa.update.supplier.details', ['supplierId' => $supplier->supplier_id]) }}" class="forms-sample" method="POST" enctype="multipart/form-data">
            @csrf

          <div class="input-item-fix">
                <div class="form-group">
                    <label for="exampleInputName1">Supplier Name</label>
                    <input type="text" class="form-control" id="exampleInputName1" placeholder="Supplier Name" name="name" value="{{ $supplier->name }}">
                </div>


                <div class="form-group">
                    <label for="exampleInputcompany">Company Name</label>
                    <input type="text" class="form-control" id="exampleInputcompany" placeholder="Company Name" name="company" value="{{ $supplier->company }}">
                </div>


            </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputEmail3">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Email" name="email" value="{{ $supplier->email }}">
            </div>

            <div class="form-group">
                <label for="exampleInputmobile">Mobile Number</label>
                <input type="text" class="form-control" id="exampleInputmobile" placeholder="Mobile Number" name="mobile" value="{{ $supplier->mobile_number }}">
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
                    <option value="Male" {{ $supplier->gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $supplier->gender == 'Female' ? 'selected' : '' }}>Female</option>
              </select>

            </div>


        <div class="form-group">
            <label for="image" class="form-label">Upload Image</label>
            <div class="input-group">
                {{-- <input type="text" class="form-control" placeholder="Upload Image" id="fileText" disabled> --}}
                <img src="{{ asset('images/supplier/' .  $supplier->image) }}" alt="image" width="80" height="80" class="update-img">&emsp;&emsp;
                <button class="btn btn-secondary" type="button" onclick="document.getElementById('image').click()">Browse</button>
            </div>
            <input type="file" id="image" name="image" class="d-none" value="">
        </div>
    </div><br>

                <div class="form-group">
                    <label>Company Location Details</label>
                </div>



          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity1">Address Line 1</label>
                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Address Line 1" name="address_line_1" value="{{ $supplier->address_line_1 }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity2">Address Line 2</label>
                <input type="text" class="form-control" id="exampleInputCity2" placeholder="Address Line 2" name="address_line_2" value="{{ $supplier->address_line_2 }}">
            </div>

            <div class="form-group">
                <label for="exampleInputCity3">Address Line 3</label>
                <input type="text" class="form-control" id="exampleInputCity3" placeholder="Address Line 3" name="address_line_3" value="{{ $supplier->address_line_3 }}">
            </div>
          </div>

          <div class="input-item-fix">
            <div class="form-group">
                <label for="exampleInputCity">City</label>
                <input type="text" class="form-control" id="exampleInputCity" placeholder="City" name="city" value="{{ $supplier->city }}">
            </div>

            <div class="form-group">
                <label for="exampleInputpcd">Postal Code</label>
                <input type="number" class="form-control" id="exampleInputpcd" placeholder="Postal Code" name="postal_code" value="{{ $supplier->postal_code }}">
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="submit" class="mr-2 btn btn-primary">Update</button>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- <script src="https://cdn.tailwindcss.com"></script> --}}
{{-- <script src="https://cdn.tailwindcss.com"></script> --}}
{{-- <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp,container-queries"></script> --}}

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
