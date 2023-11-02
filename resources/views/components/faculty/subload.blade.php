@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/load.css')}}">

            <div class="container-fluid">
                <!-- row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="profile">
                            <div class="profile-head">
                                <div class="photo-content">
                                    <div class="cover-photo"></div>
                                    <div class="profile-photo">
                                        <img src="{{asset('assets/images/prof.png')}}" class="img-fluid rounded-circle" alt="">
                                    </div>
                                </div>
                                <div class="profile-info">
                                    <div class="row justify-content-center">
                                        <div class="col-xl-8">
                                            <div class="row">
                                                <div class="col-xl-4 col-sm-4 border-right-1 prf-col">
                                                    <div class="profile-name" style="margin-right: -50px;">
                                                        <h4 class="text-primary">{{ $faculty }}</h4>
                                                        <p>{{ $program }}</p>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-xl-4 col-sm-4 border-right-1 prf-col">
                                                    <div class="profile-email">
                                                        <h4 class="text-muted"></h4>
                                                        <p>Email</p>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="profile-tab">
                                    <div class="custom-tab-1">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item"><a href="#subjects" data-toggle="tab" class="nav-link active show">Subjects</a>
                                            </li>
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
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($subjects as $subject)
                                                                <tr>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                                                                    <td class="text-center text-uppercase text-secondary text-s font-weight-bold">{{ $subject->subject }}</td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">
                                                                    <a href="{{ route('reports.index', ['facultyName' => $subject->faculty,
                                                                            'subjectName' => $subject->subject]) }}" 
                                                                            type="button" class="btn btn-sm btn-rounded btn-outline-info">Result</a>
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