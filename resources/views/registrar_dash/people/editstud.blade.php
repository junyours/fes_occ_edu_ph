@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">

<div class="container-fluid py-4">
    <div id="loading" style="display: none;">
        <div class="text-center">
            <p>Loading...</p>
            <div class="spinner-border" role="status">
                <span class="visually-hidden"></span>
            </div>
        </div>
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
                <h6>Subjects</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Class Code</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Section</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($subjects as $sub)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $sub->subject_code }}</td>
                                <td>{{ $sub->subject }}</td>
                                    <form action="{{ route('subjects.update', ['subjectId' => $sub->cl_id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" class="faculty-id-field" name="faculty_id">
                                        <input type="hidden" class="faculty-name-field" name="faculty_name">
                                        <td>
                                            <select class="form-control" name="class_code">
                                                <option value="" disabled selected>Select Class Code</option>
                                                <option value="None">None</option>
                                                @foreach($classCode as $code)
                                                    <option value="{{ $code->class_code }}" {{ $sub->class_code == $code->class_code ? 'selected' : '' }}>
                                                        {{ $code->class_code }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control" name="section">
                                                <option value="" disabled selected>Select Section</option>
                                                <option value="None">None</option>
                                                @foreach($section as $sec)
                                                    <option value="{{ $sec->section }}" {{ $sub->section == $sec->section ? 'selected' : '' }}>
                                                        {{ $sec->section }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                            <td>
                                            <select class="form-control faculty-dropdown" data-faculty-id="{{ $sub->faculty_id }}" name="faculty">
                                                <option value="" disabled selected>Select Faculty</option>
                                                <option value="None">None</option>
                                                @foreach($faculty as $fac)
                                                    <option value="{{ $fac->faculty_id }}-{{ $fac->faculty }}" {{ $sub->faculty == $fac->faculty ? 'selected' : '' }}>{{ $fac->faculty_id }} - {{ $fac->faculty }}</option>
                                                @endforeach
                                            </select>
                                            </td>
                                        <td>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </td>
                                    </form>
                                        <td>
                                            <form action="{{ route('subjects.delete', ['subjectId' => $sub->cl_id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>

$(document).ready(function() {
        $('.faculty-dropdown').change(function() {
            var selectedValue = $(this).val();
            var lastIndex = selectedValue.lastIndexOf('-');
            var selectedFacultyId = selectedValue.substring(0, lastIndex).trim(); // Extract faculty ID
            var selectedFacultyName = selectedValue.substring(lastIndex + 1).trim(); // Extract faculty name

            // Update hidden input fields with selected values
            $(this).closest('tr').find('.faculty-id-field').val(selectedFacultyId);
            $(this).closest('tr').find('.faculty-name-field').val(selectedFacultyName);
        });
    });

</script>
@endsection
