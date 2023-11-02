@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{asset('assets/css/restriction.css')}}">

<div class="container-fluid py-4">

<div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#restriction">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Assigning Evaluation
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
        <div class="card-header pb-0" style="margin-bottom: 10px;">
            <h6>Assigned Details</h6> 
</div>
<div class="card-body px-0 pt-0 pb-2">
<div class="table-responsive p-0">

<table class="table table-hover" id="table" style="width: 100%">
    <thead>
        <tr>
            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Instructor Name:</th>
            <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            $facultyname = $restrictions->unique('faculty.faculty_id'); 
        @endphp

        @foreach($facultyname as $faculty)
        <tr data-department-id="{{ $faculty->faculty_id }}">
            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
            <td class='text-center text-secondary text-s font-weight-bold'>{{ $faculty->faculty->fac_firstname }} {{ $faculty->faculty->fac_middlename }} {{ $faculty->faculty->fac_lastname }}</td>
            <td class='text-center text-secondary text-s font-weight-bold'>
                <a type="button" href="{{ route('faculties.subject', ['faculty_id' => $faculty->faculty_id]) }}" class="btn btn-sm btn-rounded btn-outline-info view-instructor" title="View">
                    <span class="btn-icon-center text-info"></span>
                    <i class="fa fa-eye color-info"></i>
                </a>
                <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-restriction"
                    data-toggle="modal"
                    data-target="#editModal"
                    title="Edit">
                    <span class="btn-icon-center text-warning"></span>
                    <i class="fa fa-pen color-danger"></i>
                </button>
                <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-restriction" 
                    data-toggle="modal" 
                    data-target="#archiveModal"
                    title="Archive">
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
</div>
</div>


<!-- ADD REESTRICTION -->
<div class="modal fade" id="restriction" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Restriction</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none;">
                    <!-- Error message will be displayed here -->
                </div>
            <div class="modal-body">
                <form action="" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="evaluation" class="col-form-label">Evaluation:</label>
                        <select class="form-control" name="evaluation" id="evaluation">
                            <option value="" disabled selected>Select Evaluation</option>
                            @foreach($activeEvaluations as $evaluation)
                                <option value="{{ $evaluation->school_year }}">{{ $evaluation->school_year }} - {{ $evaluation->semester->semester }} semester</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="curriculum" class="col-form-label">Section:</label>
                        <select class="form-control" name="curriculum" id="curriculum">
                            <option value="" disabled selected>Select Section</option>
                            @foreach($curriculums as $curriculum)
                                <option value="{{ $curriculum->cl_id }}">{{ $curriculum->course->course_name }} - {{ $curriculum->yearlevel->year_level }} {{ $curriculum->section }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="student" class="col-form-label">Students:</label>
                        <div id="student-checkboxes">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllStudents">
                                <label class="form-check-label" for="selectAllStudents">Select All</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="faculty" class="col-form-label">Faculty:</label>
                        <select class="form-control" name="faculty" id="faculty">
                            <option value="" disabled selected>Select Faculty</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty->faculty_id }}">{{ $faculty->fac_firstname }} {{ $faculty->fac_middlename }} {{ $faculty->fac_lastname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="col-form-label">Subject:</label>
                        <select class="form-control" name="subject" id="subject">
                            <option value="" disabled selected>Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->subject_id }}">{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary" id="addRowBtn">Add List</button>
                    <br>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    // Add event listener to the "Section" dropdown
    document.getElementById('curriculum').addEventListener('change', function () {
    var selectedSection = this.value;
    
    // Make an AJAX request to fetch students for the selected section
    $.ajax({
        url: '/get-students', // Replace with the actual route URL
        method: 'GET',
        data: { section: selectedSection },
        success: function (data) {
            // Clear existing checkboxes (except "Select All")
            $('.student-checkbox:not(#selectAllStudents)').remove();

            // Generate checkboxes for each student and append them
            $.each(data.students, function (key, value) {
                var checkboxHtml = `
                    <div class="form-check">
                        <input class="form-check-input student-checkbox" type="checkbox" id="student${value.student_id}" name="students[]" value="${value.student_id}">
                        <label class="form-check-label" for="student${value.student_id}">
                            ${value.stud_firstname} ${value.stud_lastname}
                        </label>
                    </div>
                `;
                $('#selectAllStudents').parent().after(checkboxHtml);
            });
            
            // Add event listener to the "Select All" checkbox
            $('#selectAllStudents').change(function () {
                var isChecked = $(this).prop('checked');
                $('.student-checkbox').prop('checked', isChecked);
            });
        },
        error: function (xhr, status, error) {
            // Handle errors if any
            console.error(xhr.responseText);
        }
    });
});

</script>

<script>

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    // Set a timeout to hide the error message after 1 second (1000 milliseconds)
    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    $(document).ready(function () {
        $('#table').DataTable();

    });
    
    $(document).ready(function () {
    var rowCount = 1;

    $(document).ready(function () {
    $('#addRowBtn').click(function () {
        var evaluation = $('#evaluation').val();
        var faculty = $('#faculty').val();
        var subject = $('#subject').val();
        var students = []; // Create an empty array to store selected student IDs

        // Check if "Select All" is checked
        var selectAllChecked = $('#selectAllStudents').prop('checked');

        if (selectAllChecked) {
            // If "Select All" is checked, add all student IDs to the array
            $('.student-checkbox').each(function () {
                students.push($(this).val());
            });
        } else {
            // If "Select All" is not checked, only add selected student IDs to the array
            $('.student-checkbox:checked').each(function () {
                students.push($(this).val());
            });
        }

        if (evaluation && faculty && subject && students.length > 0) {
            $.ajax({
                type: 'POST',
                url: '{{ route('restrictions.store') }}',
                data: {
                    _token: '{{ csrf_token() }}',
                    evaluation: evaluation,
                    faculty: faculty,
                    subject: subject,
                    students: students, // Pass the array of selected student IDs
                },
                success: function (data) {

                    $(".alert-success").show().html("Assingning Evaluation added successfully!");

                    setTimeout(function() {
                        $(".alert-success").hide();
                    }, 1000);

                // setTimeout(function () {
                //     // Redirect to the actual page
                //     window.location.href = '/restriction'; // Adjust the URL as needed
                // }, 1000);

                },
                error: function (xhr, status, error) {
                    // Handle error if the Ajax request fails
                    console.error('Ajax Error:', error);

                    $(".alert-danger").show().html("An error occurred!");
                    setTimeout(function() {
                        $(".alert-danger").hide();
                    }, 1000);
                }
            });
        } else {
            // Handle form validation or show a message to the user
            $(".alert-danger").show().html("An error occurred!");
        }
    });
});
});

</script>

@endsection