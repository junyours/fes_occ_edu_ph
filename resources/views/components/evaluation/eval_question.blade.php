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
<div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#question">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Add Evaluation Questionnaire
    </button>
    <p style="margin-right: 30px; margin-top: 5px;">OR</p>
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#used_question">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Used Evaluation Questionnaire
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success" id="success-alert">
        {{ session('success') }}
    </div>
@endif

<!-- Show error message --> 
@if(session('error'))
    <div class="alert alert-danger" id="error-alert">
        {{ session('error') }}
    </div>
@endif
    

<div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Evaluation Questionnaire</h6>
                <p style="font-size: 13px;">(Note: The GREEN color indicates that it has been deployed, while
                    the BLUE color means it has not been deployed yet.)</p>
            </div>
            @if ($evalquest->isEmpty())
            <div class="text-center">
                <img src="{{ asset('assets/images/nodata.jpg') }}" alt="No Data Image" style="width: 50%; height: 50%"/>
            </div>
            @else
            <div class="row">
                @foreach ($evalquest as $eval)
                <div class="col-md-4">
                    <a href="{{ route('evalquest.index', ['schoolYear' => $eval->school_year, 'semester' => $eval->semester]) }}">
                        <div class="eval_card text-center">
                            <div class="card-icon rounded-circle">
                                @if ($eval->status == 1)
                                <i class="fas fa-folder" style="font-size: 70px; color: green;"></i>
                                @else
                                <i class="fas fa-folder" style="font-size: 70px;"></i>
                                @endif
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


<!-- ADD QUESTION -->
<div class="modal fade" id="question" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Evaluation Questionnaire</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('adds.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="evaluation" class="col-form-label">Evaluation Year:</label>
                        <select class="form-control" name="evaluation" id="evaluation" required>
                        <option value="" disabled selected>Select Evaluation</option>
                        @foreach ($adds as $evaluation)
                            <option value="{{ $evaluation->evaluation_id }}">
                                {{ $evaluation->school_year }} - {{ $evaluation->semester }} Semester
                            </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                    @foreach($questions->groupBy('criteria_id') as $criterionId => $groupedQuestions)
                            <label for="criteria-{{ $criterionId }}" class="col-form-label">{{ $groupedQuestions->first()->criteria->criteria }}</label>
                            @foreach($groupedQuestions as $question)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="questions[]" value="{{ $question->question_id }}" id="question-{{ $question->question_id }}">
                                    <label class="form-check-label" for="question-{{ $question->question_id }}">{{ $question->question }}</label>
                                </div>
                            @endforeach
                        @endforeach
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="select-all-checkbox">
                            <label class="form-check-label" for="select-all-checkbox">Select All</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>



<!-- USED QUESTIONS -->
<div class="modal fade" id="used_question" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Used the past questionnaire</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('storeQuestionnaire') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="evaluation" class="col-form-label">Evaluation Year:</label>
                        <select class="form-control" name="evaluation" id="evaluation" required>
                            <option value="" disabled selected>Select Evaluation</option>
                            @foreach ($adds as $evaluation)
                                <option value="{{ $evaluation->evaluation_id }}">
                                    {{ $evaluation->school_year }} - {{ $evaluation->semester }} Semester
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="school_year" class="col-form-label">Choose Used Questionnaire:</label>
                        <select class="form-control" name="school_year" id="school_year" required>
                            <option value="" disabled selected>Select Used Questionnaire</option>
                            @foreach ($used as $use)
                                <option value="{{ $use->evaluation_id }}">
                                    {{ $use->school_year }} - {{ $use->semester }} Semester
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



@endsection

@section('scripts')
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        // When the "Select All" checkbox is clicked
        $('#select-all-checkbox').change(function () {
            if (this.checked) {
                // Check all checkboxes
                $('input[name="questions[]"]').prop('checked', true);
            } else {
                // Uncheck all checkboxes
                $('input[name="questions[]"]').prop('checked', false);
            }
        });
    });
</script>

<script>

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    
</script>

@endsection