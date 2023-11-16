@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">
    <div class="card">
            <div class="card-body">
              <h5 class="card-title">Subject List</h5>

              <!-- Table with stripped rows -->
              <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($subjects as $subject)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $subject->subject }}</td>
                    <td>
                    <a type="button" class="btn btn-sm btn-rounded btn-outline-danger"
                        href="{{ route('result.faculty', ['facultyName' => $subject->faculty, 'subjectName' => $subject->subject, 'program' => $subject->program]) }}">
                        <span class="btn-icon-center text-danger"></span>
                        Result
                    </a>
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>
          </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
  //DATA TABLE
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});
</script>
@endsection