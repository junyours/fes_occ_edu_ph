<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
    <title>Document</title>
</head>
<body>
<!-- <a href="{{ route('export-pdf') }}" class="btn btn-primary">Export to PDF</a> -->

<div class="card-body px-0 pt-0 pb-2">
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
</body>
</html>
    

