@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
    <div class="print" style="display: flex; justify-content: flex-end; gap: 10px;">
        <button onclick="printTable()" class="btn btn-sm btn-rounded btn-outline-danger">Print / PDF</button>
        <button onclick="exportToExcel()" class="btn btn-sm btn-rounded btn-outline-success">Export to Excel</button>
    </div>

    <div id="printableArea">
        <div class="col-12" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width: 80px; height: auto; margin-right: 10px;">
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
                    <div class="detail-item"><h6>Student ID: <u>{{ $info->id_no }}</u></h6></div>
                    <div class="detail-item"><h6>Name: <u>{{ $info->stud_lastname }}, {{ $info->stud_firstname }}</u></h6></div>
                </div>
            </div>
        </div>

        @foreach ($groupedSubjects as $yearlevel => $yearlevelSubjects)
            @foreach ($yearlevelSubjects as $semester => $subjects)
                <div class="col-12" style="margin-top: 10px;">
                    <div class="card mb-4" style="text-align: center; padding: 15px;">
                        <h6>{{ $yearlevel }} Year - {{ $semester }} Semester</h6>
                        <hr>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th rowspan="2">Instructor</th>
                                    <th rowspan="2">Subject Code</th>
                                    <th rowspan="2">Title</th>
                                    <th rowspan="2">Grade</th>
                                    {{-- <th colspan="2">ENROLLMENT</th> --}}
                                    <th rowspan="2">Remarks</th>
                                </tr>
                                {{-- <tr>
                                    <th>Semester</th>
                                    <th>SY</th>
                                </tr> --}}
                            </thead>
                            <tbody>
                                @foreach ($subjects as $subject)
                                    <tr>
                                        <td>{{ $subject->faculty }}</td>
                                        <td>{{ $subject->subject_code }}</td>
                                        <td>{{ $subject->subject }}</td>
                                        <td>{{ $subject->final ?? '-' }}</td>
                                        {{-- <td>{{ $semester }}</td>
                                        <td>{{ $subject->curriculum }}</td> --}}
                                        <td>{{ $subject->passOrFail }}</td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    <div style="display: none;">
        <table id="exportTable">
            <tr><td colspan="9">OPOL COMMUNITY COLLEGE</td></tr>
            <tr><td colspan="9">Opol, Misamis Oriental</td></tr>
            <tr><td colspan="9">OFFICE OF THE REGISTRAR</td></tr>
            <tr></tr>

            <tr>
                <td>Student ID No:</td>
                <td colspan="4">{{ $info->id_no }}</td>
            </tr>
            <tr>
                <td>Name:</td>
                <td colspan="5">{{ $info->stud_lastname }}, {{ $info->stud_firstname }} {{ $info->stud_middlename }}</td>
            </tr>
            <tr></tr>

            <thead>
                <tr>
                    <th rowspan="2">Year / Sem</th>
                    <th rowspan="2">Instructor</th>
                    <th rowspan="2">Subject Code</th>
                    <th rowspan="2">Descriptive Title</th>
                    <th rowspan="2">Grade</th>
                    <th colspan="2">ENROLLMENT</th>
                    <th rowspan="2">REMARKS</th>
                </tr>
                <tr>
                    <th>Semester</th>
                    <th>SY</th>
                </tr>
            </thead>


            <tbody>
                @foreach ($groupedSubjects as $yearlevel => $yearlevelSubjects)
                    @foreach ($yearlevelSubjects as $semester => $subjects)
                        @foreach ($subjects as $index => $subject)
                            <tr>
                                @if($index === 0)
                                    <td rowspan="{{ count($subjects) }}">
                                        {{ $yearlevel }} Year - {{ $semester }} Sem
                                    </td>
                                @endif
                                <td>{{ $subject->faculty }}</td>
                                <td>{{ $subject->subject_code }}</td>
                                <td>{{ $subject->subject }}</td>

                                <td>
                                    @if ($subject->average_grade == 0.0) 0.0
                                    @elseif ($subject->final !== null) {{ number_format($subject->average_grade, 1) }}
                                    @else - @endif
                                </td>

                                {{-- <td>{{ $subject->units ?? 3 }}</td>
                                <td>{{ $subject->prerequisite ?? 'None' }}</td> --}}
                                <td>{{ $semester }}</td>
                                <td>{{ $subject->curriculum }}</td>
                                <td>{{ $subject->passOrFail }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>

<script>
function printTable() {
    var printContents = document.getElementById("printableArea").innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}

function exportToExcel() {
    var table = document.getElementById("exportTable");
    var ws = XLSX.utils.table_to_sheet(table);

    var thinBorder = { top: {style:'thin'}, bottom: {style:'thin'}, left: {style:'thin'}, right: {style:'thin'} };

    var styleHeaderGreen = {
        fill: { fgColor: { rgb: "A9D08E" } },
        font: { bold: true, sz: 11 },
        border: thinBorder,
        alignment: { horizontal: "center", vertical: "center", wrapText: true }
    };

    var styleHeaderPurple = {
        fill: { fgColor: { rgb: "7030A0" } },
        font: { bold: true, color: { rgb: "FFFFFF" } },
        border: thinBorder,
        alignment: { horizontal: "center", vertical: "center" }
    };

    var styleBodyCenter = {
        border: thinBorder,
        alignment: { horizontal: "center", vertical: "center", wrapText: true }
    };

    var styleBodyLeft = {
        border: thinBorder,
        alignment: { horizontal: "left", vertical: "center", wrapText: true }
    };

    var styleTitle = {
        font: { bold: true, sz: 14 },
        alignment: { horizontal: "center" }
    };

    // Apply Styles and logic
    for (var i in ws) {
        if (typeof ws[i] != 'object') continue;
        var cell = XLSX.utils.decode_cell(i);
        var r = cell.r;
        var c = cell.c;

        if (r <= 2) {
            ws[i].s = styleTitle;
        }
        else if (r === 4 || r === 5) {
            if (c === 0) ws[i].s = { font: { bold: true } };
            else ws[i].s = { font: { underline: true } };
        }
        else if (r === 7 || r === 8) {
            ws[i].s = styleHeaderGreen;
            if (c === 7) { // Remarks is now at index 7 since Unit/Prereq are commented out
                ws[i].s = styleHeaderPurple;
            }
        }
        else if (r >= 9) {
            var currentStyle = Object.assign({}, styleBodyCenter);
            // Column 3 is Descriptive Title (index 3)
            if (c === 3) {
                currentStyle = Object.assign({}, styleBodyLeft);
            }
            if (ws[i].v === "Failed" || ws[i].v === "Dropped") {
                currentStyle.font = { color: { rgb: "FF0000" } };
            }
            ws[i].s = currentStyle;
        }
    }

    /** * ADJUSTING CELL FIT HERE
     **/
    ws['!cols'] = [
        { wch: 22 }, // A: Year / Sem (increased to fit "1st Year - 1st Sem")
        { wch: 25 }, // B: Instructor (increased for full names)
        { wch: 15 }, // C: Subject Code
        { wch: 45 }, // D: Descriptive Title (wide for long subject names)
        { wch: 10 }, // E: Grade
        { wch: 12 }, // F: Semester
        { wch: 15 }, // G: SY
        { wch: 15 }  // H: Remarks
    ];

    // Set row heights to 25 pixels to give the text some "breathing room"
    var rows = [];
    for (var i = 0; i < 100; i++) { // set for first 100 rows
        rows.push({ hpt: 22 });
    }
    ws['!rows'] = rows;

    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Student Records");
    XLSX.writeFile(wb, "Grades_{{ $info->stud_lastname }}_{{ $info->stud_firstname }}.xlsx");
}
</script>

@endsection
