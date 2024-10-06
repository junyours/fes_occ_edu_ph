@extends('student_dash.stud_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">
<style>

        .table-container {
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch; /* Optional: smooth scrolling on iOS */
            max-width: 100%;
            margin-bottom: 10px; /* Adjust margin as needed */
        }
    /* Add custom CSS for responsive design */
    @media (max-width: 767px) {
        /* Adjust styles for smaller screens */
        #area {
            font-size: 10px;
        }
        .logo h6{
            font-size: 10px;
        }
        .detail-item {
            display: block;
            margin-bottom: 10px;
        }
        .detail-item h6 {
            font-size: 10px;
        }
        .detail-item span {
            font-size: 10px;
        }
        .table-container {
            margin-bottom: 0;
        }

    }
</style>
<div class="container-fluid py-4">
@if($showModal)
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
                <h4 class="modal-title w-100">Locked</h4>
            </div>
            <div class="modal-body">
                <p>You need to evaluate all your enrolled subject instructors in order to view your consolidated grades.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('studeval.index') }}"><button type="submit" class="btn btn-danger">Evaluation</button></a>
            </div>
        </div>
    </div>
</div>

<div id="area">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 25px;">Opol, Misamis Oriental</h6>
                    <h6 style="margin-left: 7px;">OFFICE OF THE REGISTRAR</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Student ID Number:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->id_no }}</u></span>
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Student Name:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->stud_lastname }} {{ $info->stud_firstname }} {{ $info->stud_middlename }}</u></span>
                </div>
            </div>
        </div>
    </div>

        @foreach ($groupedSubjects as $yearlevel => $yearlevelSubjects)
            @foreach ($yearlevelSubjects as $semester => $subjects)
                <div class="col-12" style="margin-top: 10px;">
                    <div class="card mb-4" style="text-align: center; padding: 15px;">
                        <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                                <h6>Year Level: {{ $yearlevel }}</h6>
                            </div>
                            <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                                <h6>Semester: {{ $semester }}</h6>
                            </div>
                        </div>
                        <hr>
                        <div class="table-container">
                            <table class="table table-bordered" id="table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Instructor</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Descriptive Title</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Final Grade</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($subjects as $subject)
                                        <tr>
                                            <td>{{ $subject->faculty ?: '-'}}</td>
                                            <td class="text-center">{{ $subject->subject_code }}</td>
                                            <td>{{ $subject->subject }}</td>
                                            <td style="color: {{ (float)$subject->average_grade === 0.0 ? 'red' : ((float)$subject->average_grade < 3.1 ? 'green' : 'red') }}">
                                                @if ($subject->average_grade == 0.0)
                                                    Dropped
                                                @elseif($subject->deploy == 1 && $subject->final !== null)
                                                    {{ number_format($subject->average_grade, 1) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="{{ $subject->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                                                @if($subject->final !== null)
                                                    {{ $subject->passOrFail }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach

</div>
</div>

@endsection

@section('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>


@endsection
