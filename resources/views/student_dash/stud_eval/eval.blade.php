@extends('student_dash.stud_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">
@if(session('success'))
  <div class="alert alert-success">
      {{ session('success') }}
  </div>
@endif

<div class="card">
        <div class="card-body">
          <h5 class="card-title">To be Evaluated</h5>
          <!-- Table with stripped rows -->
          <div class="table-responsive">
                <table class="table table-hover" id="table">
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
                                @if(now()->lte($eval->evaluation->eval_edate))
                                    <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                                        href="{{ $eval->answers->count() > 0 ? route('evaluation_done', ['evaluation' => $eval->evaluation->evaluation_id, 'classList' => $eval->cl_id, 'faculty' => $eval->faculty, 'sub' => $eval->subject, 'sy' => $eval->evaluation->school_year, 'sem' => $eval->evaluation->semester]) : route('eval.index', ['evaluation' => $eval->evaluation->evaluation_id, 'classList' => $eval->cl_id, 'faculty' => $eval->faculty, 'sub' => $eval->subject, 'sy' => $eval->evaluation->school_year, 'sem' => $eval->evaluation->semester]) }}">
                                        <span class="btn-icon-center text-danger"></span>
                                        {{ $eval->answers->count() > 0 ? 'Done' : 'Start' }}
                                    </a>
                                @else
                                    @if($eval->answers->count() > 0)
                                        <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                                            href="{{ route('evaluation_done', ['evaluation' => $eval->evaluation->evaluation_id, 'classList' => $eval->cl_id, 'faculty' => $eval->faculty, 'sub' => $eval->subject, 'sy' => $eval->evaluation->school_year, 'sem' => $eval->evaluation->semester]) }}">
                                            <span class="btn-icon-center text-danger"></span>
                                            Done
                                        </a>
                                    @else
                                        <span style="color: red;">Evaluation period has expired.</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
      <!-- End Table with stripped rows -->
    </div>
  </div>
</div>
</div>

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
                <p>You are required to change your password for Security purposes</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.index') }}"><button type="submit" class="btn btn-danger">Change</button></a>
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
