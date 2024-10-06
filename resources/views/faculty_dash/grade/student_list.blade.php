@extends('faculty_dash.fac_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid py-4">

<div class="d-flex justify-content-end">
@if($getList && !$getList->isEmpty() && $getList->first())
    <button type="button" class="btn btn-rounded btn-info request-change"
            style="margin-bottom: 20px; margin-right: 20px;"
            data-toggle="modal"
            data-target="#request"
            data-cl-id="{{ $getList->first()->cl_id }}"
            {{ now() > $getList->first()->grade_edate || now() < $getList->first()->grade_sdate || $getList->first()->status == 0 ? 'disabled' : '' }}>
        Request for Change Grade
    </button>

    <button type="button" class="btn btn-rounded btn-primary assign-evaluation"
            style="margin-bottom: 20px; margin-right: 20px;"
            data-toggle="modal" data-target="#grade"
            data-cl-id="{{ $getList->first()->cl_id }}"
            {{ now() > $getList->first()->grade_edate || now() < $getList->first()->grade_sdate || $getList->first()->status == 1 ? 'disabled' : '' }}>
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Upload Grades
    </button>
    @if($getList->first()->verify == 1)
        <button onclick="printTable()" class="btn btn-rounded btn-outline-danger" style="margin-bottom: 20px;">Print / PDF</button>
    @else
    @endif
@endif

</div>

<div style="padding: 10px;">
    <h6 style="color: red;">Take Note: If you have already submitted the grades and a new student is added to your class, please inform your dean to check and verify your submitted grades again.</h6>
</div>
@if(session('success'))
    <div class="alert alert-success" id="success-alert">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" id="error-alert">
        {{ session('error') }}
    </div>
@endif


    <div id="printableArea">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 10px; font-size: 15px;">OPOL, MISAMIS ORIENTAL</h6>
                    <h6 style="margin-left: 15px;">OFFICE OF REGISTRAR</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="text-align: center;">
            <h5 style="margin-top: 10px;">{{$semester . ' Semester' . ', ' . ' SY: ' . $schoolYear}}</h5>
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
                    <h6>Section:</h6>
                    <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$class}}</u></span>
                </div>
            </div>
            <div class="card_header" style="display: flex;">
            <div class="detail-item" style="display: flex;">
                <h6>Instructor:</h6>
                <span style="margin-left: 10px; margin-bottom: 5px; font-weight: bold;"><u>{{ $info->first()->faculty }}</u></span>
            </div>
        </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card">
            <div class="card-body">
                <div>
                    <h6 style="color: red;">Note: If the student is DROPPED, enter <span><u>0.0</u></span>. Do not leave it blank. Refresh the page to see the correct remarks before CHECK GRADE and SUBMIT.</h6>
                </div>
              <table class="table table-bordered" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th class="text-center" scope="col">#</th>
                    <th class="text-center" scope="col">ID Number</th>
                    <th class="text-center" scope="col">Student Name</th>
                    <th class="text-center" scope="col">Section</th>
                    <th class="text-center" scope="col">Midterm</th>
                    <th class="text-center" scope="col">Final</th>
                    <th class="text-center" scope="col">Final Rating</th>
                    <th class="text-center" scope="col">Remarks</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($getList as $details)
                <tr>
                    <th class="text-center" scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $details->id_no }}</td>
                    <td>{{ $details->stud_lastname }}, {{ $details->stud_firstname }} {{ $details->stud_middlename }}</td>
                    <td class="text-center">{{ $details->section }}</td>
                    @php
                        $disabled = now() > $details->grade_edate && $details->status == 1;
                        $enabled = now() > $details->grade_sdate && now() < $details->grade_edate && $details->status == 0;
                    @endphp
                    <td class="text-center {{ $disabled || !$enabled ? 'text-muted' : '' }}">
                        <input type="text"
                            name="midterm_grades[]"
                            value="{{ $details->midterm }}"
                            class="form-control custom-width grade-input"
                            data-cl-id="{{ $details->cl_id }}"
                            {{ $disabled || !$enabled ? 'disabled' : 'required' }}>
                    </td>
                    <td class="text-center {{ $disabled || !$enabled ? 'text-muted' : '' }}">
                        <input type="text"
                            name="final_grades[]"
                            value="{{ $details->final }}"
                            class="form-control custom-width grade-input"
                            data-cl-id="{{ $details->cl_id }}"
                            {{ $disabled || !$enabled ? 'disabled' : '' }}>
                    </td>
                    <td class="text-center final-rating {{ $details->average_grade == 0.0 ? 'text-danger' : ($details->average_grade < 3.1 ? 'text-success' : 'text-danger') }}">
                        @if ($details->average_grade == 0.0)
                            Dropped
                        @elseif ($details->final !== null)
                            {{ number_format($details->average_grade, 1) }}
                        @endif
                    </td>
                    <td class="text-center remarks {{ $details->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                        {{ $details->passOrFail }}
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
            </div>
            @php
                $allConditionsMet = $getList->every(function ($item) {
                    return $item->status == 1 && $item->verify == 1 && $item->deploy == 1;
                });

                $allConditionsMetsub = $getList->every(function ($item) {
                    return $item->status == 1;
                });

                $firstItem = $getList->first();
                $gradeSubmit = $allConditionsMetsub;
                $gradeSubmissionDisabled = $allConditionsMet;
                $gradeEdateExpired = $firstItem ? now() > $firstItem->grade_edate : false;
                $finalIsNull = $firstItem ? ($firstItem->final === null && $firstItem->midterm !== null) : true;
            @endphp

            <div class="d-flex justify-content-end submits">
                @if($gradeSubmissionDisabled)
                    <button type="button" class="btn btn-rounded btn-success submit" style="margin-bottom: 20px; margin-right: 20px;" disabled>
                        Grades have been deployed
                    </button>
                @elseif($gradeEdateExpired)
                    <button type="button" class="btn btn-rounded btn-danger submit" style="margin-bottom: 20px; margin-right: 20px;" disabled>
                        Grade submission period has expired
                    </button>
                @elseif($gradeSubmit)
                    <button type="button" class="btn btn-rounded btn-success submit" style="margin-bottom: 20px; margin-right: 20px;" disabled>
                        Grade have been submitted
                    </button>
                @else
                    <button type="button" class="btn btn-rounded btn-info checkGrade" style="margin-bottom: 20px; margin-right: 20px;" data-cl-id="{{ $firstItem ? $firstItem->cl_id : '' }}">
                        Check Grade
                    </button>
                    <button type="button" class="btn btn-rounded btn-info submitGrade" id="submitGradesBtn" style="margin-bottom: 20px; margin-right: 20px; display: none;" data-cl-id="{{ $firstItem ? $firstItem->cl_id : '' }}">
                        Submit Grades
                    </button>
                @endif
            </div>
            <div class="col-12" style="margin-top: 10px;">
                <div class="card mb-4" style="padding: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <p style="padding-left: 20px;">Submitted by:</p>
                        <p style="padding-right: 40px;">Checked by:</p>
                        <p style="padding-right: 50px;">Acknowledged by:</p>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: bold;"><u>{{ strtoupper($info->first()->faculty) }}</u></span>
                        <span style="font-weight: bold;">_________________________________</span>
                        <span style="font-weight: bold;">_________________________________</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <p style="font-style: italic; padding-left: 35px;">Instructor</p>
                        <p style="font-style: italic; padding-right: 55px;">Program Head</p>
                        <p style="font-style: italic; padding-right: 80px;">Registrar 1</p>
                    </div>
                </div>
            </div>
                @php
                    $infoFirst = $info->first();
                    $idNo = $infoFirst->faculty_id;
                @endphp
                <div id="qrcode" style="display: flex; justify-content: flex-end; padding: 5px;" data-qr-value="{{ $infoFirst->faculty_id }}">
                    {!! DNS2D::getBarcodeHTML(route('profileFaculty', ['id' => $infoFirst->faculty_id]), 'QRCODE', 3, 3) !!}
                </div>
          </div>
    </div>
