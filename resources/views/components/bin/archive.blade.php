@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">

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
                <h6>Criteria Bin</h6>
                <p style="font-size: 13px;"></p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Criteria</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        @foreach($criterias as $criteria)
                            <tr>
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $criteria->criteria }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $criteria->deleted_at }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-success restore-criteria" data-toggle="modal" data-target="#restoreModal" data-criteria-id="{{ $criteria->criteria_id }}" title="Restore">
                                        <span class="btn-icon-center text-success"></span>
                                        <i class="fa fa-rotate-left color-success"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger delete-criteria" data-toggle="modal" data-target="#delcriteriaModal" data-criteria-id="{{ $criteria->criteria_id }}" title="Delete">
                                        <span class="btn-icon-center text-danger"></span>
                                        <i class="fa fa-trash color-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- QUESTIONNAIRE -->
<div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Questionnaire Bin</h6>
                <p style="font-size: 13px;"></p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="question" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Criteria</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Question</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($questions as $question)
                            <tr>
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $question->criteria->criteria }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $question->question }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $question->deleted_at }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-success restore-question" data-toggle="modal" data-target="#questModal" data-question-id="{{ $question->question_id }}" title="Restore">
                                        <span class="btn-icon-center text-success"></span>
                                        <i class="fa fa-rotate-left color-success"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger delete-question" data-toggle="modal" data-target="#delModal" data-question-id="{{ $question->question_id }}" title="Delete">
                                        <span class="btn-icon-center text-danger"></span>
                                        <i class="fa fa-trash color-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- EVALUATION -->
    <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Evaluation Bin</h6>
                <p style="font-size: 13px;"></p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="evaluation" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">School Year</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Semester</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($evaluations as $evaluation)
                            <tr>
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->school_year }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->semester }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->deleted_at }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-success restore-evaluation" data-toggle="modal" data-target="#evalModal" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Restore">
                                        <span class="btn-icon-center text-success"></span>
                                        <i class="fa fa-rotate-left color-success"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger delete-evaluation" data-toggle="modal" data-target="#deleteEvalModal" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Delete">
                                        <span class="btn-icon-center text-danger"></span>
                                        <i class="fa fa-trash color-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- USERS -->
    <!-- <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>User Bin</h6>
                <p style="font-size: 13px;"></p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="user" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">User Type</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($users as $user)
                            <tr>
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $user->id_number }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $user->user_type }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $user->deleted_at }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-success restore-user" data-toggle="modal" data-target="#userModal" data-user-id="{{ $user->id }}" title="Restore">
                                        <span class="btn-icon-center text-success"></span>
                                        <i class="fa fa-rotate-left color-success"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger delete-user" data-toggle="modal" data-target="#deleteModal" data-user-id="{{ $user->id }}" title="Delete">
                                        <span class="btn-icon-center text-danger"></span>
                                        <i class="fa fa-trash color-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> -->
</div>
</div>
</div>

<!-- RESTORE CRITERIA-->
<div class="modal fade" id="restoreModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Restoring Criteria?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to restore this criteria?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="restoreForm" method="POST">
                            <input type="hidden" name="criteria_id" id="restore-criteria-id">
                            <button type="submit" class="btn btn-success" id="restCat">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>    
                                Restore
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


<!-- RESTORE CRITERIA-->
<div class="modal fade" id="delcriteriaModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Delete Criteria?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to permantly delete this criteria?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="delcriteriaForm" method="POST">
                            <input type="hidden" name="criteria_id" id="delete-criteria-id">
                            <button type="submit" class="btn btn-danger" id="delCat">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


<!-- RESTORE QUESTION-->
<div class="modal fade" id="questModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Restoring Question?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to restore this question?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="questForm" method="POST">
                            <input type="hidden" name="question_id" id="restore-question-id">
                            <button type="submit" class="btn btn-success" id="resQuest">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Restore
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!-- DELETE QUESTION-->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Delete Question?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to permantly delete this question?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="delquestForm" method="POST">
                            <input type="hidden" name="question_id" id="delete-question-id">
                            <button type="submit" class="btn btn-danger" id="delQuest">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


<!-- RESTORE EVALUATION-->
<div class="modal fade" id="evalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Restoring Evaluation?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to restore this evaluation?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="evalForm" method="POST">
                            <input type="hidden" name="evaluation_id" id="restore-evaluation-id">
                            <button type="submit" class="btn btn-success" id="resEval">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Restore
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!-- DELETE EVALUATION-->
<div class="modal fade" id="deleteEvalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Delete Evaluation?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to permantly delete this evaluation?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="deleteEvalForm" method="POST">
                            <input type="hidden" name="evaluation_id" id="delete-evaluation-id">
                            <button type="submit" class="btn btn-danger" id="delEval">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>



