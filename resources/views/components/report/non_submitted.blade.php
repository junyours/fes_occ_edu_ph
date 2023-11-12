@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<div class="container-fluid py-4">  
    
<!-- <a href="{{ route('export-pdf') }}" class="btn btn-primary">Export to PDF</a> -->

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6><a href="{{ route('admin.dashboard') }}" style="opacity: 7px; margin-right: 25px;">Back</a>List of Students No Evaluation Entry</h6>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-hover" id="">
                    <thead>
                        <tr>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Section</th>
                        <th class="text-center text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($non_submitted as $list)
                        <tr>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $list->id_no }}</td>
                            <td class="text-center text-secondary text-s font-weight-bold">{{ $list->stud_lastname }}, {{ $list->stud_firstname }} {{ $list->stud_middlename }}</td>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $list->program }}</td>
                            <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $list->section }}</td>
                            <td class='text-center text-secondary text-s font-weight-bold'>      
                                <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-subject" data-toggle="modal" data-target="#view" data-subjects="{{ $list->subjects_with_no_answer }}" title="List">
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
                    <!-- Questions will be displayed here -->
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
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
        $('#table').DataTable();
    });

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

        // Initialize DataTable
        $('#table').DataTable();
    });
</script>
@endsection
