@extends('student_dash.stud_home')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="{{ asset('assets1/css/questionnaire.css') }}">


<div class="container-fluid py-4">

@if(session('success'))
    <div class="alert alert-success" id="success-alert">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" id="error-alert">
        {{ session('error') }}
    </div>
@endif

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="txt-title" style="text-align: center; font-weight: bold; font-size: 20px;">Student's Assessment of Faculty Teaching Performance
            <h6>SY: {{ $del->school_year }} - {{ $del->semester }} Semester</h6></div>
            <div class="card-header" style="margin-bottom: 20px; margin-top: 10px;">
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

            <form action="{{ route('submit_evaluation') }}" method="POST">
                @csrf
                <input type="hidden" name="cl_id" value="{{ request('classList') }}">
                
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
                                                                    <input type="radio" name="ratings[{{ $question->question_id }}]" value="{{ $i }}" required>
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
                    <h6>Leave some comment here. (NOTE: As much as possible use English)</h6>
                    <div class="comment-section d-flex justify-content-space-between">
                        <textarea name="strength" id="comment-strength" cols="70" rows="2" style="margin-right: 10px;" placeholder="Input Strength Characteristics..." required></textarea>
                        <textarea name="weak" id="comment-weak" cols="70" rows="2" placeholder="Input Weakness Characteristics..." required></textarea>
                        <!-- <p style="margin-left: -0px;">Translation: <strong id="translated-comment"></strong></p> -->
                    </div>
                </div>
                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-md btn-rounded btn-outline-primary" style="width: 150px;">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/stichoza/google-translate-php/translate.js"></script>
<script src="{{ asset('js/translate.js') }}"></script> -->

<script>
    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 3000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 3000);
</script>

<!-- <script>
    $(document).ready(function() {
        var delayTimer;

        $('#comment-strength').on('input', function() {
            clearTimeout(delayTimer);

            delayTimer = setTimeout(function() {
                // Get the comment from the textarea
                var comment = $('#comment-strength').val();

                $.ajax({
                    type: 'POST',
                    url: '/translate-comment',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'comment': comment
                    },
                    success: function(response) {
                        // Update the textarea with the translated comment on success
                        $('#comment-strength').val(response.translated_comment);
                    },
                    error: function(error) {
                        console.error('Error translating comment:', error);
                    }
                });
            }, 1000);
        });
    });

    $(document).ready(function() {
        var delayTimer;

        $('#comment-weak').on('input', function() {
            // Clear the previous timer
            clearTimeout(delayTimer);

            delayTimer = setTimeout(function() {
                // Get the comment from the textarea
                var comment = $('#comment-weak').val();

                $.ajax({
                    type: 'POST',
                    url: '/translate-comment',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'comment': comment
                    },
                    success: function(response) {
                        // Update the textarea with the translated comment on success
                        $('#comment-weak').val(response.translated_comment);
                    },
                    error: function(error) {
                        console.error('Error translating comment:', error);
                    }
                });
            }, 1000);
        });
    });
</script> -->


@endsection
