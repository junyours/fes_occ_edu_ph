@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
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
    <div class="row">
        <div class="col-4" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <form action="{{ route('gradesubmissions') }}" method="GET">
                    @csrf
                    <div class="form-column">
                        <div class="form-group col-md-12">
                            <label for="schoolYear">School Year</label>
                            <select class="form-control" id="schoolYear" name="schoolYear" required>
                                @php
                                    $uniqueYears = $evaluation->unique('school_year');
                                @endphp
                                @foreach($uniqueYears as $eval)
                                    <option value="{{ $eval->school_year }}">{{ $eval->school_year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="semester">Semester</label>
                            <select class="form-control" id="semester" name="semester" required>
                                @php
                                    $uniqueSem = $evaluation->unique('semester');
                                @endphp
                                @foreach($uniqueSem as $eval)
                                    <option value="{{ $eval->semester }}">{{ $eval->semester }} Semester</option>
                                @endforeach
                            </select>
                        </div>
                        <h6>School Year: {{ session('selected_school_year') }}</h6>
                        <h6>Semester: {{ session('selected_semester') }}</h6>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4 ml-auto" style="margin-top: 10px;">
        <form action="{{ route('gradesubmissions') }}" method="GET" class="d-flex justify-content-end">
            <div class="search-bar">
                <input type="search" class="form-control" placeholder="Find faculty here" name="search" style="width: 100%; border-radius: 20px;">
            </div>
        </form>
    </div>
    <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Grade Submission Details</h6>
                <button onclick="printTable()" class="btn btn-sm btn-rounded btn-outline-danger" style="margin-bottom: 10px;">Print / PDF</button>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered" id="table">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Instructor</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Name</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Class Code</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Status</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Date</th>
                            </tr>
                        </thead>
                        <tbody class='text-secondary text-s font-weight-bold'>
                            @foreach($gradesubmission as $list)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $list->faculty }}</td>
                                    <td>{{ $list->subject_code }}</td>
                                    <td>{{ $list->subject }}</td>
                                    <td>{{ $list->class_code }}</td>
                                    <td>
                                        @if($list->status == 0)
                                            <span style="color: red;">Not Yet Submitted</span>
                                        @elseif($list->status == 1 && $list->verify == 0)
                                            <span style="color: blue;">For Verification - Dean</span>
                                        @elseif($list->status == 1 && $list->verify == 1 && $list->deploy == 0)
                                            <span style="color: orange;">For Verification - Registrar</span>
                                        @elseif($list->status == 1 && $list->verify == 1 && $list->deploy == 1)
                                            <span style="color: green;">Deployed</span>
                                        @endif
                                    </td>
                                    <td>{{ $list->updated_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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

<script>
    function printTable() {
    var printWindow = window.open('', '_blank');
    var printContent = document.getElementById('table');

    if (printContent) {
        // Clone the table and add borders to the cloned table
        var clonedTable = printContent.cloneNode(true);

        clonedTable.style.borderCollapse = 'collapse';
        clonedTable.style.border = '1px solid #000';

        // Center the table for printing
        clonedTable.style.margin = 'auto';

        // Create a title and logo for the print page
        var printTitle = '<h3 style="text-align: center; margin-bottom: -10px;">Grades Submission</h3>';
        var printHead1 = '<h4 style="text-align: center;">{{ session('selected_school_year') }} - {{ session('selected_semester') }} Semester</h4>';
        var logo = '<img src="{{ asset("assets/images/logo.png") }}" alt="Logo" style="max-width: 50px; max-height: 50px; float: left; margin-left: 50px;">';
        var content = '<div>' + printTitle + printHead1 + clonedTable.outerHTML + '</div>';

        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Table</title><style>@media print { th, td { border: 1px solid #000; text-align: center; padding: 15px;} }</style></head><body>' + logo + content + '</body></html>');
        printWindow.document.close();

        printWindow.onload = function () {
            setTimeout(function () {
                printWindow.print();
                printWindow.onafterprint = function () {
                    printWindow.close();
                };
            }, 500);
        };
    } else {
        console.error("Table element with ID 'table' not found.");
    }
}

</script>
@endsection
