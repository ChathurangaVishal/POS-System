@extends('layouts.dashboard-layout')

@section('title' , 'Admin Dashboard')

@section('styles')

@endsection

@section('content')


@if(Auth::user()->is_role == 0 || Auth::user()->is_role == 1)


@else

@include('pages.error.404')

@endif



// Supplier login guard
Auth::guard('supplier')->attempt($credentials)







@endsection

@section('script')

@endsection
