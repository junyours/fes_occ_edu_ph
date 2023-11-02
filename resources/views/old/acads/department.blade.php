@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">
    <div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#department">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Add Department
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
            <h6>Department Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-hover" id="table" style="width: 100%">
        <thead>
            <tr>
                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Department Name</th>
                <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Description</th>
                <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departments as $department)
            <tr data-department-id="{{ $department->department_id }}">
                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>{{ $department->department_name }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>{{ $department->description }}</td>
                <td class='text-center text-secondary text-s font-weight-bold'>
                <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-department"
                        data-toggle="modal"
                        data-target="#editModal"
                        data-department-id="{{ $department->department_id }}"
                        data-department-name="{{ $department->department_name }}"
                        data-description="{{ $department->description }}" title="Edit">
                <span class="btn-icon-center text-warning"></span>
                <i class="fa fa-pen color-danger"></i>
                </button>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-department" 
                            data-toggle="modal" 
                            data-target="#archiveModal"
                            data-department-id="{{ $department->department_id }}" title="Archive">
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

<!-- ADD DEPARTMENT -->
    <div class="modal fade" id="department" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Department</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="department" class="col-form-label">Department Name:</label>
                            <input type="text" class="form-control" id="department" name="department" required>
                        </div>
                        <div class="mb-3">
                            <label for="d-description" class="col-form-label">Description:</label>
                            <input type="text" class="form-control" id="d-description" name="d-description">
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

<!-- EDIT DEPARTMENT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Department</h5>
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
                    <input type="hidden" name="department_id" id="edit-department-id">
                    <div class="mb-3">
                        <label for="edit-department" class="col-form-label">Department Name:</label>
                        <input type="text" class="form-control" id="edit-department" name="department" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-d-description" class="col-form-label">Description:</label>
                        <input type="text" class="form-control" id="edit-d-description" name="d-description">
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
                        <h4 class="modal-title w-100">Archiving Department?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this department?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="department_id" id="archive-department-id">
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

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

    $(document).ready(function () {
        $('#table').DataTable();

    // Handle Edit Department Modal
    $(document).on('click', '.edit-department', function () {

        const departmentId = $(this).data('department-id');
        const departmentName = $(this).data('department-name');
        const description = $(this).data('description');

        // Set values in the edit modal
        $('#edit-department-id').val(departmentId);
        $('#edit-department').val(departmentName);
        $('#edit-d-description').val(description);

        // Show the edit modal
        $('#editModal').modal('show');
    });

    // Handle form submission for updating the department
    $('#editForm').submit(function (event) {
        event.preventDefault();
        // console.log("Edit form submitted!");
        const form = $(this);
        const formData = form.serialize();
        const departmentId = $('#edit-department-id').val();

        $.ajax({
            url: `/department/${departmentId}`,
            method: 'PUT',
            data: formData,
            success: function (response) {
                //console.log(response);
                // Update the table row with the updated data
                const departmentName = $('#edit-department').val();
                const description = $('#edit-d-description').val();

                $(`tr[data-department-id="${departmentId}"] td:nth-child(2)`).text(departmentName);
                $(`tr[data-department-id="${departmentId}"] td:nth-child(3)`).text(description);

                $(".alert-success").show().html("Department added successfully!");

                // Clear the form inputs after successful update
                $('#editForm')[0].reset();


                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/department';
                }, 1000);

            },
            error: function (error) {
                $(".alert-danger").show().html("An error occurred!");
            }
        });
    });

    //Archive Department Modal
    $(document).on('click', '.archive-department', function () {
        const departmentId = $(this).data('department-id');
        $('#archive-department-id').val(departmentId);
        $('#archiveModal').modal('show');
    });

    // Handle form submission for archiving the department
    $('#archiveForm').submit(function (event) {
        event.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const departmentId = $('#archive-department-id').val();

        $.ajax({
            url: `/department/${departmentId}/archive`,
            method: 'GET',
            data: formData,
            success: function (response) {
                //console.log(response);
                $(".alert-success").show().html("Department archive successfully!");
                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/department';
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