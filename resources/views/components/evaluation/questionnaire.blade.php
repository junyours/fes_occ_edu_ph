@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/quest.css')}}">

<div class="container-fluid py-4">

<div class="d-flex justify-content-end">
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
<button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#question">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Add Question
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
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Questionnaire</h6> 
        </div>
        <div class="card-body px-0 pt-0 pb-2">
        <ul class="list-group">
            @foreach($criterias as $criteria)
                <li class="list-group-item m-1 p-2 border">
                    <div class="criteria-content">
                        <div class="criteria-label">{{ $criteria->criteria }}</div>
                        <div class="number">
                            @for ($i = 5; $i >= 1; $i--)
                                <span>{{ $i }}</span>
                            @endfor
                        </div>
                    </div>
                    <div class="questions">
                        <ul>
                            @foreach($questions as $question)
                                @if($question->criteria_id === $criteria->criteria_id)
                                    <li class="question-item"  data-question-id="{{ $question->question_id }}">
                                        <div class="question-text">{{ $question->question }}</div>
                                        <div class="radio-buttons">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <label>
                                                    <input type="radio" name="rating_{{ $question->question_id }}" value="{{ $i }}">
                                                </label>
                                            @endfor
                                        </div>
                                        <div class="dropdown custom-dropdown">
                                        <div data-toggle="dropdown" style="margin-top: 10px; cursor: pointer;" title="Action">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-black-400"></i>
                                        </div>
                                        <div class="dropdown-menu dropdown-menu-right" style="cursor: pointer;">
                                            <a class="dropdown-item edit-questions"  
                                            data-question-id="{{ $question->question_id }}"
                                            data-question="{{ $question->question }}"
                                            data-toggle="modal" data-target="#editModal">Edit</a>
                                            <a class="dropdown-item archive-question"
                                            data-toggle="modal" 
                                            data-target="#archiveModal"
                                            data-question-id="{{ $question->question_id }}">Archive</a>
                                        </div>
                                    </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </li>
            @endforeach
        </ul>
</div>
    </div>
</div>
</div>

<!-- ADD QUESTION -->
<div class="modal fade" id="question" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Question</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('questions.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="criteria" class="col-form-label">Criteria:</label>
                            <select class="form-control" name="criteria" id="criteria" required>
                            <option value="" disabled selected>Select Criteria</option>
                                @foreach($criterias as $criteria)
                                    <option value="{{ $criteria->criteria_id }}">{{ $criteria->criteria }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="question">Question:</label>
                            <textarea id="question" name="question" style="width: 100%; height: 150%;" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- EDIT QUESTUONNARE MODAL-->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Question</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message will be displayed here -->
                </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="question_id" id="edit-question-id">
                    <div class="mb-3">
                        <label for="edit-question" class="col-form-label">Question:</label>
                        <input type="text" class="form-control" id="edit-question" name="question" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="editBtn">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>    
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Archive Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
            <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message will be displayed here -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Archiving Question?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this question?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="question_id" id="archive-question-id">
                            <button type="submit" class="btn btn-danger" id="archiveBtn">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span> 
                                Archive
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


@endsection

@section('scripts')
<!-- DataTables Script -->
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> -->

<script>

setTimeout(function() {
    $("#success-alert").fadeOut("slow");
}, 1000);

setTimeout(function() {
    $("#error-alert").fadeOut("slow");
}, 1000);


$(document).on('click', '.edit-questions', function () {
    const questionId = $(this).data('question-id');
    const questionText = $(this).closest('.question-item').find('.question-text').text();

    $('#edit-question-id').val(questionId);
    $('#edit-question').val(questionText);

    // Show the edit modal
    $('#editModal').modal('show');
});

// Handle form submission for updating the question
$('#editForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const questionId = $('#edit-question-id').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/questionnaire/${questionId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Handle success response
            console.log(response);

            // var updateQuestion = $('#edit-question').val();
            // $('.question-item[data-question-id="' + questionId + '"] .question-text').text(updateQuestion);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Question updated successfully!");

            $('#editModal').modal('hide');

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/question'; 
            }, 1000);

        },
        error: function (error) {
            // Handle error response
            $('#editBtn .spinner-border').hide();
            $(".alert-success").show().html("Question updated successfully!");
            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/question'; 
            }, 1000);
        }
    });
});


//Archive Question Modal
$(document).on('click', '.archive-question', function () {
        const questionId = $(this).data('question-id');
        $('#archive-question-id').val(questionId);
    });

    // Handle form submission for archiving the question
    $('#archiveForm').submit(function (event) {
        event.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const questionId = $('#archive-question-id').val();

        // Show the loading spinner
        $('#archiveBtn .spinner-border').show();

        $.ajax({
            url: `/questions/${questionId}/archive`,
            method: 'GET',
            data: formData,
            success: function (response) {
                //console.log(response);
                $('#archiveBtn .spinner-border').hide();
                $(".alert-success").show().html("Question archive successfully!");

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/question';
                }, 1000);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Handle error
                console.error('AJAX error:', textStatus, errorThrown);
                $('#archiveBtn .spinner-border').hide();
                $(".alert-danger").show().html("An error occurred!");
            }
        });
    });
    
</script>

@endsection