</div>
</div>
</div>

<!-- UPLOAD GRADES -->
<div class="modal fade" id="grade" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Upload Grades</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <h6>NOTE: In uploading grades, make sure to follow the instructions. Please view the attached picture.</h6>

                <!-- Carousel -->
                <div id="instructionsCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#instructionsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('assets/images/sample.png') }}" class="d-block w-100" alt="Slide 1">
                        </div>
                    </div>
                </div>
                <h6>The B column should contain the ID NUMBER, F column should contain the MIDTERM, and G column should contain the FINAL.</h6>
                <hr>
                <!-- End of Carousel -->

                <form action="{{ route('upload.grades', ['schoolYear' => $schoolYear, 'semester' => $semester, 'subcode' => $subcode, 'subject' => $subject, 'class' => $class]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="class_list">Upload Grades</label>
                        <input type="file" name="file" class="form-control" required accept=".xlsx, .xls">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit-button">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="request" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Request Form for Change Grade</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
                <h6>{{ $schoolYear . ' - ' . $semester . ' Semester ' . ' (' . $class . ' - ' .  $subcode . ' - ' . $subject . ')' }}</h6>
                <form id="requestForm" action="{{ route('submit.request') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cl_id" id="clIdInput" value="">
                    <div class="mb-3">
                        <label for="">Select Student:</label>
                        @foreach($getList as $student)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="selected_students[]" value="{{ $student->id_no }}" id="stud_{{ $student->id_no }}">
                                <label class="form-check-label" for="stud_{{ $student->id_no }}">{{ $student->stud_lastname }} {{ $student->stud_firstname }} {{ $student->stud_middlename }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="reason">Reason for Change Grade:</label>
                        <textarea id="reason" name="reason" cols="55" rows="3" placeholder="Type here..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger" id="submitRequestBtn"
                            {{ $getList->isNotEmpty() && $getList->first() && now() > $getList->first()->grade_edate && now() < $getList->first()->grade_sdate ? 'disabled' : '' }}>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
<script src="{{ asset('assets/js/qrcode.js') }}"></script>

<!-- <script>
  //DATA TABLE
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});

