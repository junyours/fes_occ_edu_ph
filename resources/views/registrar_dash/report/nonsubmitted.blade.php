@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/nonsub.css')}}">

<div class="container-fluid py-4">
<div class="search-bar">
    <input type="search" class="form-control" placeholder="Find faculty here" name="search" style="width: 30%; border-radius: 20px;">
</div>
<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
            <h6><a href="{{ route('reg.dashboard') }}" style="opacity: 7px; margin-right: 25px;">Back</a>List of Faculty No Gradesheet Entry</h6>
            <button onclick="printTable()" class="btn btn-sm btn-rounded btn-outline-danger" style="margin-bottom: 10px;">Print / PDF</button>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-bordered" id="table">
                    <thead>
                        <tr>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty Name</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($noncompletedFaculty as $list)
                        <tr>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $list->faculty_id }}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{ $list->faculty }}</td>
                            <td class='text-center text-secondary text-s font-weight-bold'>
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-subject" data-toggle="modal" data-target="#view" data-subjects="{{ $list->subjects_with_no_gradesheet }}" title="List">
                                    <span class="btn-icon-center text-primary"></span>
                                    <i class="fa fa-eye color-primary"></i>
                                </button>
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
</div>
</div>
</div>



<div class="modal fade" id="view" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Preview</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <label name="subject" class="col-form-label"><strong>Subjects with No Entry</strong></label>
                <ul id="subjects-list" style="font-style: italic;">
                </ul>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
            </div>
        </div>
    </div>


@endsection


@section('scripts')
<!-- DataTables-->

<script>
    $(document).ready(function () {
        // Handle button click event
        $('.view-subject').click(function () {
            var subjects = $(this).data('subjects').split(','); // Convert subjects string to array
            var subjectsList = $('#subjects-list');

            // Clear previous subjects
            subjectsList.empty();

            // Populate the subjects list
            subjects.forEach(function (subject) {
                subjectsList.append('<li>' + '- ' + subject + '</li>');
            });
        });
    });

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

            var subjectColumnIndex = 3;

            // Remove the Subject column from each row in the cloned table
            clonedTable.querySelectorAll('tr').forEach(function (row) {
                row.deleteCell(subjectColumnIndex);
            });

            clonedTable.style.borderCollapse = 'collapse';
            clonedTable.style.border = '1px solid #000';

            clonedTable.style.margin = 'auto';

            // Create a title and logo for the print page
            var printTitle = '<h3 style="text-align: center; margin-right: 70px;">Opol Community College</h3>';
            var printHead = '<h4 style="text-align: center; margin-right: 70px;">List of Faculty with No Gradesheet Submitted</h4>';
            var printHead1 = '<h4 style="text-align: center; margin-left: 20px;">@foreach($sysem as $ss) {{ $ss->school_year }} - {{ $ss->semester }} Semester @endforeach</h4>';
            var logo = '<img src="{{ asset("assets/images/logo.png") }}" alt="Logo" style="max-width: 50px; max-height: 50px; float: left; margin-left: 50px;">';
            var content = '<div>' + printTitle + printHead + printHead1 + clonedTable.outerHTML + '</div>';


            printWindow.document.open();
            printWindow.document.write('<html><head><title>Print Table</title><style>@media print { th, td { border: 1px solid #000; text-align: center;  padding: 15px;} }</style></head><body>' + logo + content + '</body></html>');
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
