@extends('student_dash.stud_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link href="{{ asset('assets/css/card.css') }}" rel="stylesheet">

<!-- row -->
<div class="container-fluid">
    <div class="row">
        @foreach ($evaluations as $evaluation)
            @if ($evaluation->status == 1)
                <div class="col-lg-12">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h4 class="card-title">Academic School Year:
                                @if ($evaluation->school_year)
                                    {{ $evaluation->school_year }}
                                @else
                                    No evaluation in this school year
                                @endif
                            </h4>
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
                                    @php
                                        $users = Auth::user()->id_number;

                                        $completedStudents = DB::table('class_list')
                                            ->select('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
                                            ->join('evaluation', 'class_list.evaluation_id', '=', 'evaluation.evaluation_id')
                                            ->selectRaw('COUNT(class_list.subject) as total_subjects')
                                            ->leftJoin('answers', function ($join) {
                                                $join->on('class_list.cl_id', '=', 'answers.cl_id');
                                            })
                                            ->selectRaw('COUNT(answers.question_id) as answered_subjects')
                                            ->where('evaluation.status', 1)
                                            ->where('class_list.id_no', $users)
                                            ->groupBy('class_list.id_no', 'class_list.stud_firstname', 'class_list.stud_lastname', 'class_list.stud_middlename')
                                            ->havingRaw('total_subjects = answered_subjects')
                                            ->get();

                                        $totalSubmitted = $completedStudents->count();
                                        $isEvaluationCompleted = $totalSubmitted > 0 && $totalSubmitted == $completedStudents->count();
                                    @endphp
                                    @if ($isEvaluationCompleted)
                                        <span class="text-success small pt-1 fw-bold">You're done evaluating your subject instructor. See you in the next Evaluation!</span>
                                    @else
                                        <a href="{{ route('studeval.index') }}"><span
                                                class="text-success small pt-1 fw-bold">Start Now</span></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div><!-- End Card -->
                    <div class="cartoon-character">
                        <img src="{{ asset('assets1/img/on.png') }}" alt="Active">
                    </div>
                </div>
            @endif
        @endforeach

        @if ($evaluations->where('status', 1)->isEmpty())
            <!-- Display a card with a message when there is no active evaluation -->
            <div class="col-xxl-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">No Evaluation</h5>
                        <p class="card-text">There is no active evaluation available at the moment.</p>
                    </div>
                </div><!-- End Card -->
                <div class="cartoon-character">
                    <img src="{{ asset('assets1/img/off.png') }}" alt="Off">
                </div>
            </div>
        @endif
    </div>
</div>
<!-- /# column -->
</div>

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
                <a href="{{ route('profile.index') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@endsection
