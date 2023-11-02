@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">
<div class="d-flex justify-content-end">
    <button class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#year">
    <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
    Add Year Level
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

<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Year Level Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-hover" id="table" style="width: 100%">
            <thead>
                <tr>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Year Level</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                </tr>
            </thead>
            <tbody class="text-center text-secondary text-s font-weight-bold">
                 @foreach($years as $year)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $year->year_level }}</td>
                    <td>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-year"
                            data-toggle="modal"
                            data-target="#editModal"
                            data-yl-id="{{ $year->yl_id }}"
                            data-year="{{ $year->year_level }}">
                            <span class="btn-icon-center text-warning"></span>
                            <i class="fa fa-pen color-danger"></i>
                    </button>

                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-year" 
                            data-toggle="modal" 
                            data-target="#archiveModal"
                            data-yl-id="{{ $year->yl_id }}">
                            <span class="btn-icon-center text-danger"></span>
                            <i class="fa fa-archive color-danger"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>

<!-- ADD YEAR LEVEL -->

    <div class="modal fade" id="year" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Year Level</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('yearlevel.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="year" class="col-form-label">Year Level:</label>
                            <input type="text" class="form-control" id="year" name="year" required>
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

<!-- EDIT YEAR LEVEL MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Year Level</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none;">
                    <!-- Error message will be displayed here -->
                </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="yl_id" id="edit-yl-id">
                    <div class="mb-3">
                        <label for="edit-year" class="col-form-label">Year Level:</label>
                        <input type="text" class="form-control" id="edit-year" name="year" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Archive Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
            <div class="alert alert-success" style="display: none;">
                    <!-- Success message will be displayed here -->
                </div>

                <div class="alert alert-danger" style="display: none;">
                    <!-- Error message will be displayed here -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Archiving Year Level?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this year level?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="year_id" id="archive-yl-id">
                            <button type="submit" class="btn btn-danger">Archive</button>
                        </form>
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

    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    // Set a timeout to hide the error message after 1 second (1000 milliseconds)
    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    $(document).ready(function () {
        $('#table').DataTable();

        // Handle Edit Department Modal
        $(document).on('click', '.edit-year', function () {

        const yearId = $(this).data('yl-id');
        const year = $(this).data('year');

        // Set values in the edit modal
        $('#edit-yl-id').val(yearId);
        $('#edit-year').val(year);

        // Show the edit modal
        $('#editModal').modal('show');
        });

        // Handle form submission for updating the department
        $('#editForm').submit(function (event) {
        event.preventDefault();
        // console.log("Edit form submitted!");
        const form = $(this);
        const formData = form.serialize();
        const yearId = $('#edit-yl-id').val();

        $.ajax({
            url: `/yearlevel/${yearId}`,
            method: 'PUT',
            data: formData,
            success: function (response) {
                // Update the table row with the updated data
                const year = $('#edit-year').val();

                $(`tr[data-yl-id="${yearId}"] td:nth-child(2)`).text(year);

                $(".alert-success").show().html("Year Level update successfully!");

                // Clear the form inputs after successful update (optional)
                $('#editForm')[0].reset();

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/yearlevel';
                }, 1000);

            },
            error: function (error) {
                // Handle the error if necessary
                $(".alert-danger").show().html("An error occurred!");
            }
        });
        });

        // Handle Archive Year Level Modal
        $(document).on('click', '.archive-year', function () {
            const yearId = $(this).data('yl-id');
            $('#archive-yl-id').val(yearId);
            $('#archiveModal').modal('show');
        });

        // Handle form submission for archiving the semester
        $('#archiveForm').submit(function (event) {
            event.preventDefault();
            const form = $(this);
            const formData = form.serialize();
            const yearId = $('#archive-yl-id').val();
            // console.log('sucess');

            $.ajax({
                url: `/yearlevel/${yearId}/archive`,
                method: 'GET',
                data: formData,
                success: function (response) {
                    // console.log(response);
                    $(".alert-success").show().html("Year Level archive successfully!");
                    setTimeout(function () {
                        // Redirect to the actual page
                        window.location.href = '/yearlevel';
                    }, 1000);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                // Handle error
                console.error('AJAX error:', textStatus, errorThrown);
                $(".alert-danger").show().html("An error occurred!");
    }
            });
        });
    });
</script>

@endsection
