@extends('student_dash.stud_home')

@section('content')

<link rel="stylesheet" href="{{ asset('assets1/css/questionnaire.css') }}">

<div class="container-fluid py-4">

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="txt-title" style="text-align: center; font-weight: bold;">Student's Assessment of Faculty Teaching Performance</div>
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
                                            @for ($i = 1; $i <= 5; $i++)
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
                                                            @for ($i = 1; $i <= 5; $i++)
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
                    <div class="comment-section">
                        <h6>Leave some comment here. (NOTE: As much as possible used English)</h6>
                        <textarea name="comment" id="comment" cols="125" rows="2" placeholder="Input weak and strong characteristics..." required></textarea>
                    </div>
                </div>
                <div class="d-flex justify-content-end" style="margin-top: 20px;">
                    <button type="submit" class="btn btn-sm btn-rounded btn-outline-primary" style="width: 150px;">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection



@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/stichoza/google-translate-php/translate.js"></script>

@endsection
