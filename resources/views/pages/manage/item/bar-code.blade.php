@extends('layouts.dashboard-layout')

@section('title' , 'Bar Code')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)

<div class="col-12 grid-margin stretch-card">
    <div class="card">
     <div class="card-body">
       <h4 class="card-title">Generate Barcode</h4>
       <p class="card-description">
         Create barcodes for inventory items.
       </p>
       <form class="form-inline" method="POST" action="{{ route('create.barcode')}}">
        @csrf
         {{-- <label class="sr-only" for="inlineFormInputName2">Name</label> --}}
         {{-- <input type="text" class="mb-2 form-control mr-sm-2" id="inlineFormInputName2" placeholder="Jane Doe"> --}}
                <select name="item_id" class="mb-2 form-control mr-sm-2">
                    <option value="" disabled selected>Select Item</option>
                    @foreach($item as $data)
                        <option value="{{ $data->item_id }}">{{ $data->name }}</option>
                    @endforeach
                </select>

         {{-- <label class="sr-only" for="inlineFormInputGroupUsername2">Username</label> --}}
         <div class="mb-2 input-group mr-sm-2">
           {{-- <div class="input-group-prepend">
             <div class="input-group-text">@</div>
           </div> --}}
           <input type="text" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Price" name="price">
         </div>

         <div class="mb-2 input-group mr-sm-2">

                <input type="text" class="form-control" id="exampleInputCity1" placeholder="Description" name="description">
                {{-- <textarea class="form-control" id="description" placeholder="Description" name="description" rows="4">{{ old('description') }}</textarea> --}}

            </div>

         <div class="form-check mx-sm-2">
           {{-- <label class="form-check-label">
             <input type="checkbox" class="form-check-input" checked>
             Remember me
           </label> --}}
         </div>
         <button type="submit" class="mb-2 btn btn-primary">Submit</button>
       </form>
     </div>
   </div>
 </div>

            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">View Barcodes</h4>
                  <p class="card-description">
                    Browse or manage barcodes for inventory items.
                  </p>
                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Item</th>
                          <th>Brand</th>
                          <th>BarCode</th>
                          <th>Price</th>
                          <th>Create tade</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>

                        @foreach ($barcode as $data)

                        <tr>
                          <td>{{ $data->barcode_id }}</td>
                          <td>{{ $data->item->name}}</td>
                          <td>{{ $data->item->brand}}</td>
                          <td>

                            {!! DNS1D::getBarcodeHTML("$data->code", 'C128', 2, 50) !!}
                            {{-- {!! DNS2D::getbarcodeHTML("$data->code", 'QRCODE') !!} --}}
                            {{-- {{ $data->code }} --}}
                        </td>
                          <td>{{ $data->price }}</td>
                          <td>{{date('d-m-y H:i', strtotime($data->created_at)) }}</td>
                            {{-- <td>{{ $data->item->name ?? '-' }}</td>
                            <td>{{ $data->brand ?? '-' }}</td>
                            <td>{{ $data->code }}</td>
                            <td>{{ $data->price }}</td> --}}

                          {{-- <td><label class="badge badge-danger">Pending</label></td> --}}
                          <td>
                            <a type="button" class="btn btn-social-icon btn-outline-linkedin custom-icon-btn" href="">
                            <i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i>
                            </a>
                            &nbsp;&nbsp;
                                {{-- <a type="button" class="btn btn-social-icon btn-outline-google" href="{{ route('sa.delete.cashier', $data->user_id) }}"><i class="fa fa-trash" aria-hidden="true"></i></a> --}}
                            <a type="button" href="javascript:void(0);"
                            class="btn btn-social-icon btn-outline-google delete-btn custom-icon-btn"
                            data-id="">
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
@endsection
