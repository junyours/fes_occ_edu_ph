@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">

<div class="d-flex justify-content-end">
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

    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#new">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Create New Curriculum
    </button>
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
    

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
            <h6>Curriculum List</h6>
            <!-- <p style="font-size: 13px;">(Note: The GREEN color indicates that it has been deployed, while
                the BLUE color means it has not been deployed yet.)</p> -->
        </div>
        @if ($curriculum->isEmpty())
        <div class="text-center">
            <img src="{{ asset('assets/images/nodata.jpg') }}" alt="No Data Image" style="width: 50%; height: 50%"/>
        </div>
        @else
        <div class="row">
        @foreach ($curriculum as $sy)
            <div class="col-md-4">
                <a href="{{ route('curriculum_sub', ['name' => $sy->name]) }}">
                    <div class="eval_card text-center">
                        <div class="card-icon rounded-circle">
                            <i class="fas fa-folder" style="font-size: 70px; color: green;"></i>
                        </div>
                        <h6 class="desc" style="font-size: 15px; margin-top: 10px;">{{ $sy->name }}</h6>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    </div>
</div>


<!-- ADD CURRICULUM MODAL -->
<div class="modal fade" id="new" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create New Curriculum</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('curriculum_store') }}" method="POST" id="addForm">
                    
                @csrf
                <div class="mb-3">
                    <label for="name" class="col-form-label">School Year:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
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
