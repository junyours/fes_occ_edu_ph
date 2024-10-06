@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{asset('assets/css/faculty.css')}}">

<div class="container-fluid py-4">
    @if ($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.guidance') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
    <!-- <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#faculty">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Add Faculty
    </button>
</div> -->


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



<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Faculty Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty Name</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                    </tr>
                </thead>
                    <tbody>
                    @foreach($faculties as $faculty)
                        <tr>
                        <th scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</th>
                        <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $faculty->faculty }}</td>
                        <td class='text-center text-secondary text-s font-weight-bold'>
                        <a type="button" class="btn btn-sm btn-rounded btn-outline-info view-instructor"
                            href="{{ route('faculty.subjects', ['faculty' => $faculty->faculty_id, 'program' => $faculty->program]) }}">
                            <span class="btn-icon-center text-danger"></span>
                            <i class="fa fa-eye color-danger"></i>
                            </a>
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
                
@endsection


@section('scripts')
<!-- DataTables Script -->
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script>

$(document).ready(function () {
    $('#table').DataTable({
    "language": {
        "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});

</script>

@endsection