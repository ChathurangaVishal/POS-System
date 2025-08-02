@extends('layouts.dashboard-layout')

@section('title' , 'Admin Dashboard')

@section('styles')

@endsection

@section('content')


@if(Auth::user()->is_role == 0 || Auth::user()->is_role == 1)

<h2>Order #{{ $order->id }}</h2>
<p>Customer: {{ $order->customer->name }}</p>
<p>Cashier: {{ $order->user->name }}</p>
<p>Date: {{ $order->order_date }}</p>
<p>Total Amount: {{ $order->total_amount }}</p>

<hr>

<h3>Items Purchased</h3>
<table>
    <thead>
        <tr>
            <th>Item Name</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->orderItems as $item)
        <tr>
            <td>{{ $item->item->name }}</td>
            <td>{{ $item->unit_price }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->total_price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

<h3>Payments</h3>
<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>Paid</th>
            <th>Remaining</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->payments as $payment)
        <tr>
            <td>{{ $payment->payment_method }}</td>
            <td>{{ $payment->amount_paid }}</td>
            <td>{{ $payment->remaining_amount }}</td>
            <td>{{ $payment->payment_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Full Order Details</h3>
<table>
    <thead>
        <tr>
            <th>name </th>
            <th>quantity </th>
            <th>unit_price</th>
            <th>total_price</th>
        </tr>
    </thead>
    <tbody>
       @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->pivot->quantity }}</td>
                <td>{{ number_format($item->pivot->unit_price, 2) }}</td>
                <td>{{ number_format($item->pivot->total_price, 2) }}</td>
            </tr>
        @endforeach

    </tbody>
</table>
@else

@include('pages.error.404')

@endif


@endsection

@section('script')

@endsection
