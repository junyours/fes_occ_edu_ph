@extends('faculty_dash.fac_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid py-4">

<div class="d-flex justify-content-end">

        <button onclick="exportTable()" class="btn btn-rounded btn-outline-success" style="margin-bottom: 20px; margin-right: 10px;">Export to Excel</button>

        <button onclick="printTable()" class="btn btn-rounded btn-outline-danger" style="margin-bottom: 20px;">Print / PDF</button>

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
            <h5 style="margin-top: 10px;">ENROLLED STUDENTS</h5>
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
              <table class="table table-bordered" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th class="text-center" scope="col">#</th>
                    <th class="text-center" scope="col">ID Number</th>
                    <th class="text-center" scope="col">Student Name</th>
                    <th class="text-center" scope="col">Section</th>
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

    // if (firstItem && firstItem.verify == 0) {
    //     alert('Verification pending. Cannot print or export PDF until verified by the Dean.');
    //     return; // Prevent further execution if verification is pending
    // }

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
