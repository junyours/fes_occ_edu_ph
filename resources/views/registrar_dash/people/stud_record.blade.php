@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
    <div class="print" style="display: flex; justify-content: flex-end;">
            <button onclick="printTable()" class="btn btn-sm btn-rounded btn-outline-danger" style="margin-bottom: 10px;">Print / PDF</button>
    </div>
<div id="printableArea">

    <button onclick="exportToExcel()" class="btn btn-sm btn-rounded btn-outline-success">
    Export to Excel
</button>


    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 25px;">Opol, Misamis Oriental</h6>
                    <h6 style="margin-left: 7px;">OFFICE OF THE REGISTRAR</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Student ID Number:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->id_no }}</u></span>
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Student Name:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->stud_lastname }} {{ $info->stud_firstname }} {{ $info->stud_middlename }}</u></span>
                </div>
            </div>
        </div>
    </div>

        @foreach ($groupedSubjects as $yearlevel => $yearlevelSubjects)
            @foreach ($yearlevelSubjects as $semester => $subjects)
                <div class="col-12" style="margin-top: 10px;">
                    <div class="card mb-4" style="text-align: center; padding: 15px;">
                        <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                                <h6>Year Level: {{ $yearlevel }}</h6>
                            </div>
                            <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                                <h6>Semester: {{ $semester }}</h6>
                            </div>
                        </div>
                        <hr>

                            <table class="table table-bordered" id="table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Instructor</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Descriptive Title</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Final Grade</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($subjects as $subject)
                                        <tr>
                                            <td>{{ $subject->faculty ?: '-'}}</td>
                                            <td class="text-center">{{ $subject->subject_code }}</td>
                                            <td>{{ $subject->subject }}</td>
                                            <td>
                                                @if ($subject->average_grade == 0.0)
                                                    <span style="color: red;">Dropped</span>
                                                @elseif ($subject->final !== null)
                                                    {{ number_format($subject->average_grade, 1) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="{{ $subject->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                                                {{ $subject->passOrFail }}
                                            </td>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>
                </div>
            @endforeach
        @endforeach

</div>
</div>


@endsection

@section('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>


<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
// $(document).ready(function () {
//     $('#table').DataTable({
//         "language": {
//             "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
//         }
//     });
// });

function printTable() {
    var printContents = document.getElementById("printableArea").innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
}

function exportToExcel() {
    // Clone printable area to avoid modifying the page
    let printableArea = document.getElementById("printableArea").cloneNode(true);

    // Remove buttons before export
    let buttons = printableArea.querySelectorAll("button");
    buttons.forEach(btn => btn.remove());

    // Convert HTML to workbook
    let workbook = XLSX.utils.book_new();

    // Each table becomes a sheet
    let tables = printableArea.querySelectorAll("table");

    tables.forEach((table, index) => {
        let worksheet = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(
            workbook,
            worksheet,
            `Sheet_${index + 1}`
        );
    });

    // Export file
    XLSX.writeFile(workbook, "Student_Grades.xlsx");
}

</script>


@endsection
