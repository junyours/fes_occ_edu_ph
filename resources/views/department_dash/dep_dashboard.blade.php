@extends('department_dash.dep_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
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

<div class="col-12">
    <div class="card">
    <div class="card-body">
        <h5 class="card-title">Reports <span>/Today</span></h5>

        <div id="rankingchart"></div>

    </div>

    </div>
</div><!-- End Reports -->
@endif

        
</section>
@endsection
