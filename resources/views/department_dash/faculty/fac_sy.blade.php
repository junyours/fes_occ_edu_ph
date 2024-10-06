@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/quest.css')}}">

<div class="container-fluid py-4">
    @if($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account and set your information.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.department') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-4" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>List of Faculties Per Year and Semester</h6>
            </div>
            <form action="{{ route('listoffaculty') }}" method="POST">
                @csrf
                <div class="form-column">
                    <div class="form-group col-md-12">
                        <label for="schoolYear">School Year</label>
                        <select class="form-control" id="schoolYear" name="schoolYear" required>
                            @php
                                $uniqueYears = $evaluation->unique('school_year');
                            @endphp
                            @foreach($uniqueYears as $eval)
                                <option value="{{ $eval->school_year}}">{{ $eval->school_year}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester" required>
                            @php
                                $uniqueSem = $evaluation->unique('semester');
                            @endphp
                            @foreach($uniqueSem as $eval)
                                <option value="{{ $eval->semester}}">{{ $eval->semester}} Semester</option>
                            @endforeach
                        </select>
                    </div>
                    <h6>School Year: {{ session('selected_school_year') }}</h6>
                    <h6>Semester: {{ session('selected_semester') }}</h6>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
    <div class="col-8" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>List of Student Enrolled</h6>
                <p style="font-size: 13px; margin-left: 20px;">("Note: The PALE color indicates that the grades have been completely verified. The RED color indicates that the faculty didn't submit the grades within a specific timeframe. The ORANGE color indicates that the faculty hasn't submitted the grades yet.)</p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div style="display: flex; justify-content: flex-end">
                    <div class="col-md-4" style="margin-bottom: 20px;">
                        <div class="search-bar" style="margin-left: auto;">
                            <input type="search" class="form-control" placeholder="Find faculty here" name="search" style="width: 100%; border-radius: 20px;">
                        </div>
                    </div>
                </div>
                <div class="table-responsive p-0">
                    <table class="table table-bordered" id="table" style="width: 100%">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Instructor</th>
                            <th class="text-center" scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($listfaculty as $list)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td style="color: {{ 
                                $list->status_count > 0 ? 'black' : 
                                ($list->grade_edate < now() && $list->status ? 'red' : 
                                ($list->status ? '#FF8C00' : '#D3D3D3')) 
                            }}">
                                {{ $list->faculty }}
                            </td>
                            <td class="text-center">
                                <div style="position: relative; display: inline-block;">
                                    <a type="button" class="btn btn-sm btn-rounded btn-outline-info" href="{{ route('listOfSubject', ['faculty' => $list->faculty, 'program' => $list->program, 'sy' => $schoolYear, 'sem' => $semester]) }}">
                                        <span class="btn-icon-center text-info"></span>
                                        Subjects
                                    </a>
                                    @if($list->status_count > 0)
                                        <span class="badge bg-danger" style="position: absolute; top: -5px; right: -5px; color: white;">{{$list->status_count}}</span>
                                    @endif
                                </div>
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
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
