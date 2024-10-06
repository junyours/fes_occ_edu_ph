@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/quest.css')}}">

<div class="container-fluid py-4">
    @if ($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.guidance') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
<div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Evaluation Report</h6>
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