@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-end">
    <button class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#course" >
    <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
     Add Course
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
            <h6>Course Details</h6>
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-hover" id="table">
                    <thead>
                        <tr>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course Name</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Description</th>
                        <!-- <th class="text-center" scope="col">Department</th> -->
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                        <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $course->course_name }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $course->course_description }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-course"
                        data-toggle="modal"
                        data-target="#editCourseModal"
                        data-course-id="{{ $course->course_id }}"
                        data-course-name="{{ $course->course_name }}"
                        data-description="{{ $course->course_description }}"
                        data-department-id="{{ $course->department_id }}">
                        <span class="btn-icon-center text-warning"></span>
                        <i class="fa fa-pen color-danger"></i>
                        </button>

                        <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-course" 
                            data-toggle="modal" 
                            data-target="#archiveModal"
                            data-course-id="{{ $course->course_id }}">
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



<!-- Add Course Modal -->
<div class="modal fade" id="course" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Course</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">x</button>
            </div>
            <div class="modal-body">
                <form id="addCourseForm" action="{{ route('courses.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="course" class="col-form-label">Course Name:</label>
                        <input type="text" class="form-control" id="course-id" name="course">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="col-form-label">Description:</label>
                        <input type="text" class="form-control" id="c-description" name="c-description">
                    </div>

                    <div class="mb-3">
                        <label for="department" class="col-form-label">Department:</label>
                        <select class="form-control" id="c-depart" name="c-depart">
                            <option value="" disabled selected>Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->department_id }}">{{ $department->department_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" name="submit" class="btn btn-primary" onclick="submitForm()">Submit</button>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<!-- Edit Course Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Course</h5>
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
                    <input type="hidden" name="course_id" id="edit-course-id">
                    <div class="mb-3">
                        <label for="edit-course" class="col-form-label">Course Name:</label>
                        <input type="text" class="form-control" id="edit-course" name="course" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-c-description" class="col-form-label">Description:</label>
                        <input type="text" class="form-control" id="edit-c-description" name="c-description">
                    </div>
                    <div class="mb-3">
                        <label for="edit-c-depart" class="col-form-label">Department:</label>
                        <select class="form-control" id="edit-c-depart" name="c-depart">
                            <option value="" disabled selected>Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->department_id }}">{{ $department->department_name }}</option>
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
                        <h4 class="modal-title w-100">Archiving Course?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this course?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="course_id" id="archive-course-id">
                            <button type="submit" class="btn btn-danger">Archive</button>
                        </form>
                    </div>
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

<script>

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    $(document).ready(function () {
        $('#table').DataTable();

        // Handle Edit Department Modal
        $(document).on('click', '.edit-course', function () {

            const courseId = $(this).data('course-id');
            const courseName = $(this).data('course-name');
            const description = $(this).data('description');
            const departmentId = $(this).data('department-id');

            // Set values in the edit modal
            $('#edit-course-id').val(courseId);
            $('#edit-course').val(courseName);
            $('#edit-c-description').val(description);
            $('#edit-c-depart').val(departmentId);

            // Show the edit modal
            $('#editModal').modal('show');
        });

        // Handle form submission for updating the course
        $('#editForm').submit(function (event) {
            event.preventDefault();

            const form = $(this);
            const formData = form.serialize();
            const courseId = $('#edit-course-id').val();
            const selectedDepartmentId = $('#edit-c-depart').val(); // Get the selected course value

            $.ajax({
                url: `/course/${courseId}`,
                method: 'PUT',
                data: formData,
                success: function (response) {
                    // Update the table row with the updated data
                    const courseName = $('#edit-course').val();
                    const description = $('#edit-c-description').val();

                    $(`tr[data-course-id="${courseId}"] td:nth-child(2)`).text(courseName);
                    $(`tr[data-course-id="${courseId}"] td:nth-child(3)`).text(description);
                    $(`tr[data-course-id="${courseId}"] td:nth-child(4)`).text(selectedDepartmentId); // Update the course value in the modal

                    $(".alert-success").show().html("Course added successfully!");

                    // Clear the form inputs after successful update
                    $('#editForm')[0].reset();

                    setTimeout(function () {
                        // Redirect to the actual page
                        window.location.href = '/course';
                    }, 1000);

                },
                error: function (error) {
                    $(".alert-danger").show().html("An error occurred!");
                }
            });
        });

        //Archive Course Modal
        $(document).on('click', '.archive-course', function () {
            const courseId = $(this).data('course-id');
            $('#archive-course-id').val(courseId);
            $('#archiveModal').modal('show');
        });

        // Handle form submission for archiving the course
        $('#archiveForm').submit(function (event) {
            event.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const courseId = $('#archive-course-id').val();
            // console.log('sucess');

            $.ajax({
                url: `/course/${courseId}/archive`,
                method: 'GET',
                data: formData,
                success: function (response) {
                    console.log(response);
                    $(".alert-success").show().html("Course archive successfully!");
                    setTimeout(function () {
                        // Redirect to the actual page
                        window.location.href = '/course';
                    }, 1000);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $(".alert-danger").show().html("An error occurred!");
                console.error('AJAX error:', textStatus, errorThrown);
    }
            });
        });

    });

    // Function to handle the form submission
    function submitForm() {
        // Get the form element by its ID
        var form = document.getElementById('addCourseForm');

        // Submit the form
        form.submit();
    }
</script>

@endsection

