@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/criteria.css')}}">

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

<div class="alert alert-success" style="display: none;">
    <!-- Success message will be displayed here -->
</div>

<div class="alert alert-danger" style="display: none;">
    <!-- Error message will be displayed here -->
</div>
    
<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
    <div class="card-header pb-0 d-flex justify-content-space-between" style="margin-bottom: 20px;">
            <h6>Criteria for Evaluation</h6> 
            <h6>NOTE: The recommendation and suggestion are for the criteria with the lowest score in the faculty result.</h6> 
</div>
    <div class="row">
        <!-- Left side - Adding Area -->
        <div class="col-md-4 container-border">
            <h2>Add Criteria</h2>
            <hr>
            <form action="{{ route('criterias.store') }}" method="POST">
            @csrf
                <div class="form-group">
                    <h5>Criteria:</h5>
                    <textarea id="criteria"  name="criteria" placeholder="Enter Criteria..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" id="addItemBtn">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                    Submit
                </button>
            </form>
        </div>
        
        <!-- Right side - List of Added Items -->
        <div class="col-md-12" style="">
        <hr>
            <h2>Criteria List</h2>
            <hr>
            <ul class="list-group" id="itemList">
            <table class="table table-hover" id="table" style="width: 100%;">
                    <thead>
                        <tr>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Criteria</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Recommendation</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Suggestion</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criterias as $category)
                        <tr>
                        <td class="text-center text-secondary text-s font-weight-bold" scope="row">{{ $loop->iteration }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $category->criteria }}</td>
                        <td class="text-center text-secondary text-xxs">{{ $category->recommendation }}</td>
                        <td class="text-center text-secondary text-xxs">{{ $category->suggestion }}</td>
                        <td class='text-center text-secondary text-s font-weight-bold'>
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-info recom-sug"
                            data-toggle="modal"
                            data-target="#recom"
                            data-criteria-id="{{ $category->criteria_id }}" title="Recommendation and Suggestion">
                            <span class="btn-icon-center text-info"></span>
                            <i class="fa fa-plus color-info"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-category"
                            data-toggle="modal"
                            data-target="#editModal"
                            data-criteria-id="{{ $category->criteria_id }}"
                            data-criteria="{{ $category->criteria }}" title="Edit">
                            <span class="btn-icon-center text-warning"></span>
                            <i class="fa fa-pen color-danger"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-category" 
                            data-toggle="modal" 
                            data-target="#archiveModal"
                            data-criteria-id="{{ $category->criteria_id }}" title="Archive">
                            <span class="btn-icon-center text-danger"></span>
                            <i class="fa fa-archive color-danger"></i>
                        </button>
                </td>
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
            </ul>
        </div>
    </div>
</div>
</div>
</div>

<!-- ADD RECOM AND SUG -->
<div class="modal fade" id="recom" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Recommendation & Suggestion for this category</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
                <form action="{{ route('recom') }}" method="POST">
                    @csrf
                    <input type="hidden" id="criteria_id" name="criteria_id" value="{{ $category->criteria_id }}" />
                    <div class="mb-3">
                        <label class="form-label" for="recommendation">Recommendation:</label>
                        <textarea id="recommendation" name="recommendation" cols="55" rows="3" placeholder="Input Recommendation..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="suggestion">Suggestion:</label>
                        <textarea id="suggestion" name="suggestion" cols="55" rows="3" placeholder="Input Suggestion..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="subBtn">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span> 
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- EDIT DEPARTMENT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message -->
                </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="criteria_id" id="edit-criteria-id">
                    <div class="mb-3">
                        <label for="edit-category" class="col-form-label">Criteria:</label>
                        <input type="text" class="form-control" id="edit-category" name="criteria" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="editBtn">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                            Update
                        </button>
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
                <div class="alert alert-success" style="display: none; width: 100%;">
                        <!-- Success message -->
                    </div>

                    <div class="alert alert-danger" style="display: none; width: 100%;">
                        <!-- Error message -->
                    </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>						
                        <h4 class="modal-title w-100">Archiving Criteria?</h4>	
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to archive this criteria?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="archiveForm" method="POST">
                            @csrf
                            @method('GET')
                            <input type="hidden" name="criteria_id" id="archive-criteria-id">
                            <button type="submit" class="btn btn-danger" id="archiveBtn">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Archive
                            </button>
                        </form>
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
<!-- Add Bootstrap JS and jQuery scripts here -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>


