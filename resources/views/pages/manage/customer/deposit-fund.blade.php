@extends('layouts.dashboard-layout')

@section('title' , 'Deposit Fund')

@section('styles')

@endsection

@section('content')


@if(Auth::guard('customer')->check())


@else

@include('pages.error.404')

@endif


@endsection

@section('script')

@endsection
