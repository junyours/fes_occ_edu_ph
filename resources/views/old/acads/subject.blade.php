@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/subject.css')}}">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<!-- ... Your existing code ... -->

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4" style="background-color: #F5F5F5; padding: 10px;">
        <h1 class="h5 mb-0 text-gray-800">Subject Details</h1>
    </div>

    <div class="d-flex justify-content-end">
        <button class="btn btn-sm btn-rounded btn-primary" style="margin-top: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#student">
            <i class="fa fa-plus"></i>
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

    <div class="col-md-12" style="margin-top: 20px;">
    <div class="card">
        <div class="card-header" style="background-color: skyblue;">
            <h4 class="card-title"></h4>
        </div>
        <div class="card-body">
            <!-- Nav tabs -->
            <div class="default-tab">
                <ul class="nav nav-tabs" role="tablist">
                    @foreach($courses as $course)
                        <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#course_{{ $course->course_id }}" role="tab">{{ $course->course_name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="tab-content" id="courseTabsContent">
                @foreach($courses as $course)
                    <div class="tab-pane fade" id="course_{{ $course->course_id }}" role="tabpanel">
                        @foreach($semesters as $semester)
                            <div class="d-sm-flex align-items-center justify-content-between mb-4" style="padding: 10px; margin-top: 10px;">
                                <h1 class="h5 mb-0 text-gray-800" style="font-size: 25px;">{{ $semester->semester }} Semester</h1>
                            </div>

                            <hr>

                            @foreach($years as $year)
                                <div class="card mb-4" style="padding: 15px;">
                                    <div class="card-header pb-0" style="margin-bottom: 20px;">
                                        <h6>{{ $year->year_level }} Year Level</h6>
                                    </div>
                                    <div class="card-body px-0 pt-0 pb-2">
                                        <div class="table-responsive p-0">
                                            <table class="table table-hover" id="table">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" scope="col">Subject Code</th>
                                                        <th class="text-center" scope="col">Subject Name</th>
                                                        <th class="text-center" scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                    @foreach($subjects as $subject)
                                                        @if($subject->course_id == $course->course_id && $subject->sem_id == $semester->sem_id && $subject->yl_id == $year->yl_id)
                                                            <tr>
                                                                <td>{{ $subject->subject_code }}</td>
                                                                <td>{{ $subject->subject_name }}</td>
                                                                <td>
                                                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-subject"
                                                                        data-toggle="modal"
                                                                        data-target="#editModal"
                                                                        data-subject-id="{{ $subject->subject_id }}"
                                                                        data-subject-code="{{ $subject->subject_code }}"
                                                                        data-subject-name="{{ $subject->subject_name }}"
                                                                        data-course-id="{{ $subject->course_id }}"
                                                                        data-year-id="{{ $subject->yl_id }}"
                                                                        data-semester-id="{{ $subject->sem_id }}">
                                                                        <span class="btn-icon-center text-warning"></span>
                                                                        <i class="fa fa-pen color-danger"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-subject" 
                                                                        data-toggle="modal" 
                                                                        data-target="#archiveModal"
                                                                        data-subject-id="{{ $subject->subject_id }}">
                                                                        <span class="btn-icon-center text-danger"></span>
                                                                        <i class="fa fa-archive color-danger"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>


