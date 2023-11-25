@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">


<div class="pagetitle">
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('evaluations.index') }}">Back</a></li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Add Evaluation</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

        <div class="row">
  <div class="col-md-12 mb-4">
    <div class="card mb-4">
      <div class="card-body">
      <form action="{{ route('adds.store') }}" method="POST">
        @csrf
          <!-- 2 column grid layout with text inputs for the first and last names -->
          <div class="row mb-4">
            <div class="col">
              <div class="form-outline">
              <label class="form-label" for="school_year">School Year</label>
                <input type="text" id="school_year" name="school_year" class="form-control" placeholder="Input School Year here..."/>
              </div>
            </div>
            <div class="col">
              <div class="form-outline">
              <label class="form-label" for="semester">Semester</label>
              <select class="form-control" name="semester" id="semester" required>
                    <option value="" disabled selected>Select Semester</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->sem_id }}">{{ $semester->semester }}</option>
                    @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="form-outline mb-4">
          <label for="criteria" class="col-form-label">Select Criteria:</label>
            @foreach($criterias as $criteria)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="criterias[]" value="{{ $criteria->criteria_id }}" id="criteria-{{ $criteria->criteria_id }}">
                    <label class="form-check-label" for="criteria-{{ $criteria->criteria_id }}">{{ $criteria->criteria }}</label>
                </div>
            @endforeach
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="select-all-checkbox">
                <label class="form-check-label" for="select-all-checkbox">Select All</label>
            </div>
            <br>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
        </form>
      </div>
    </div>
  </div>
      </div>
    </div>
  </div>
</div>
        
</div>
</div>
</div>
</div>
</div>
</div>
<div class="d-flex justify-content-center">
                    {{ $students->links('components.default') }}
                </div>


@endsection

@section('scripts')
<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>
<!-- DataTables Script -->
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        // When the "Select All" checkbox is clicked
        $('#select-all-checkbox').change(function () {
            if (this.checked) {
                // Check all checkboxes
                $('input[name="criterias[]"]').prop('checked', true);
            } else {
                // Uncheck all checkboxes
                $('input[name="criterias[]"]').prop('checked', false);
            }
        });
    });
</script>

@endsection
