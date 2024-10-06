@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">

<div class="container-fluid py-4">
    
    <div class="card">
            <div class="card-body">
              <h5 class="card-title">Faculty List of SY: {{ $sy }} - {{ $sem }} Semester</h5>
              <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Instructor</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($listfaculty as $list)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $list->faculty }}</td>
                    <td>
                    <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                      href="{{ route('listOfSubject', ['faculty' => $list->faculty, 'program' => $list->program, 'sy' => $sy, 'sem' => $sem]) }}">
                      <span class="btn-icon-center text-info"></span>
                      Subjects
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