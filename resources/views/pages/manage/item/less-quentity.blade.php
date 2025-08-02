@extends('layouts.dashboard-layout')

@section('title', 'Less Quentity')

@section('styles')

@endsection

@section('content')

    @if (
        (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0) ||
            (Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 1) )

        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="card-body-head">
                        <div>
                            <h4 class="card-title">Low Stock Items</h4>
                            <p class="card-description">
                                View items with quantities below the minimum threshold.
                            </p>
                        </div>
                        <div class="template-demo d-flex justify-content-end my-row1 addmanage">
                            <button type="button" class="btn btn-info btn-fw"><i class="fa fa-list"
                                    aria-hidden="true"></i>&nbsp&nbsp View All</button>
                        </div>
                    </div>
                    <div class="pt-3 table-responsive">
                        <table class="table table-dark">
                            <thead>
                                <tr>
                                    <th>
                                        #No
                                    </th>
                                    <th>
                                        Image
                                    </th>
                                    <th>
                                        Item name
                                    </th>
                                    <th>
                                        Quentity
                                    </th>
                                    <th>
                                        Brand
                                    </th>
                                    <th>
                                        Order date
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if ($item->image)
                                                <img src="{{ asset('images/item/' . $item->image) }}" alt="Item Image"
                                                    class="img-fluid" style="width: 50px; height: 50px;">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}" alt="No Image"
                                                    class="img-fluid" style="width: 50px; height: 50px;">
                                            @endif
                                        </td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->brand }}</td>
                                        <td>{{ $item->updated_at->format('Y-m-d') }}</td> {{-- or order_date if available --}}
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">All items have sufficient quantity.</td>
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

@endsection
