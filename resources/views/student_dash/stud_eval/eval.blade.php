@extends('student_dash.stud_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">

<div class="pagetitle">
      <h1>Evaluation Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Evaluation</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <hr>

@if(session('success'))
  <div class="alert alert-success">
      {{ session('success') }}
  </div>
@endif

    <div class="card">
            <div class="card-body">
              <h5 class="card-title">To be Evaluated</h5>
              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Instructor</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($classLists as $eval)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $eval->faculty }}</td>
                    <td>{{ $eval->subject }}</td>
                    <td>
                      <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                          href="{{ $eval->answers->count() > 0 ? route('evaluation_done', ['evaluation' => $eval->evaluation->evaluation_id, 'classList' => $eval->cl_id, 'faculty' => $eval->faculty, 'sub' => $eval->subject]) : route('eval.index', ['evaluation' => $eval->evaluation->evaluation_id, 'classList' => $eval->cl_id, 'faculty' => $eval->faculty, 'sub' => $eval->subject]) }}">
                          <span class="btn-icon-center text-danger"></span>
                          {{ $eval->answers->count() > 0 ? 'Done' : 'Start' }}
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