<!-- ADD -->
    <div class="modal fade" id="student" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Subject</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('subject.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="subject_code" class="col-form-label">Subject Code:</label>
                            <input type="text" class="form-control" id="subject_code" name="subject_code" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject_name" class="col-form-label">Select or Input Subject:</label>
                            <input type="text" class="form-control" name="subject_name" id="subject_name" placeholder="Input subject here...">
                            <select class="form-control" name="subject_name" id="subject_name" style="margin-top: 10px;">
                                <option value="" disabled selected>Select Subject</option>
                                @foreach(array_unique($subjectNames) as $subjectName)
                                    <option value="{{ $subjectName }}">{{ $subjectName }}</option>
                                @endforeach
                            </select>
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
                            <label for="semester" class="col-form-label">Semester:</label>
                                <select class="form-control" name="semester" id="semester">
                                <option value="" disabled selected>Select Semester</option>
                                    @foreach($semesters as $semester)
                                        <option value="{{ $semester->sem_id }}">{{ $semester->semester }}</option>
                                    @endforeach
                                </select>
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
</div>


<!-- Edit Subject Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Subject</h5>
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
                    <input type="hidden" name="subject_id" id="edit-subject-id">
                    <div class="mb-3">
                        <label for="edit-subject-code" class="col-form-label">Subject Code:</label>
                        <input type="text" class="form-control" id="edit-subject-code" name="subject_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-subject" class="col-form-label">Subject Name:</label>
                        <input type="text" class="form-control" id="edit-subject" name="subject_name" required>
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

                    <div class="mb-3">
                        <label for="edit-sem" class="col-form-label">Semester:</label>
                        <select class="form-control" id="edit-sem" name="sem">
                            <option value="" disabled selected>Select Semester</option>
                            @foreach($semesters as $semester)
                                <option value="{{ $semester->sem_id }}">{{ $semester->semester }}</option>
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
                        <h4 class="modal-title w-100">Archiving Subject?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this subject?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="subject_id" id="archive-subject-id">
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

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    // Set a timeout to hide the error message after 1 second (1000 milliseconds)
    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);


    $(document).ready(function () {
        // Activate the first tab by default
        $(".nav-link:first").tab('show');

        // Handle tab click events
        $(".nav-link").click(function () {
            var targetTab = $(this).attr("href");
            $(".tab-content .tab-pane").removeClass("show active");
            $(targetTab).addClass("show active");
        });
    });

        // Handle Edit Subject Modal
        $(document).on('click', '.edit-subject', function () {

        const subjectId = $(this).data('subject-id');
        const subjectCode = $(this).data('subject-code');
        const subjectName = $(this).data('subject-name');
        const courseId = $(this).data('course-id');
        const yearId = $(this).data('year-id');
        const semesterId = $(this).data('semester-id');

        // Set values in the edit modal
        $('#edit-subject-id').val(subjectId);
        $('#edit-subject-code').val(subjectCode);
        $('#edit-subject').val(subjectName);
        $('#edit-course').val(courseId);
        $('#edit-year').val(yearId);
        $('#edit-sem').val(semesterId);

        // Show the edit modal
        $('#editModal').modal('show');
        });

        // Handle form submission for updating the course
        $('#editForm').submit(function (event) {
        event.preventDefault();
        // console.log('success');

        const form = $(this);
        const formData = form.serialize();
        const subjectId = $('#edit-subject-id').val();
        const selectedCourseId = $('#edit-course').val();
        const selectedYearId = $('#edit-year').val();
        const selectedSemesterId = $('#edit-sem').val(); // Get the selected semester value

        $.ajax({
            url: `/subject/${subjectId}`, // Use the defined subjectId variable here
            method: 'PUT',
            data: formData,
            success: function (response) {
                // Update the table row with the updated data
                const subjectCode = $('#edit-subject-code').val();
                const subjectName = $('#edit-subject').val();

                $(`tr[data-subject-id="${subjectId}"] td:nth-child(2)`).text(subjectCode);
                $(`tr[data-subject-id="${subjectId}"] td:nth-child(3)`).text(subjectName);
                $(`tr[data-subject-id="${subjectId}"] td:nth-child(4)`).text(selectedCourseId);
                $(`tr[data-subject-id="${subjectId}"] td:nth-child(5)`).text(selectedYearId);
                $(`tr[data-subject-id="${subjectId}"] td:nth-child(6)`).text(selectedSemesterId); // Update the subject value in the modal

                $(".alert-success").show().html("Subject updated successfully!");

                // Clear the form inputs after successful update (optional)
                $('#editForm')[0].reset();

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/subject';
                }, 1000);

            },
            error: function (error) {
                // Handle the error if necessary
                $(".alert-danger").show().html("An error occurred!");
            }
        });
        });

        // Handle Archive Subject Modal
        $(document).on('click', '.archive-subject', function () {
            const subjectId = $(this).data('subject-id');
            $('#archive-subject-id').val(subjectId);
            $('#archiveModal').modal('show');
        });

        // Handle form submission for archiving the subject
        $('#archiveForm').submit(function (event) {
            event.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const subjectId = $('#archive-subject-id').val();
            // console.log('sucess');

            $.ajax({
                url: `/subject/${subjectId}/archive`,
                method: 'GET',
                data: formData,
                success: function (response) {
                    // console.log(response);
                    $(".alert-success").show().html("Subject archive successfully!");
                    setTimeout(function () {
                        // Redirect to the actual page
                        window.location.href = '/subject';
                    }, 1000);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                // Handle error
                console.error('AJAX error:', textStatus, errorThrown);
                $(".alert-danger").show().html("An error occurred!");
    }
            });
        });

</script>

@endsection