<script>
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 30%; height: 30%; justify-content: center;'>"
        }
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const addItemBtn = document.getElementById("addItemBtn");
    const categoryInput = document.getElementById("criteria");

    addItemBtn.addEventListener("click", function(event) {
        event.preventDefault(); 
        const criteria = categoryInput.value.trim();
        // Show the loading spinner
        $('#addItemBtn .spinner-border').show();

        if (criteria !== "") {
            // Send data via AJAX
            axios.post('{{ route('criterias.store') }}', {
                criteria: criteria
            })
            .then(function(response) {
            $('#addItemBtn .spinner-border').hide();
            $(".alert-success").show().html("Criteria added successfully!");
                location.reload();
            })
            .catch(function(error) {
                console.error(error);
                $('#addItemBtn .spinner-border').hide();
                $(".alert-danger").show().html(error.response.data.error || "An error occurred!");
            });
        }
    });
});

    // Handle Edit Department Modal
    $(document).on('click', '.edit-category', function () {

    const categoryId = $(this).data('criteria-id');
    const criteria = $(this).data('criteria');

    // Set values in the edit modal
    $('#edit-criteria-id').val(categoryId);
    $('#edit-category').val(criteria);

    // Show the edit modal
    $('#editModal').modal('show');
    });

    // Handle form submission for updating the department
    $('#editForm').submit(function (event) {
    event.preventDefault();
    // console.log("Edit form submitted!");
    const form = $(this);
    const formData = form.serialize();
    const categoryId = $('#edit-criteria-id').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/criteria/${categoryId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            $('#editBtn .spinner-border').hide();
            // console.log(response);
            // Update the table row with the updated data
            const category = $('#edit-category').val();

            $(`tr[data-criteria-id="${categoryId}"] td:nth-child(2)`).text(category);

            $(".alert-success").show().html("Criteria update successfully!");

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/criteria';
            }, 1000);

        },
        error: function (error) {
            $('#editBtn .spinner-border').hide();
            // Handle the error if necessary
            $(".alert-danger").show().html("An error occurred!");
        }
    });
});

    // Handle Archive Department Modal
    $(document).on('click', '.archive-category', function () {
    const categoryId = $(this).data('criteria-id');
    $('#archive-criteria-id').val(categoryId);
    $('#archiveModal').modal('show');
    });

    // Handle form submission for archiving the department
    $('#archiveForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const categoryId = $('#archive-criteria-id').val();
    // console.log('sucess');

    // Show the loading spinner
    $('#archiveBtn .spinner-border').show();

    $.ajax({
        url: `/criteria/${categoryId}/archive`,
        method: 'GET',
        data: formData,
        success: function (response) {
            console.log(response);
            $('#archiveBtn .spinner-border').hide();
            $(".alert-success").show().html("Criteria archive successfully!");
            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/criteria';
            }, 1000);
        },
        error: function(jqXHR, textStatus, errorThrown) {
        // Handle error
        console.error('AJAX error:', textStatus, errorThrown);
        $('#archiveBtn .spinner-border').hide();
        $(".alert-danger").show().html("An error occurred!");
    }
});
});


//FOR RECOM & SUG
$(document).ready(function () {
    $('.recom-sug').click(function () {
        var criteriaId = $(this).data('criteria-id');
        $('#criteria_id').val(criteriaId);
    });

    $('#subBtn').click(function () {
        // Show the loading spinner
        $('#subBtn .spinner-border').show();
        $(".alert-success").show().html("Recommendation and Suggestion added successfully!");
    });
});

</script>

@endsection