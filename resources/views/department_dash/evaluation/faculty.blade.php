@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">

<div class="pagetitle">
      <h1>Faculty Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Faculty</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <hr>

    <div class="card">
            <div class="card-body">
              <h5 class="card-title">Faculty List</h5>
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Instructor</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($detail as $details)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $details->faculty }}</td>
                    <td>
                    <a type="button" class="btn btn-sm btn-rounded btn-outline-danger"
                        href="{{ route('subjects.faculty', ['faculty' => $details->faculty, 'program' => $details->program]) }}">
                        <span class="btn-icon-center text-danger"></span>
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

@endsection