@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">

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
        <div class="logo" style="display: flex; align-items: center; justify-content: center;">
            <!-- Logo on the left side -->
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
            <div style="flex-direction: column;">
                <h6>OPOL COMMUNITY COLLEGE</h6>
                <h6 style="margin-left: 10px;">OPOL, MISAMIS ORIENTAL</h6>
                <h6 style="margin-left: 7px;">Office of Registrar</h6>
            </div>
        </div>
    </div>
</div>
<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="text-align: center;">
        <h5 style="margin-top: 10px;">{{$sem . ' Semester' . ', ' . ' SY: ' . $sy}}</h5>
        <h5 style="margin-top: 10px;">GRADE SHEET</h5>
    </div>
</div>
<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card_header" style="display: flex;">
            <div class="detail-item" style="display: flex;">
                <h6>Subject:</h6>
                <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$subcode . ' - ' . $subject}}</u></span>
            </div>
        </div>
        <div class="card_header" style="display: flex;">
            <div class="detail-item" style="display: flex;">
                <h6>Course - Year and Section:</h6>
                <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$program . ' ' . $code}}</u></span>
            </div>
        </div>
        <div class="card_header" style="display: flex;">
            <div class="detail-item" style="display: flex;">
                <h6>Instructor:</h6>
                <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$faculty}}</u></span>
            </div>
        </div>
    </div>
</div>
<div class="col-12" style="margin-top: 10px;">
    <div class="card">
            <div class="card-body">
              <!-- Table with stripped rows -->
              <table class="table table-bordered" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Student Name</th>
                    <th scope="col">Midterm</th>
                    <th scope="col">Final</th>
                    <th scope="col">Final Grade</th>
                    <th scope="col">Remarks</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($data as $student)
                <tr>
                    <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                    <td>{{ $student->stud_lastname }} {{ $student->stud_firstname }} {{ $student->stud_middlename }}</td>
                    <td style="color: {{ (float)$student->midterm === 0.0 ? 'red' : ((float)$student->midterm < 3.1 ? 'green' : 'red') }}">@if($student->status == 1) {{ number_format((float)$student->midterm, 1) }} @endif</td>
                    <td style="color: {{ (float)$student->final === 0.0 ? 'red' : ((float)$student->final < 3.1 ? 'green' : 'red') }}">
                        @if ($student->final !== null)
                            {{ number_format((float)$student->final, 1) }}
                        @endif
                    </td>
                    <td style="color: {{ (float)$student->average_grade === 0.0 ? 'red' : ((float)$student->average_grade < 3.1 ? 'green' : 'red') }}">
                        @if ($student->average_grade == 0.0)
                            Dropped
                        @elseif ($student->final !== null )
                            {{ number_format((float)$student->average_grade, 1) }}
                        @endif
                    </td>
                    <td class="{{ $student->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                        {{ $student->passOrFail }}
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
              <div class="d-flex justify-content-end">
            @php
                $sub = $data->every(function ($item) {
                    return $item->verify == 1;
                });

                $not = $data->first()->status == 0;
                $verify = $sub;
            @endphp

            @if($not)
                <button type="button" class="btn btn-primary verify" id="verifyGradesBtn" data-cl-id="{{ $data->first()->cl_id }}" disabled>Grade is not yet submitted</button>
            @elseif($verify)
                <button type="button" class="btn btn-primary verify" id="verifyGradesBtn" data-cl-id="{{ $data->first()->cl_id }}" disabled>Verified</button>
            @else
                <button type="button" class="btn btn-primary verify" id="verifyGradesBtn" data-cl-id="{{ $data->first()->cl_id }}">Verify</button>
            @endif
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
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
  //DATA TABLE


// // Handle click event for the view-student button
// $('.view-student').click(function () {
//     var subject = $(this).data('subject');
//     var faculty = $(this).data('faculty');
//     var section = $(this).data('section');
//     var schoolYear = $(this).data('school-year');
//     var semester = $(this).data('semester');

//     // Make an AJAX request to fetch data for the selected criteria
//     $.ajax({
//         url: '/get-student-data',
//         method: 'GET',
//         data: {
//             subject: subject,
//             faculty: faculty,
//             section: section,
//             schoolYear: schoolYear,
//             semester: semester
//         },
//         success: function (data) {
//             // Update the modal content with the fetched data
//             updateModalContent(data);
//         },
//         error: function (error) {
//             console.log(error);
//         }
//     });
// });


//    // Function to update modal content with student data
//     function updateModalContent(data) {
//         // Clear previous data
//         $('#student-list').empty();

//         // Create table header
//         var tableHeader = '<thead>' +
//             '<tr>' +
//             '<th>No.</th>' +
//             '<th>Student Name</th>' +
//             '<th>Midterm</th>' +
//             '<th>Final</th>' +
//             '<th>Final Grade</th>' +
//             '<th>Remarks</th>' +
//             '</tr>' +
//             '</thead>';

//         // Append table header
//         $('#student-list').append(tableHeader);

//         // Create table body
//         var tableBody = '<tbody>';

//         // Update modal content with new data
//         data.forEach(function (student, index) {
//             var averageGradeColor = (student.average_grade > 3.1) ? 'text-danger' : 'text-success';
//             var passOrFailColor = (student.average_grade > 3.1) ? 'text-danger' : 'text-success';

//             tableBody += '<tr>' +
//                 '<td>' + (index + 1) + '</td>' +
//                 '<td>' + student.stud_lastname + ', ' + student.stud_firstname + ' ' + (student.stud_middlename ? student.stud_middlename : '') + '</td>' +
//                 '<td>' + student.midterm + '</td>' +
//                 '<td>' + student.final + '</td>' +
//                 '<td class="' + averageGradeColor + '">' + student.finalGrade + '</td>' +
//                 '<td class="' + passOrFailColor + '">' + student.remarks + '</td>' +
//                 '</tr>';
//         });

//         // Close table body
//         tableBody += '</tbody>';

//         // Append table body
//         $('#student-list').append(tableBody);
//     }

// });

$(document).ready(function () {
    $("#verifyGradesBtn").click(function () {
        var clId = $(this).data('cl-id');

        $.ajax({
            url: '/verify-grade', // Replace with your actual route
            method: 'POST',
            data: {
                cl_id: clId,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                //console.log(response);
                // You can handle the response here if needed
                $("#request .alert-success").show().html("Grades verified successfully!");

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/message-verified';
                }, 1000);
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
                $("#request .alert-danger").show().html("An error occurred");
            }
        });
    });
});

</script>


@endsection
