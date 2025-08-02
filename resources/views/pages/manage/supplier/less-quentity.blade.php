@extends('layouts.dashboard-layout')

@section('title', 'Low Stock Items')

@section('style')

@endsection

@section('content')
    @if (Auth::guard('supplier')->check())

        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="card-body-head d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">Your Low Stock Items</h4>
                            <p class="card-description">Only items you've supplied that are below minimum stock.</p>
                        </div>
                        <a href="{{ route('supplier.view.item') }}" class="btn btn-info btn-fw">
                            <i class="fa fa-list" aria-hidden="true"></i>&nbsp; View All Items
                        </a>
                    </div>

                    <div class="pt-3 table-responsive">
                        <table class="table table-dark">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Item Name</th>
                                    <th>Quantity</th>
                                    <th>Minimum</th>
                                    <th>Brand</th>
                                    <th>Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <img src="{{ $item->image ? asset('images/item/' . $item->image) : asset('images/no-image.png') }}"
                                                class="img-fluid" style="width: 50px; height: 50px;" alt="Item Image">
                                        </td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->minimum_quantity }}</td>
                                        <td>{{ $item->brand }}</td>
                                        <td>{{ $item->updated_at->format('Y-m-d') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">All your items have sufficient quantity.</td>
                                    </tr>
                                @endforelse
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
    {{-- <script>
        $(document).ready(function() {
            // Additional JavaScript can be added here if needed
        });
    </script> --}}

@endsection
