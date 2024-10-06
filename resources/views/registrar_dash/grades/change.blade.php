@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">

<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Request List for Editing Grades</h6>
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
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Status</th>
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
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-student" data-toggle="modal" data-target="#viewdetails" data-req-id="{{ $request->req_id }}" title="Student List">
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
                                <span style="color: green;">Approved by the Dean</span>
                            @elseif($request->approve == 1)
                                <span style="color: red;">Declined by the Dean</span>
                            @elseif($subject->approve == 0)
                                <span>None</span>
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


<div class="modal fade" tabindex="-1" role="dialog" id="viewdetails">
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


<!-- <div class="modal fade" id="views" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Preview</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
            <form id="" method="POST">
                <label for="reason">Reason for Change Grade:</label>
                <h6 name="reason"></h6>
                <label name="student" class="col-form-label">Students:</label>
                <ul id="student-list">

                </ul>
            </form>
            </div>
        </div>
    </div>
</div> -->



<div class="modal fade" id="view" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Set Date for Uploading Grades</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
            <form id="dateForm" method="POST" action="{{ route('update.grade.dates') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="evaluation" class="col-form-label">School Year:</label>
                    <select class="form-control" name="evaluation" id="evaluation" required>
                        <option value="" disabled selected>Select Evaluation</option>
                        @foreach ($list as $evalItem)
                            <option value="{{ $evalItem->evaluation_id }}">
                                {{ $evalItem->school_year }} - {{ $evalItem->semester }} Semester
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="edit-grade_sdate" class="col-form-label">Start Date:</label>
                    <input type="date" class="form-control" id="edit-grade_sdate" name="grade_sdate" required>
                </div>
                <div class="mb-3">
                    <label for="edit-grade_edate" class="col-form-label">End Date:</label>
                    <input type="date" class="form-control" id="edit-grade_edate" name="grade_edate" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="deployBtn">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Set
                    </button>
                </div>
            </form>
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
// $(document).ready(function () {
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
        url: `/get-request-details-accepted/${reqId}`,
        success: function (response) {
            // Display reason and students in the modal
            $('#viewdetails').modal('show');
            $('#viewdetails').find('[name="reason"]').text(response.reason);
            var studentList = $('#viewdetails').find('#student-list');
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

</script>


@endsection
