@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
<h1>Transaction Details</h1>

    <p>Transaction Number:{{ $details->transaction_number }}</p>

@endsection

@section('scripts')

@endsection