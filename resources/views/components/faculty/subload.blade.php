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
    <div class="row">
        <div class="col-md-12" style="margin-top: 20px;">
            <div class="card">
                <div class="card-header pb-0">
                @foreach($sy as $schoolyr)
                    <h6><strong>Evaluation: </strong>{{ $schoolyr->school_year }} - {{ $schoolyr->semester }} Semester</h6>
                @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-6" style="margin-top: 5px;">
            <div class="card">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Mean Per Subject</h6>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6" style="margin-top: 5px;">
            <div class="card">
                <div class="card-header pb-0" style="margin-bottom: 10px;">
                    <h6>Subject Tabulation</h6>
                </div>
                <div class="card-body">
                        <div class="table card-body px-0 pt-0 pb-2">
                            <div class="mean-table">
                                <table class="table table-bordered" style="margin-top: 20px;">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th class="text-center" scope="col">Subject</th>
                                            <th class="text-center" scope="col">Mean</th>
                                            <th class="text-center" scope="col">Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($meanPerSub as $subject)
                                            <tr>
                                                <td class="table-info" style="font-weight: bold;">{{ $subject->subject }}</td>
                                                <td class="text-center" style="font-weight: bold;">
                                                    {{ number_format($subject->Mean, 2) }}
                                                </td>
                                                <td class="text-center" style="font-weight: bold;">
                                                @if ($subject->Mean >= 4.21 && $subject->Mean <= 5.00)
                                                    This subject is excelling brilliantly!
                                                @elseif ($subject->Mean >= 3.41 && $subject->Mean <= 4.20)
                                                    This subject is performing very well!
                                                @elseif ($subject->Mean >= 2.61 && $subject->Mean <= 3.40)
                                                    This subject is doing a good job!
                                                @elseif ($subject->Mean >= 1.81 && $subject->Mean <= 2.60)
                                                    This subject is showing improvement!
                                                @elseif ($subject->Mean >= 1.00 && $subject->Mean <= 1.80)
                                                    This subject has areas for improvement, keep working!
                                                @else
                                                    Invalid Range
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" class="table-info" style="font-weight: bold; color: red;">OverAll Average</td>
                                        <td class="text-center" style="font-weight: bold; color: green;">
                                            {{ number_format($overall, 2) }}%
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($subjects as $subject)
                                                    <tr>
                                                        <td class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                                                        <td class="text-center text-uppercase text-secondary text-s font-weight-bold">{{ $subject->subject }}</td>
                                                        <td class="text-center text-uppercase text-secondary text-s font-weight-bold">{{ $subject->program }}</td>
                                                        <td class="text-center text-secondary text-s font-weight-bold">
                                                        <a href="{{ route('reports.report', ['facultyName' => $subject->faculty_id,
                                                                'subjectName' => $subject->subject, 'program' => $subject->program]) }}" 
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

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
        document.addEventListener('DOMContentLoaded', function () {
            // Extract data for labels and means
            var subjects = @json($meanPerSub->pluck('subject')->toArray());
            var means = @json($meanPerSub->pluck('Mean')->toArray());

            // Create a regular pie chart
            var ctx = document.getElementById('pieChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: subjects,
                    datasets: [{
                        data: means,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(153, 102, 255, 0.6)',
                        ],
                        hoverBackgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                        ],
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                        },
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });
        });
    </script>
@endsection