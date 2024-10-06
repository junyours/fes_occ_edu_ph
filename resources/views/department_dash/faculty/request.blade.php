@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">
    @if($user->pass_stats === 0)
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
                    <p>You are required to change your temporary password to secure your account and set your information.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="{{ route('profile.department') }}"><button type="submit" class="btn btn-danger">Change</button></a>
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

<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Request List for editing grades</h6>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
                <table class="table table-hover" id="table" style="width: 100%">
                    <thead>
                        <tr>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Section/Class Code</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student/Reason</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date Request</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action/Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $list as $request)
                        <tr>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{$request->faculty}}</td>
                            <td class="text-center text-uppercase text-secondary text-s font-weight-bold">{{$request->section}}/{{$request->class_code}}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{$request->subject_code}} - {{$request->subject}}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-student" data-toggle="modal" data-target="#view" data-req-id="{{ $request->req_id }}" title="Student List">
                                    <span class="btn-icon-center text-primary"></span>
                                    <i class="fa fa-eye color-primary"></i>
                                </button>
                            </td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{$request->created_at}}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">
                            @if($request->approve == 0)
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-success accept" data-req-id="{{ $request->req_id }}" title="Accept">
                                    <span class="btn-icon-center text-success"></span>
                                    <i class="fa fa-check color-success"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-danger decline"  data-req-id="{{ $request->req_id }}" title="Decline">
                                    <span class="btn-icon-center text-danger"></span>
                                    <i class="fa fa-close color-danger"></i>
                                </button>
                            @elseif($request->approve == 2)
                                <span style="color: green;">Approved</span>
                            @elseif($request->approve == 1)
                                <span style="color: red;">Declined</span>
                            @else
                                <!-- Your else content goes here -->
                            @endif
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


<div class="modal fade" tabindex="-1" role="dialog" id="view">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body text-center">
        <div class="my-3">
          <img src="{{ asset("assets/images/mailLetter.png") }}" height="120" />
        </div>
        <div class="mt-4 pt-2">
          <h4>Reason for Request !</h4>
          <p class="px-4 my-3 text-secondary" name="reason"></p>
        </div>
        <label name="student" class="col-form-label">Students:</label>
            <ul id="student-list">
            
            </ul>
        <div class="mt-4">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
      <div class="bgDrop accent"></div>
    </div>
  </div>
</div>


@endsection

@section('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>


<script>
//     $(document).ready(function () {
//     $('#table').DataTable({
//         "language": {
//             "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
//         }
//     });
// });

$('.view-student').on('click', function () {
    var reqId = $(this).data('req-id');

    // Send an AJAX request to fetch reason and students based on req_id
    $.ajax({
        type: 'GET',
        url: `/get-request-details/${reqId}`,
        success: function (response) {
            // Display reason and students in the modal
            $('#view').modal('show');
            $('#view').find('[name="reason"]').text(response.reason);
            var studentList = $('#view').find('#student-list');
            studentList.empty();
            $.each(response.students, function (index, student) {
                studentList.append('<li>' + student.stud_lastname + ', ' + student.stud_firstname + '</li>');
            });
        },
        error: function (error) {
            console.error(error);
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    // Select all buttons with the 'accept' class
    var acceptButtons = document.querySelectorAll('.accept');

    // Add click event listeners to each 'accept' button
    acceptButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            // Get the req_id from the data attribute
            var reqId = button.getAttribute('data-req-id');

            // Send an AJAX request to update the status to '2' (approved)
            updateRequestStatus(reqId, 2);
        });
    });

    // Select all buttons with the 'decline' class
    var declineButtons = document.querySelectorAll('.decline');

    // Add click event listeners to each 'decline' button
    declineButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            // Get the req_id from the data attribute
            var reqId = button.getAttribute('data-req-id');

            // Send an AJAX request to update the status to '1' (declined)
            updateRequestStatus(reqId, 1);
        });
    });

    // Function to send an AJAX request to update the request status
    function updateRequestStatus(reqId, status) {
        // Get the CSRF token from the meta tag
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajax({
            type: 'POST',
            url: '/update-request-status',
            data: {
                req_id: reqId,
                status: status,
                // Include the CSRF token in the request
                _token: csrfToken
            },
            success: function (response) {
                $(".alert-success").show().html("Status updated successfully!");
                console.log(response);
                setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/request-change-grade';
            }, 1000);
            },
            error: function (error) {
                $(".alert-danger").show().html("An error occurred");
                console.error(error);
            }
        });
    }
});
</script>

@endsection
