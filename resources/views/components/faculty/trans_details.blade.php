@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/answer.css') }}">

<div class="container-fluid py-4">
    <div class="box">
        <div class="col-12" style="margin-top: 10px;">
            <div class="txt-title" style="text-align: center; font-weight: bold;">Student's Assessment of Faculty Teaching Performance</div>
            <div class="card-header" style="margin-bottom: 20px;">
                <div class="detail-item" style="margin-bottom: -10px;">
                    <h6>Transaction Number:</h6>
                    <span class="text-uppercase" style="font-weight: bold;">{{ $details->transaction_number }}</span>
                </div>
            </div>

            <div class="instruction">
                <p><strong>INSTRUCTIONS: </strong>Please provide honest feedback on your instructor. Please complete this evaluation honestly and thoughtfully. Your feedback will be reviewed to make improvements to our courses and instructors. After completing the evaluation, click the "Submit" button.</p>
                <p>Rate on a scale of 1 to 5 where:</p>
            </div>

            <div class="rating_container">
                <div class="ratings">
                    <h6>1 =</h6>
                    <span>Strongly Disagree</span>
                </div>
                <div class="ratings">
                    <h6>2 =</h6>
                    <span>Disagree</span>
                </div>
                <div class="ratings">
                    <h6>3 =</h6>
                    <span>Neutral</span>
                </div>
                <div class="ratings">
                    <h6>4 =</h6>
                    <span>Agree</span>
                </div>
                <div class="ratings">
                    <h6>5 =</h6>
                    <span>Strongly Agree</span>
                </div>
            </div>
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
                                                                @if ($datas->where('question_id', $question->question_id)->first() && $datas->where('question_id', $question->question_id)->first()->answer == $i) checked @endif disabled>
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
                <div class="comment" style="margin-top: 20px; font-weight: bold; margin-left: -90px;">
                    @if ($comments->where('cl_id', $datas->where('question_id', $question->question_id)->first()->cl_id)->first())
                        <p>Strength Characteristics: {{ $comments->where('cl_id', $datas->where('question_id', $question->question_id)->first()->cl_id)->first()->strength }}</p>
                        <p>Weakness Characteristics: {{ $comments->where('cl_id', $datas->where('question_id', $question->question_id)->first()->cl_id)->first()->weak }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>

@endsection

@section('scripts')

@endsection