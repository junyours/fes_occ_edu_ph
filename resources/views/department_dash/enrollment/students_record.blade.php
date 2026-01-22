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
                <button type="button" onclick="downloadAllRecords()" class="btn btn-sm btn-success" style="margin-top: 2px;">
                    <i class="fa fa-file-excel"></i> Download All
                </button>
                <span id="loader" style="display:none;"><i class="fa fa-spinner fa-spin"></i></span>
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
                        <a href="{{ route('ph_record', ['id' => $student->id_no]) }}" class="btn btn-sm btn-rounded btn-outline-primary" title="">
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
<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>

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


async function downloadAllRecords() {
    const loader = document.getElementById('loader');
    if(loader) loader.style.display = 'inline';

    try {
        const response = await $.ajax({
            url: "{{ route('export.all.grades') }}",
            data: { year_level: $('#year_level').val() }
        });

        if (Object.keys(response).length === 0) {
            alert("No records found.");
            return;
        }

        const wb = XLSX.utils.book_new();

        // Style Constants
        const thinBorder = { top: {style:'thin'}, bottom: {style:'thin'}, left: {style:'thin'}, right: {style:'thin'} };
        const styleHeaderGreen = { fill: { fgColor: { rgb: "A9D08E" } }, font: { bold: true }, border: thinBorder, alignment: { horizontal: "center", vertical: "center" } };
        const styleHeaderPurple = { fill: { fgColor: { rgb: "7030A0" } }, font: { bold: true, color: { rgb: "FFFFFF" } }, border: thinBorder, alignment: { horizontal: "center", vertical: "center" } };
        const styleBodyCenter = { border: thinBorder, alignment: { horizontal: "center", vertical: "center" } };
        const styleBodyLeft = { border: thinBorder, alignment: { horizontal: "left", vertical: "center", wrapText: true } };

        Object.keys(response).forEach(id_no => {
            const allGrades = response[id_no];
            const info = allGrades[0];

            let grouped = {};
            allGrades.forEach(g => {
                let key = `${g.year_level} Year - ${g.semester} Sem`;
                if (!grouped[key]) grouped[key] = [];
                grouped[key].push(g);
            });

            let sheetData = [
                ["OPOL COMMUNITY COLLEGE"],
                ["Opol, Misamis Oriental"],
                ["OFFICE OF THE REGISTRAR"],
                [],
                ["Student ID No:", id_no],
                ["Name:", `${info.stud_lastname}, ${info.stud_firstname} ${info.stud_middlename || ''}`],
                [],
                ["Year / Sem", "Instructor", "Subject Code", "Descriptive Title", "Grade", "Semester", "SY", "REMARKS"]
            ];

            let merges = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: 7 } }, // Center Title Merge
                { s: { r: 1, c: 0 }, e: { r: 1, c: 7 } },
                { s: { r: 2, c: 0 }, e: { r: 2, c: 7 } }
            ];

            let currentRow = 8;

            Object.keys(grouped).forEach(key => {
                const subjects = grouped[key];
                if (subjects.length > 1) {
                    merges.push({ s: { r: currentRow, c: 0 }, e: { r: currentRow + subjects.length - 1, c: 0 } });
                }
                subjects.forEach(g => {
                    sheetData.push([key, g.faculty, g.subject_code, g.subject, g.display_grade, g.semester, g.curriculum, g.status]);
                });
                currentRow += subjects.length;
            });

            const ws = XLSX.utils.aoa_to_sheet(sheetData);
            ws['!merges'] = merges;

            // Apply Styling Loop
            for (let i in ws) {
                if (typeof ws[i] !== 'object') continue;
                let cell = XLSX.utils.decode_cell(i);
                let r = cell.r; let c = cell.c;

                if (r <= 2) {
                    ws[i].s = { font: { bold: true, sz: 14 }, alignment: { horizontal: "center", vertical: "center" } };
                } else if (r === 4 || r === 5) {
                    ws[i].s = (c === 0) ? { font: { bold: true } } : { font: { underline: true } };
                } else if (r === 7) {
                    ws[i].s = (c === 7) ? styleHeaderPurple : styleHeaderGreen;
                } else if (r > 7) {
                    let s = (c === 3 || c === 1) ? Object.assign({}, styleBodyLeft) : Object.assign({}, styleBodyCenter);
                    if (ws[i].v === "Failed" || ws[i].v === "Dropped") s.font = { color: { rgb: "FF0000" }, bold: true };
                    ws[i].s = s;
                }
            }

            ws['!cols'] = [{wch:22}, {wch:25}, {wch:15}, {wch:45}, {wch:10}, {wch:12}, {wch:15}, {wch:15}];
            XLSX.utils.book_append_sheet(wb, ws, id_no.substring(0, 31));
        });

        XLSX.writeFile(wb, "Student_Masterlist_Records.xlsx");
    } catch (e) {
        console.error(e);
        alert("Export failed.");
    } finally {
        if(loader) loader.style.display = 'none';
    }
}
</script>


@endsection
