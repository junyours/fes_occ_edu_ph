@extends('faculty_dash.fac_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">
    <div class="card">
            <div class="card-body">
              <h5 class="card-title">Subject List </h5>
              <!-- Table with stripped rows -->
              <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Subject Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Class Code</th>
                    <th scope="col">Section</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($sections as $subject)
                <tr>
                    <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->subject }}</td>
                    <td>{{ $subject->class_code }}</td>
                    <td>{{ $subject->section }}</td>
                    <td>
                        <a href="{{ route('studentList', ['schoolYear' => $subject->school_year, 'semester' => $subject->semester, 'section' => $subject->section, 'subcode' => $subject->subject_code, 'subject' => $subject->subject]) }}"
                            type="button"
                            class="btn btn-sm btn-rounded btn-outline-primary view-student"
                            title="Students">
                            <span class="btn-icon-center text-primary"></span>
                            <i class="fa fa-eye color-primary"></i>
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
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});
</script>


@endsection