</script> -->

<script>
//SUCCESS & ERROR ALERT TO FADEOUT
setTimeout(function () {
    $("#success-alert").fadeOut("slow");
}, 3000);

setTimeout(function () {
    $("#error-alert").fadeOut("slow");
}, 5000);

document.addEventListener('DOMContentLoaded', function () {
    const gradeInputs = document.querySelectorAll('.grade-input');

    gradeInputs.forEach(input => {
        input.addEventListener('input', function () {
            const row = input.closest('tr');
            const midtermInput = row.querySelector('input[name="midterm_grades[]"]');
            const finalInput = row.querySelector('input[name="final_grades[]"]');
            const finalRatingCell = row.querySelector('.final-rating');
            const remarksCell = row.querySelector('.remarks');

            const midterm = parseFloat(midtermInput.value) || 0;
            const final = parseFloat(finalInput.value) || 0;

            const average = (midterm + final) / 2;

            let passOrFail = '';
            let averageClass = 'text-success';
            let remarksClass = 'text-success';

            if (midterm && final) {
                if (average === 0) {
                    passOrFail = 'Dropped';
                    averageClass = 'text-danger';
                    remarksClass = 'text-danger';
                } else if (average < 3.1) {
                    passOrFail = 'Passed';
                } else {
                    passOrFail = 'Failed';
                    averageClass = 'text-danger';
                    remarksClass = 'text-danger';
                }
            }

            finalRatingCell.textContent = average.toFixed(1);
            finalRatingCell.className = `text-center final-rating ${averageClass}`;
            remarksCell.textContent = passOrFail;
            remarksCell.className = `text-center remarks ${remarksClass}`;
        });
    });
});


    $(document).ready(function () {
        $('.grade-input').on('blur', function () {
            var clId = $(this).data('cl-id');
            var midtermGrade = $(this).closest('tr').find('.grade-input[name="midterm_grades[]"]').val();
            var finalGrade = $(this).closest('tr').find('.grade-input[name="final_grades[]"]').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('update.grades') }}',
                data: {
                    _token: '{{ csrf_token() }}',
                    cl_id: clId,
                    midterm_grade: midtermGrade,
                    final_grade: finalGrade
                },
                success: function (response) {
                    $(".alert-success").show().html("Grade deploy successfully!");
                    console.log(response);
                },
                error: function (error) {
                    $(".alert-danger").show().html("An error occurred");
                    console.error(error);
                }
            });
        });
    });


  $(document).ready(function () {
    // Assign cl_id value to hidden input when modal button is clicked
    $('.request-change').on('click', function () {
        var clId = $(this).data('cl-id');
        $('#clIdInput').val(clId);
    });

    // Handle form submission via AJAX
    $('#requestForm').on('submit', function (e) {
        e.preventDefault();

        // Get selected student IDs
        var selectedStudents = $('input[name="selected_students[]"]:checked').map(function(){
            return this.value;
        }).get();

        // Perform AJAX submission
        $.ajax({
            type: 'POST',
            url: '{{ route('submit.request') }}',
            data: {
                cl_id: $('#clIdInput').val(),
                selected_students: selectedStudents,
                reason: $('#reason').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                // Handle success response
                $("#request .alert-success").show().html("Request submitted successfully!");

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/faculty/list';
                }, 1000);
            },
            error: function (error) {
                // Handle error response
                console.error(error);
                $("#request .alert-danger").show().html("An error occurred");
            }
        });
    });
});

