@extends('layouts.employee')

@section('title', $title)

@section('content')
        <h1>{{ $title }}</h1>
        @include('employee.partials.orders-table')
        {{ $orders->links('pagination::bootstrap-5') }}
@endsection
