@extends('department_dash.dep_home')

@section('content')

<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">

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
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Enrollment Record</h6>
            </div>
            <div class="row">
                @foreach ($adds as $eval)
                <div class="col-md-4">
                    <a href="{{ route('enroll_students')}}">
                        <div class="eval_card text-center">
                            <div class="card-icon rounded-circle">
                                <i class="fas fa-folder" style="font-size: 70px;"></i>
                            </div>
                            <h6 class="desc" style="font-size: 15px; margin-top: 10px;">
                                {{ $eval->program }} - {{ $eval->major }}</h6>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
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