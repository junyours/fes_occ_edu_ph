@extends('student_dash.stud_home')

@section('content')

<link rel="stylesheet" href="{{ asset('assets1/css/answer.css') }}">

<div class="container-fluid py-4">

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="txt-title" style="text-align: center; font-weight: bold;">Student's Assessment of Faculty Teaching Performance
            <h6>SY: {{ $school_year }} - {{ $semester }} Semester</h6></div>
            <div class="card-header" style="margin-bottom: 20px;">
                <div class="detail-item">
                    <h6>Name:</h6>
                    <span> {{ $faculty }}</span>
                </div>
                <div class="detail-item">
                    <h6>Subject:</h6>
                    <span> {{ $sub }}</span>
                </div>
            </div>

            <div class="instruction">
                <p><strong>INSTRUCTIONS: </strong>Please provide honest feedback on your instructor. Please complete this evaluation honestly and thoughtfully. Your feedback will be reviewed to make improvements to our courses and instructors. After completing the evaluation, click the "Submit" button.</p>
                <p>Rate on a scale of 1 to 5 where:</p>
            </div>

            <div class="rating_container">
                <div class="ratings">
                    <h6>5 =</h6>
                    <span>Strongly Agree</span>
                </div>
                <div class="ratings">
                    <h6>4 =</h6>
                    <span>Agree</span>
                </div>
                <div class="ratings">
                    <h6>3 =</h6>
                    <span>Neutral</span>
                </div>
                <div class="ratings">
                    <h6>2 =</h6>
                    <span>Disagree</span>
                </div>
                <div class="ratings">
                    <h6>1 =</h6>
                    <span>Strongly Disagree</span>
                </div>
            </div>

            <form action="" method="POST">
                <div class="card-body px-0 pt-0 pb-2">
                    @foreach ($datas as $eval)
                        @if ($loop->first || $eval->criteria != $datas[$loop->index - 1]->criteria)
                            <ul class="list-group">
                                <li class="list-group-item m-1 p-2 border">
                                    <div class="criteria-content">
                                        <div class="criteria-label">{{ $eval->criteria }}</div>
                                        <div class="number">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <span>{{ $i }}</span>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="questions">
                                        <ul>
                                            @foreach ($datas as $question)
                                                @if ($question->criteria == $eval->criteria)
                                                    <li class="question-item">
                                                        <div class="question-text">{{ $loop->iteration }}. {{ $question->question }}</div>
                                                        <div class="radio-buttons">
                                                            @for ($i = 5; $i >= 1; $i--)
                                                                <label>
                                                                    <input type="radio" name="ratings[{{ $question->question_id }}]" value="{{ $i }}"
                                                                    @if ($studentAnswers->where('question_id', $question->question_id)->first() && $studentAnswers->where('question_id', $question->question_id)->first()->answer == $i) checked @endif disabled>
                                                                </label>
                                                            @endfor
                                                        </div>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        @endif
                    @endforeach
                    <div class="comment" style="margin-top: 20px; font-weight: bold; margin-left: -50px;">
                        @if ($comments->where('cl_id', $studentAnswers->where('question_id', $question->question_id)->first()->cl_id)->first())
                            <p>Strength Characteristics: {{ $comments->where('cl_id', $studentAnswers->where('question_id', $question->question_id)->first()->cl_id)->first()->strength }}</p>
                            <p>Weakness Characteristics: {{ $comments->where('cl_id', $studentAnswers->where('question_id', $question->question_id)->first()->cl_id)->first()->weak }}</p>
                        @endif
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection



@section('scripts')
<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>
<!-- DataTables Script -->
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

@endsection
