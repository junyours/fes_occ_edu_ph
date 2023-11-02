@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#curriculum">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Add Section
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

<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Section Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-hover" id="table" style="width: 100%">
        <thead>
            <tr>
                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Section</th>
                <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Year Level</th>
                <!-- <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student</th> -->
                <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($curriculums as $curriculum)
            <tr data-department-id="{{ $curriculum->cl_id }}">
                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>{{ $curriculum->section }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>{{ $curriculum->course->course_name }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>{{ $curriculum->yearlevel->year_level }}</td>
                <!-- <td class='text-center text-secondary text-s font-weight-bold'>
                    <a type="button" class="btn btn-sm btn-rounded btn-outline-info" data-toggle="modal" data-target="#list">List</a>
                </td> -->
                <td class='text-center text-secondary text-s font-weight-bold'>
                <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-curriculum"
                        data-toggle="modal"
                        data-target="#editModal"
                        data-curriculum-id="{{ $curriculum->cl_id }}"
                        data-section="{{ $curriculum->section }}"
                        data-course-id="{{ $curriculum->course_id }}"
                        data-yl-id="{{ $curriculum->yl_id }}">
                <span class="btn-icon-center text-warning"></span>
                <i class="fa fa-pen color-danger"></i>
                </button>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-curriculum" 
                            data-toggle="modal" 
                            data-target="#archiveModal"
                            data-curriculum-id="{{ $curriculum->cl_id }}">
                    <span class="btn-icon-center text-danger"></span>
                    <i class="fa fa-archive color-danger"></i>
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

<!-- ADD SECTION -->
    <div class="modal fade" id="curriculum" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Section</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('curriculums.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="section" class="col-form-label">Section:</label>
                            <input type="text" class="form-control" id="section" name="section">
                        </div>
                        <div class="mb-3">
                            <label for="course_name" class="col-form-label">Course:</label>
                            <select class="form-control" name="course_name" id="course_name">
                                <option value="" disabled selected>Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->course_id }}">{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="year_level" class="col-form-label">Year Level:</label>
                            <select class="form-control" name="year_level" id="year_level">
                                <option value="" disabled selected>Select Year Level</option>
                                @foreach($years as $year)
                                    <option value="{{ $year->yl_id }}">{{ $year->year_level }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="students" class="col-form-label">Select Students:</label>
                            @foreach($students as $student)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="selected_students[]" value="{{ $student->student_id }}">
                                    <label class="form-check-label" for="student-{{ $student->student_id }}">
                                        {{ $student->stud_firstname }} {{ $student->stud_lastname }}
                                    </label>
                                </div>
                            @endforeach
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



<!-- LIST OF STUDENT -->
<div class="modal fade" id="list" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">List of Students</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
            <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name:</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($students as $student)
                        <tr>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                            <td class='text-center text-secondary text-s font-weight-bold'>
                                {{ $student->stud_firstname }} {{ $student->stud_lastname }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- EDIT DEPARTMENT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Curriculum</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none;">
                    <!-- Error message will be displayed here -->
                </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="cl_id" id="edit-curriculum-id">
                    <div class="mb-3">
                        <label for="edit-section" class="col-form-label">Section:</label>
                        <input type="text" class="form-control" id="edit-section" name="section" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-course" class="col-form-label">Course:</label>
                        <select class="form-control" id="edit-course" name="course">
                            <option value="" disabled selected>Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->course_id }}">{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-year" class="col-form-label">Year Level:</label>
                        <select class="form-control" id="edit-year" name="year">
                            <option value="" disabled selected>Select School Year</option>
                            @foreach($years as $year)
                                <option value="{{ $year->yl_id }}">{{ $year->year_level }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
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
            <div class="alert alert-success" style="display: none;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none;">
                    <!-- Error message will be displayed here -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Archiving Curriculum?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this department?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="cl_id" id="archive-curriculum-id">
                            <button type="submit" class="btn btn-danger">Archive</button>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    $(document).ready(function () {
        $('#table').DataTable();

    // Handle Edit Curriculum Modal
    $(document).on('click', '.edit-curriculum', function () {

        const curriculumId = $(this).data('curriculum-id');
        const section = $(this).data('section');
        const courseId = $(this).data('course-id');
        const ylId = $(this).data('yl-id');

        // Set values in the edit modal
        $('#edit-curriculum-id').val(curriculumId);
        $('#edit-section').val(section);
        $('#edit-course').val(courseId);
        $('#edit-year').val(ylId);

        // Show the edit modal
        $('#editModal').modal('show');
    });

    // Handle form submission for updating the curriculum
    $('#editForm').submit(function (event) {
        event.preventDefault();
        // console.log("Edit form submitted!");
        const form = $(this);
        const formData = form.serialize();
        const curriculumId = $('#edit-curriculum-id').val();

        $.ajax({
            url: `/curriculum/${curriculumId}`,
            method: 'PUT',
            data: formData,
            success: function (response) {
                //console.log(response);
                // Update the table row with the updated data
                const section = $('#edit-section').val();
                const courseId = $('#edit-course').val();
                const ylId = $('#edit-year').val();

                $(`tr[data-curriculum-id="${curriculumId}"] td:nth-child(2)`).text(section);
                $(`tr[data-curriculum-id="${curriculumId}"] td:nth-child(3)`).text(courseId);
                $(`tr[data-curriculum-id="${curriculumId}"] td:nth-child(4)`).text(ylId);

                $(".alert-success").show().html("Section updated successfully!");

                // Clear the form inputs after successful update
                $('#editForm')[0].reset();


                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/curriculum';
                }, 1000);

            },
            error: function (error) {
                $(".alert-danger").show().html("An error occurred!");
            }
        });
    });

    //Archive Curriculum Modal
    $(document).on('click', '.archive-curriculum', function () {
        const curriculumId = $(this).data('curriculum-id');
        $('#archive-curriculum-id').val(curriculumId);
        $('#archiveModal').modal('show');
    });

    // Handle form submission for archiving the curriculum
    $('#archiveForm').submit(function (event) {
        event.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const curriculumId = $('#archive-curriculum-id').val();

        $.ajax({
            url: `/curriculum/${curriculumId}/archive`,
            method: 'GET',
            data: formData,
            success: function (response) {
                //console.log(response);
                $(".alert-success").show().html("Section archive successfully!");
                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/curriculum';
                }, 1000);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                // Handle error
                console.error('AJAX error:', textStatus, errorThrown);
                $(".alert-danger").show().html("An error occurred!");
            }
        });
    });

});
</script>

@endsection