@extends('layouts.dashboard-layout')

@section('title' , 'View Item')

@section('styles')

@endsection

@section('content')

@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0 || Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1 || Auth::guard('supplier')->check())


<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="card-body-head">
            <div>
                <h4 class="card-title">View Inventory</h4>
                <p class="card-description">
                Browse all items in the inventory.</code>
                </p>
            </div>
            <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                <a href="{{ route('sa.add.item') }}"><button type="button" class="btn btn-inverse-success btn-fw"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp&nbsp Add</button></a>
            </div>
        </div>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>
                  Item
                </th>
                <th>
                  Name
                </th>
                <th>
                  Brand
                </th>
                <th>
                  Quantity
                </th>
                <th>
                  Status
                </th>
                 <th>
                  Sales Price
                </th>
                <th>
                  Discount(%)
                </th>
                @if (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)
                {{-- <th>
                    Profit
                </th> --}}
                <th>
                    Action
                </th>
                @endif
              </tr>

            </thead>
            <tbody>
                @foreach ($items as $item)

                <tr>
                <td class="py-1">
                  <img src="{{ asset('images/item/' .  $item->image) }}" alt="image" width="auto" height="auto"/>
                </td>
                <td>
                  {{ $item->name }}
                </td>
                <td>

                  {{ $item->brand }}
                </td>
                <td>
                  {{ $item->quantity }}
                </td>
                <td>
                  {{ $item->status}}
                </td>
                <td>
                  {{ $item->sales_price}}
                </td>
                <td>
                  {{ $item->discount}}
                </td>
                @if (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)
                    {{-- <td>
                    @php
                    $profit = ($item->sales_price - $item->buy_price - $item->discount)*$item->quantity;
                    //echo $profit;
                    @endphp
                    {{ number_format($profit, 2) }}
                    </td> --}}

                    <td>
                    <a type="button" class="btn btn-social-icon btn-outline-linkedin custom-icon-btn" href="{{ route('sa.update.item', $item->item_id) }}">
                    <i class="fa fa-pencil-square fa-lg" aria-hidden="true"></i>
                    </a>
                    &nbsp;&nbsp;
                        {{-- <a type="button" class="btn btn-social-icon btn-outline-google" href="{{ route('sa.delete.cashier', $data->user_id) }}"><i class="fa fa-trash" aria-hidden="true"></i></a> --}}
                    <a type="button" href="javascript:void(0);"
                    class="btn btn-social-icon btn-outline-google delete-btn custom-icon-btn"
                    data-id="{{ $item->item_id }}">
                    <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>
                    </td>
                @endif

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
            const itemId = this.getAttribute('data-id');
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
                    window.location.href = `/superadmin/delete/item/${itemId}`;
                }
            });
        });
    });
</script>
@endsection