<!-- RESTORE User-->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Restoring User?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to restore this user?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="userForm" method="POST">
                            <input type="hidden" name="id" id="restore-user-id">
                            <button type="submit" class="btn btn-success" id="resUser">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Restore
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<!-- DELETE User-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Delete User?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to permantly delete this user?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST">
                            <input type="hidden" name="id" id="delete-user-id">
                            <button type="submit" class="btn btn-danger" id="delUser">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#table').DataTable({
            "language": {
                "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 25%; height: 25%; justify-content: center;'>"
            }
        });
    });

    $(document).ready(function () {
        $('#question').DataTable({
            "language": {
                "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 25%; height: 25%; justify-content: center;'>"
            }
        });
    });

    $(document).ready(function () {
        $('#evaluation').DataTable({
            "language": {
                "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 25%; height: 25%; justify-content: center;'>"
            }
        });
    });

    $(document).ready(function () {
        $('#user').DataTable({
            "language": {
                "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 25%; height: 25%; justify-content: center;'>"
            }
        });
    });

        //CRITERIA
        $(document).on('click', '.restore-criteria', function () {
            const criteriaId = $(this).data('criteria-id');
            $('#restore-criteria-id').val(criteriaId);
        });

        $('#restoreForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const criteriaId = $('#restore-criteria-id').val();

            // Show the loading spinner
            $('#resCat .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gbin/${criteriaId}/restore`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'criteria_id': criteriaId
                },
                success: function (data) {
                    $(".alert-success").show().html("Criteria restore successfully!");
                    $('#resCat .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the criteria.');
                    $('#resCat .spinner-border').hide();
                }
            });
        });


        //CRITERIA
        $(document).on('click', '.delete-criteria', function () {
            const criteriaId = $(this).data('criteria-id');
            $('#delete-criteria-id').val(criteriaId);
        });

        $('#delcriteriaForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const criteriaId = $('#delete-criteria-id').val();

            $('#delCat .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gdelete/${criteriaId}/restore`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'criteria_id': criteriaId
                },
                success: function (data) {
                    $(".alert-success").show().html("Criteria deleted successfully!");
                    $('#delCat .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the criteria.');
                    $('#delCat .spinner-border').hide();
                }
            });
        });


        //QUESTION
        $(document).on('click', '.restore-question', function () {
            const questionId = $(this).data('question-id');
            $('#restore-question-id').val(questionId);
        });

        $('#questForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const questionId = $('#restore-question-id').val();

            $('#resQuest .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gbin/${questionId}/question`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'question_id': questionId
                },
                success: function (data) {
                    $(".alert-success").show().html("Question restore successfully!");
                    $('#resQuest .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the question.');
                    $('#resQuest .spinner-border').hide();
                }
            });
        });

        //QUESTION
        $(document).on('click', '.delete-question', function () {
            const questionId = $(this).data('question-id');
            $('#delete-question-id').val(questionId);
        });

        $('#delquestForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const questionId = $('#delete-question-id').val();

            $('#delQuest .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gdelete/${questionId}/question`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'question_id': questionId
                },
                success: function (data) {
                    $(".alert-success").show().html("Question deleted successfully!");
                    $('#delQuest .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the question.');
                    $('#delQuest .spinner-border').hide();
                }
            });
        });


        //EVALUATION
        $(document).on('click', '.restore-evaluation', function () {
            const evaluationId = $(this).data('evaluation-id');
            $('#restore-evaluation-id').val(evaluationId);
        });

        $('#evalForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const evaluationId = $('#restore-evaluation-id').val();

            $('#resEval .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gbin/${evaluationId}/evaluation`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'evaluation_id': evaluationId
                },
                success: function (data) {
                    $(".alert-success").show().html("Evaluation restore successfully!");
                    $('#resEval .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the evaluation.');
                    $('#resEval .spinner-border').hide();
                }
            });
        });

        //EVALUATION
        $(document).on('click', '.delete-evaluation', function () {
            const evaluationId = $(this).data('evaluation-id');
            $('#delete-evaluation-id').val(evaluationId);
        });

        $('#deleteEvalForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const evaluationId = $('#delete-evaluation-id').val();

            $('#delEval .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gdelete/${evaluationId}/evaluation`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'evaluation_id': evaluationId
                },
                success: function (data) {
                    $(".alert-success").show().html("Evaluation deleted successfully!");
                    $('#delEval .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the evaluation.');
                    $('#delEval .spinner-border').hide();
                }
            });
        });

        //USER
        $(document).on('click', '.restore-user', function () {
            const userId = $(this).data('user-id');
            $('#restore-user-id').val(userId);
        });

        $('#userForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const userId = $('#restore-user-id').val();

            $('#resUser .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gbin/${userId}/user`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'id': userId
                },
                success: function (data) {
                    $(".alert-success").show().html("User restore successfully!");
                    $('#resUser .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the user.');
                    $('#resUser .spinner-border').hide();
                }
            });
        });

        //USER
        $(document).on('click', '.delete-user', function () {
            const userId = $(this).data('user-id');
            $('#delete-user-id').val(userId);
        });

        $('#deleteForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const userId = $('#delete-user-id').val();

            $('#delUser .spinner-border').show();

            $.ajax({
                type: 'POST',
                url: `/gdelete/${userId}/user`,
                data: {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'POST',
                    'id': userId
                },
                success: function (data) {
                    $(".alert-success").show().html("User deleted successfully!");
                    $('#delUser .spinner-border').hide();
                setTimeout(function () {
                    window.location.href = '/gbin';
                }, 1000);
                },
                error: function (xhr, status, error) {
                    $(".alert-error").show().html('An error occurred while restoring the user.');
                    $('#delUser .spinner-border').hide();
                }
            });
        });

</script>

@endsection
