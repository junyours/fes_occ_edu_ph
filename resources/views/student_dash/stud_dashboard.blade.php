@extends('student_dash.stud_home', ['class' => 'g-sidenav-show bg-gray-100'])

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
        @foreach ($evaluations as $evaluation)
            @if ($evaluation->status == 1)
                <div class="col-xxl-12 col-md-6">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h5 class="card-title">Academic School Year:
                                @if ($evaluation->school_year)
                                {{ $evaluation->school_year }}
                                @else
                                No evaluation in this school year
                                @endif
                            </h5>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="bi bi-clipboard-fill"></i>
                                </div>
                                <div class="ps-3">
                                    <h6>Evaluation:
                                        @if ($evaluation->semester)
                                        {{ $evaluation->semester }} Semester
                                        @else
                                        No evaluation in this semester
                                        @endif
                                    </h6>
                                    <a href="{{ route('studeval.index') }}"><span class="text-success small pt-1 fw-bold">Start Now</span></a>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Card -->
                </div>
            @endif
        @endforeach

        @if ($evaluations->where('status', 1)->isEmpty())
            <!-- Display a card with a message when there is no active evaluation -->
            <div class="col-xxl-12 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">No Evaluation</h5>
                        <p class="card-text">There is no active evaluation available at the moment.</p>
                    </div>
                </div><!-- End Card -->
            </div>
        @endif
    </div>
</section>
@endsection
