@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">

<form action="{{ route('ph.studentlist') }}" method="GET" class="my-3">
    <div class="row align-items-center">
        <div class="col-md-2" style="margin-left: 20px;">
            <select name="year_level" id="year_level" class="form-control">
                <option value="">Select Year Level</option>
                @foreach($yearLevels as $yearLevelOption)
                    <option value="{{ $yearLevelOption }}" {{ isset($yearLevel) && $yearLevel == $yearLevelOption ? 'selected' : '' }}>{{ $yearLevelOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-outline-primary" style="margin-top: 2px;">Filter</button>
        </div>
        <div class="col-md-4" style="margin-left: 100px;">
            <div class="search-bar" style="margin-right: -150px;">
                <input type="search" class="form-control" placeholder="Find student here" name="search" style="width: 70%; border-radius: 20px;">
            </div>
        </div>
    </div>
</form>


<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Student Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID No.</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Year Level</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                </tr>
            </thead>
            <tbody class='text-secondary text-s font-weight-bold'>
            @foreach($stud_list as $student)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $student->id_no }}</td>
                    <td>{{ $student->stud_lastname }}, {{ $student->stud_firstname }} {{ $student->stud_middlename }}</td>
                    <td>{{ $student->year_level }}</td>
                    <td>
                        <a href="{{ route('enroll_record', ['id' => $student->id_no]) }}" class="btn btn-sm btn-rounded btn-outline-primary" title="">
                            <span class="btn-icon-center text-primary">
                                <i class="fa fa-eye color-primary"></i>
                            </span>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    // Handle the keyup event on the search input
    $('input[name="search"]').keyup(function () {
        var searchText = $(this).val().toLowerCase();

        // Loop through each table and filter rows
        $('.table').each(function () {
            var table = $(this);

            table.find('tbody tr').each(function () {
                var row = $(this);

                // Check if the row contains the search text
                var containsSearchText = row.text().toLowerCase().includes(searchText);

                // Show/hide the row based on the search result
                row.toggle(containsSearchText);
            });
        });
    });
});
</script>

    
@endsection