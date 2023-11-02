@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{asset('assets/css/load.css')}}">
            <div class="container-fluid">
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
                                                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                               
                                                                <tr>
                                                                    <td class="text-center text-secondary text-s font-weight-bold"></td>
                                                                    <td class="text-center text-secondary text-s font-weight-bold"></td>
                                                                </tr>
                                                               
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
