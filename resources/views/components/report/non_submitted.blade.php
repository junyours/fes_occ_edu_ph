@extends('components.layout.home')

@section('content')

<div class="container-fluid">
            <div class="col-lg-12">
                <div class="card">
                        <div class="card-body">
                            <h4 class="text-primary">List of Students' Non-Submitted Evaluation</h4>
                                <div class="profile-tab">
                                    <div class="custom-tab-1">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item"><a href="#list" data-toggle="tab" class="nav-link active show">List</a></li>
                                        </ul>
                                        <div class="tab-content">
                                            <div id="list" class="tab-pane fade active show">
                                                <div class="my-post-content pt-3">
                                                    <!-- TABLE -->
                                                    <div class="table-responsive p-0">
                                                        <table class="table table-hover" id="table" style="width: 100%">
                                                            <thead>
                                                                <tr>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                                                    <!-- <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subjects</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($non_submitted as $list)
                                                                <tr>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold">{{ $list->stud_firstname }} {{ $list->stud_middlename }} {{ $list->stud_lastname }}</td>
                                                                    <!-- <td class="text-center text-secondary text-s font-weight-bold">{{ $list->subjects }}</td> -->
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