// $(document).ready(function () {
//     $(".submitMidterm").click(function () {
//         // Check if all midterm grades are filled
//         var allMidtermGradesFilled = true;
//         $(".grade-input[name='midterm_grades[]']").each(function () {
//             if ($(this).val() === "") {
//                 allMidtermGradesFilled = false;
//                 return false; // Exit the loop early if any grade is empty
//             }
//         });

//         if (!allMidtermGradesFilled) {
//             alert("Please input all midterm grades.");
//             return;
//         }

//         var clId = $(this).data('cl-id');

//         $.ajax({
//             url: '/update-grade-status', // Replace with your actual route
//             method: 'POST',
//             data: {
//                 cl_id: clId,
//                 _token: '{{ csrf_token() }}'
//             },
//             success: function (response) {
//                 $("#request .alert-success").show().html("Midterm grades submitted successfully!");

//                 // Change the text and ID of the button to "Submit Final Grades"
//                 $(".submitMidterm").text("Submit Grades").removeClass("submitMidterm").addClass("submitFinal");

//                 setTimeout(function () {
//                     // Redirect to the actual page
//                     window.location.href = '/message';
//                 }, 1000);
//             },
//             error: function (xhr, status, error) {
//                 console.error(xhr.responseText);
//                 $("#request .alert-danger").show().html("An error occurred");
//             }
//         });
//     });
// });

$(document).ready(function () {
    $(".checkGrade").click(function () {
        var allFilled = true;
        $(".grade-input[name='midterm_grades[]']").each(function () {
            if ($(this).val() === '') {
                allFilled = false;
                return false; // exit the loop early if any input is empty
            }
        });

        if (allFilled) {
            $(".checkGrade").hide();
            $("#submitGradesBtn").show();
        } else {
            alert("Please fill in all midterm grades.");
        }
    });

    $("#submitGradesBtn").click(function () {
        var clId = $(this).data('cl-id');

        $.ajax({
            url: '/update-grade-status', // Replace with your actual route
            method: 'POST',
            data: {
                cl_id: clId,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                $("#request .alert-success").show().html("Grades submitted successfully!");

                setTimeout(function () {
                    window.location.href = '/message';
                }, 1000);
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
                $("#request .alert-danger").show().html("An error occurred");
            }
        });
    });
});


function printTable() {
    // Check the value of `$getList->first()->verify` (assuming it's accessible)
    var firstItem = {!! $getList->isNotEmpty() ? $getList->first() : 'null' !!}; // Pass the first item to JavaScript

    if (firstItem && firstItem.verify == 0) {
        alert('Verification pending. Cannot print or export PDF until verified by the Dean.');
        return; // Prevent further execution if verification is pending
    }

    // Clone the printable area, including the QR code container
    var printableArea = document.getElementById("printableArea").cloneNode(true);

    // Remove submit button from the cloned content
    var submitButton = printableArea.querySelector(".submit");
    if (submitButton) {
        submitButton.remove();
    }

    // Remove input boxes for the midterm and final columns
    var inputsMidterm = printableArea.querySelectorAll("td:nth-child(5) input");
    var inputsFinal = printableArea.querySelectorAll("td:nth-child(6) input");

    for (var i = 0; i < inputsMidterm.length; i++) {
        inputsMidterm[i].parentNode.innerHTML = inputsMidterm[i].value;
    }

    for (var j = 0; j < inputsFinal.length; j++) {
        inputsFinal[j].parentNode.innerHTML = inputsFinal[j].value;
    }

    // Generate and insert QR code into the cloned printable area
    var qrCodeContainer = printableArea.querySelector("#qrcode");
    var qrCodeValue = qrCodeContainer.dataset.qrValue;

    if (qrCodeValue) {
        // Create a new image element for the QR code
        var qrCodeImg = document.createElement('img');
        qrCodeImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${qrCodeValue}`;
        qrCodeImg.style.width = '80px'; // Adjust size as needed
        qrCodeImg.style.height = '80px'; // Adjust size as needed

        // Clear existing content and append the QR code image
        qrCodeContainer.innerHTML = '';
        qrCodeContainer.appendChild(qrCodeImg);
    }

    // Get the HTML content of the cloned printable area
    var printContents = printableArea.innerHTML;
    var originalContents = document.body.innerHTML;

    // Replace the body content with the printable area content
    document.body.innerHTML = printContents;

    // Print the content
    window.print();

    // Restore the original content
    document.body.innerHTML = originalContents;
}


</script>
@endsection
