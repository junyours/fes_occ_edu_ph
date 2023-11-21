@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">  
    
<!-- <a href="{{ route('export-pdf') }}" class="btn btn-primary">Export to PDF</a> -->

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6><a href="{{ route('admin.dashboard') }}" style="opacity: 7px; margin-right: 25px;">Back</a>List of Student Submitted Evaluation</h6>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-hover" id="table">
                    <thead>
                        <tr>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lists as $list)
                        <tr>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $list->id_no }}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{ $list->stud_lastname }}, {{ $list->stud_firstname }} {{ $list->stud_middlename }}</td>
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
<!-- DataTables-->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
        $('#table').DataTable();
    });
</script>
@endsection

