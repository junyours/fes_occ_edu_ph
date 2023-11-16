@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">
<!-- Include Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
    crossorigin="anonymous">

<div class="container-fluid py-4">  
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px;">
                <h6></h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <ul class="nav nav-tabs" id="myTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="submitted-tab" data-toggle="tab" href="#submitted" role="tab" aria-controls="submitted" aria-selected="true">Submitted</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="non-submitted-tab" data-toggle="tab" href="#non-submitted" role="tab" aria-controls="non-submitted" aria-selected="false">Non-Submitted</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabsContent">
                    <div class="tab-pane fade show active" id="submitted" role="tabpanel" aria-labelledby="submitted-tab">
                        <table class="table table-hover" id="submittedTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($lists as $submitted)
                                <tr>
                                <th scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</th>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $submitted->id_no }}</td>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $submitted->stud_lastname }}, {{ $submitted->stud_firstname }} {{ $submitted->stud_middlename }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="non-submitted" role="tabpanel" aria-labelledby="non-submitted-tab">
                        <table class="table table-hover" id="nonSubmittedTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Section</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($non_submitted as $noentry)
                                <tr>
                                <th scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</th>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $noentry->id_no }}</td>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $noentry->stud_lastname }}, {{ $noentry->stud_firstname }} {{ $noentry->stud_middlename }}</td>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $noentry->program }}</td>
                                <td class="text-center text-secondary text-uppercase text-s font-weight-bold">{{ $noentry->section }}</td>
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
<!-- Include jQuery and Bootstrap JS -->
<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#submittedTable').DataTable({
    "language": {
        "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});

$(document).ready(function () {
    $('#nonSubmittedTable').DataTable({
    "language": {
        "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});

</script>
@endsection
