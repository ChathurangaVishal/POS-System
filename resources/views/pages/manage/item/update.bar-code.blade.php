@extends('layouts.dashboard-layout')

@section('title' , 'Admin Dashboard')

@section('styles')

@endsection

@section('content')


@if(Auth::guard('web')->check() && Auth::guard('web')->user()->is_role == 0)


@else

@include('pages.error.404')

@endif


@endsection

@section('script')

@endsection
