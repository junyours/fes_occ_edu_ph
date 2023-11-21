@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/eval_quest.css') }}">

<div class="container-fluid py-4">

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px;">
                <h6>Evaluation Questionnaire</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                @php
                $previousCriteria = null;
                @endphp

                <ul class="list-group">
                    @foreach($evalquest as $quest)
                        @if ($quest->criteria != $previousCriteria)
                            {{-- Display criterion only when it changes --}}
                            @if ($previousCriteria !== null)
                                </ul>
                            </div>
                            @endif
                            <li class="list-group-item m-1 p-2 border">
                                <div class="criteria-content">
                                    <div class="criteria-label">{{ $quest->criteria }}</div>
                                    <div class="number">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <span>{{ $i }}</span>
                                        @endfor
                                    </div>
                                </div>
                                <div class="questions">
                                    <ul>
                        @endif

                        {{-- Display question for the current criterion --}}
                        <li class="question-item" data-question-id="{{ $quest->question_id }}">
                            <div class="question-text">{{ $quest->question }}</div>
                            <div class="radio-buttons">
                                @for ($i = 5; $i >= 1; $i--)
                                    <label>
                                        <input type="radio" name="rating_{{ $quest->question_id }}" value="{{ $i }}">
                                    </label>
                                @endfor
                            </div>
                        </li>

                        @php
                        $previousCriteria = $quest->criteria;
                        @endphp
                    @endforeach
                </ul>
                </div>
            </li>
        </ul>
    </div>
</div>
</div>
</div>
</div>

@endsection
