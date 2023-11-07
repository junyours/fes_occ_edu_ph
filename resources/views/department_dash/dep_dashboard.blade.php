@extends('department_dash.dep_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link rel="stylesheet" href="{{ asset('assets1/css/dash.css') }}">

<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">

<!-- Left side columns -->
<div class="row">

    <!-- Card -->
    <div class="col-xxl-6 col-md-6">
        <div class="card info-card sales-card">

            <div class="card-body">
                <h5 class="card-title">Total Faculty</h5>

            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $totalFaculty }}</h6>
                    <!-- <span class="text-muted small pt-2 ps-1">increase</span> -->
                </div>
            </div>
        </div>

    </div>
</div><!-- End Card -->

    <!--Card -->
@foreach($evals as $eval)
    @if ($eval->status == 1)
    <div class="col-xxl-6 col-md-6">
        <div class="card info-card revenue-card">

            <div class="card-body">
                <h5 class="card-title">Evaluation 
                    <span>| @if ($eval->school_year)
                                {{ $eval->school_year }} - {{ $eval->semester }} Semester
                                @else
                                No evaluation in this school year
                                @endif
                    </span></h5>

            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas fa-clipboard"></i>
                </div>
                <div class="ps-3">
                    <h6>On-going</h6>
                </div>
            </div>
        </div>

    </div>
</div><!-- End Card -->
@endif
@endforeach

    @if ($evals->where('status', 1)->isEmpty())
    <div class="col-xxl-6 col-md-6">
        <div class="card info-card revenue-card">

            <div class="card-body">
                <h5 class="card-title">No Evaluation</h5>

            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas fa-clipboard"></i>
                </div>
                <div class="ps-3">
                    <h6>There is no active evaluation available at the moment.</h6>
                </div>
            </div>
        </div>

    </div>
</div><!-- End Card -->

@endif


@if($user->pass_stats === 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var myModal = new bootstrap.Modal(document.getElementById('form'), {
            backdrop: 'static',
            keyboard: false
        });

        myModal.show();
    });
</script>
@endif
<div class="modal fade" id="form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="icon-box">
                    <i class="fas fa-lock"></i>
                </div>
                <h4 class="modal-title w-100">Security Purposes</h4>
            </div>
            <div class="modal-body">
                <p>You are required to change your temporary password to secure your account and set your information.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.department') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
        
</section>
@endsection
