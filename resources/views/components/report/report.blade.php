@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/quest.css')}}">

<div class="container-fluid py-4">

<div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Evaluation Questionnaire</h6>
                <p style="font-size: 13px;">(Note: The GREEN color indicates that it has been published, while
                    the BLUE color means it has not been published yet.)</p>
            </div>
            @if ($evaluation->isEmpty())
            <div class="text-center">
                <img src="{{ asset('assets/images/nodata.jpg') }}" alt="No Data Image" style="width: 50%; height: 50%"/>
            </div>
            @else
            <div class="row">
                @foreach ($evaluation as $eval)
                <div class="col-md-4">
                    <a href="{{ route('reportDetails', ['sy' => $eval->school_year, 'sem' => $eval->semester]) }}">
                        <div class="eval_card text-center">
                            <div class="card-icon rounded-circle">
                                <i class="fas fa-folder-open" style="font-size: 70px;"></i>
                            </div>
                            <h6 class="desc" style="font-size: 15px; margin-top: 10px;">
                                {{ $eval->school_year}} - {{ $eval->semester}} Semester</h6>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>


@endsection

@section('scripts')
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endsection