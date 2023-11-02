@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/load.css')}}">
@php
    use App\Models\YearLevel;
@endphp
            <div class="container-fluid">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <h4 class="text-primary">{{ $faculties->fac_firstname }} {{ $faculties->fac_middlename }} {{ $faculties->fac_lastname }}</h4>
                                    <p>Department: {{ $faculties->department->department_name }}</p>
                                <div class="profile-tab">
                                    <div class="custom-tab-1">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item"><a href="#subjects" data-toggle="tab" class="nav-link active show">Subjects</a></li>
                                        </ul>
                                        <div class="tab-content">
                                            <div id="subjects" class="tab-pane fade active show">
                                                <div class="my-post-content pt-3">
                                                    <!-- TABLE -->
                                                    <div class="table-responsive p-0">
                                                        <table class="table table-hover" id="table" style="width: 100%">
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Name</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Year Level</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($subject as $subjects)
                                                                <tr>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $subjects->subject_code }}</td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $subjects->subject_name }}</td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">
                                                                    @php
                                                                        $yearLevel = YearLevel::find($subjects->yl_id);
                                                                    @endphp
                                                                        @if ($yearLevel)
                                                                            {{ $yearLevel->year_level }}
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </td>
                                                                    <td class='text-center text-secondary text-s font-weight-bold'>
                                                                        <a type="button" href="" class="btn btn-sm btn-rounded btn-outline-info">List</a>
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
                        </div>
                    </div>
                </div>
            </div>

@endsection
