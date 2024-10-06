@extends('faculty_dash.fac_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/quest.css') }}">

<div class="container-fluid py-4">
    @if ($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profileFaculty') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-3" style="margin-top: 10px;">
        <div class="card mb-3" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>School Year and Semester</h6>
            </div>
            <form action="{{ route('getStudent') }}" method="POST">
                @csrf
                <div class="form-column">
                    <div class="form-group col-md-12">
                        <label for="schoolYear">School Year</label>
                        <select class="form-control" id="schoolYear" name="schoolYear" required>
                            @php
                                $uniqueYears = $schoolyr->unique('school_year');
                            @endphp
                            @foreach($uniqueYears as $sy)
                                <option value="{{ $sy->school_year }}">{{ $sy->school_year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester" required>
                            @php
                                $uniqueSem = $schoolyr->unique('semester');
                            @endphp
                            @foreach($uniqueSem as $sy)
                                <option value="{{ $sy->semester }}">{{ $sy->semester }} Semester</option>
                            @endforeach
                        </select>
                    </div>
                    <h6>School Year: {{ session('selected_school_year') }}</h6>
                    <h6>Semester: {{ session('selected_semester') }}</h6>
                </div>
                <button type="submit" class="btn btn-primary">Look for</button>
            </form>
        </div>
    </div>
    <div class="col-9" style="margin-top: 10px;">
        <div class="card">
            <div class="card-body">
              <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Subject List</h6>
                <!-- <p style="font-size: 13px; margin-left: 20px;">(Note: The RED badge indicates that you have already submitted the grade for that subject.)</p> -->
            </div>
              <!-- Table with stripped rows -->
              <table class="table table-bordered" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Subject Code</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Class Code</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($sections as $subject)
                <tr>
                    <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->subject }}</td>
                    <td>{{ $subject->class_code }}</td>
                    <td>
                        <div style="position: relative; display: inline-block;">
                            <a href="{{ route('enrolledStudent', ['schoolYear' => $subject->school_year, 'semester' => $subject->semester, 'class' => $subject->class_code, 'subcode' => $subject->subject_code, 'subject' => $subject->subject]) }}"
                                type="button"
                                class="btn btn-sm btn-rounded btn-outline-primary view-student"
                                title="Enrolled Student">
                                <span class="btn-icon-center text-primary"></span>
                                <i class="fa fa-eye color-primary"></i>
                            </a>
                            <!-- <span class="badge bg-danger" style="position: absolute; top: -5px; right: -5px; color: white;">{{$subject->status_count}}</span> -->
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
              <!-- End Table with stripped rows -->
            </div>
          </div>
        </div>
        </div>
    </div>
</div>
</div>

@endsection

@section('scripts')
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Your custom script -->
<script>

</script>

@endsection
