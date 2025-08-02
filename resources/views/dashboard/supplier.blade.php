@extends('layouts.dashboard-layout')

@section('title', 'Suplier Dashboard')

@section('styles')

@endsection

@section('content')

    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="mb-4 col-12 col-xl-8 mb-xl-0">
                    <h3 class="font-weight-bold">Welcome
                        @if (Auth::guard('supplier')->check())
                            {{ Auth::guard('supplier')->user()->name }}
                        @endif
                    </h3>


                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card tale-bg">
                <div class="mt-auto card-people">
                    <img src="{{ asset('template/images/dashboard/people.svg') }}" alt="people">
                    <div class="weather-info">
                        <div class="d-flex">
                            <div>
                                <h2 class="mb-0 font-weight-normal" id="current-time"></h2>
                            </div>
                            <div class="ml-2">
                                <h4 class="location font-weight-normal" id="currrent-date"></h4>
                                <h6 class="font-weight-normal" id="currrent-day"></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 grid-margin transparent">
            <div class="row">
                <div class="mb-4 col-md-6 stretch-card transparent">
                    <div class="card card-tale">
                        <div class="card-body">
                            <p class="mb-4">Company Name</p>
                            <p class="mb-2 fs-30">{{ $data->company }}</p>
                            <p>{{ $data->address_line_1 }} , {{ $data->address_line_2 }}</p>
                        </div>
                    </div>
                </div>
                <div class="mb-4 col-md-6 stretch-card transparent">
                    <div class="card card-dark-blue">
                        <div class="card-body">
                            <p class="mb-4">Contact details</p>
                            <p class="mb-2 fs-30">{{ $data->email }}</p>
                            <p>{{ $data->mobile_number }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="mb-4 col-md-6 mb-lg-0 stretch-card transparent">
                    <div class="card card-light-blue">
                        <div class="card-body">
                            <p class="mb-4">Total Items Supplied</p>
                            <p class="mb-2 fs-30">{{ $totalSuppliedItems }}</p>
                            <a href="{{ route('supplier.view.item') }}" class="text-white">View All Items</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 stretch-card transparent">
                    <div class="card card-light-danger">
                        <div class="card-body">
                            <p class="mb-4">Items Below Minimum Quantity</p>
                            <p class="mb-2 fs-30">{{ $lowStockCount }}</p>
                            <a class="text-white" href="{{ route('supplier.less.quantity') }}">View Details</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <p class="card-title">Order Details</p>
                    <p class="font-weight-500">The total number of sessions within the date range. It is the period time a
                        user is actively engaged with your website, page or app, etc</p>
                    <div class="flex-wrap mb-5 d-flex">
                        <div class="mt-3 mr-5">
                            <p class="text-muted">Order value</p>
                            <h3 class="text-primary fs-30 font-weight-medium">12.3k</h3>
                        </div>
                        <div class="mt-3 mr-5">
                            <p class="text-muted">Orders</p>
                            <h3 class="text-primary fs-30 font-weight-medium">14k</h3>
                        </div>
                        <div class="mt-3 mr-5">
                            <p class="text-muted">Users</p>
                            <h3 class="text-primary fs-30 font-weight-medium">71.56%</h3>
                        </div>
                        <div class="mt-3">
                            <p class="text-muted">Downloads</p>
                            <h3 class="text-primary fs-30 font-weight-medium">34040</h3>
                        </div>
                    </div>
                    <canvas id="order-chart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <p class="card-title">Sales Report</p>
                        <a href="#" class="text-info">View all</a>
                    </div>
                    <p class="font-weight-500">The total number of sessions within the date range. It is the period time a
                        user is actively engaged with your website, page or app, etc</p>
                    <div id="sales-legend" class="mt-4 mb-2 chartjs-legend"></div>
                    <canvas id="sales-chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @if (isset($items_supplier) && count($items_supplier) > 0)
        <p class="card-title">Low Stock Items</p>
        <div id="detailedReports" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @foreach ($items_supplier->chunk(3) as $chunkIndex => $chunk)
                    <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                        <div class="row">
                            @foreach ($chunk as $item)
                                <div class="col-md-4 stretch-card grid-margin grid-margin-md-0">
                                    <div class="card data-icon-card-primary" style="height: 180px;">
                                        <div class="p-3 card-body">
                                            <p class="text-white card-title" style="font-size: 16px;">{{ $item->name }}
                                            </p>
                                            <div class="row">
                                                <div class="text-white col-8">
                                                    <h4 class="mb-1">{{ $item->quantity }}</h4>
                                                    <p class="mb-0">{{ $item->brand }}</p>
                                                </div>
                                                <div class="col-4 d-flex justify-content-end align-items-center">
                                                    @if ($item->image)
                                                        <img src="{{ asset('images/item/' . $item->image) }}"
                                                            alt="Item Image" class="img-fluid"
                                                            style="width: 100px; height: 100px; border-radius: 50%;">
                                                    @else
                                                        <img src="{{ asset('images/no-image.png') }}" alt="No Image"
                                                            class="img-fluid"
                                                            style="width: 60px; height: 60px; border-radius: 50%;">
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Carousel Controls --}}
            <a class="carousel-control-prev" href="#detailedReports" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: black;"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#detailedReports" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: black;"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    @else
        <p class="text-muted">All your items have sufficient stock.</p>
    @endif



@endsection

@section('script')

@endsection
